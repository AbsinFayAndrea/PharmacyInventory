<?php

namespace App\Services;

use App\Domain\Discounts\Discount;
use App\Domain\Payments\PaymentMethodInterface;
use App\Models\Batch;
use App\Models\Medicine;
use App\Models\Payment;
use App\Models\Sale;
use App\Models\StockMovement;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SaleService
{
    public function __construct(
        private readonly InventoryService $inventoryService,
        private readonly AuditService $auditService
    ) {
    }

    /**
     * Execute an end-to-end sale transaction with FEFO allocation,
     * prescription enforcement, polymorphic discount & payment, and atomic stock deduction.
     *
     * @param  array<int, array{medicine_id?: int, batch_id?: int, quantity: int}>  $items
     */
    public function createSale(
        User $cashier,
        array $items,
        ?Discount $discount,
        PaymentMethodInterface $paymentMethod,
        ?string $prescriptionNumber = null
    ): Sale {
        $items = array_values(array_filter($items, fn (array $row) => ((int) ($row['quantity'] ?? 0)) > 0));

        if (count($items) === 0) {
            throw new DomainException('At least one medicine item with a positive quantity is required.');
        }

        return DB::transaction(function () use ($cashier, $items, $discount, $paymentMethod, $prescriptionNumber): Sale {
            $allocations = [];
            $requiresPrescription = false;
            $subtotal = 0.0;

            foreach ($items as $item) {
                $qty = (int) $item['quantity'];
                if ($qty <= 0) {
                    throw new DomainException('Item quantity must be greater than zero.');
                }

                if (!empty($item['batch_id'])) {
                    $batch = Batch::with('medicine')->whereKey($item['batch_id'])->lockForUpdate()->firstOrFail();
                    if (!$batch->isSellable()) {
                        throw new DomainException("Batch {$batch->batch_number} is expired or out of stock.");
                    }
                    if ($qty > $batch->quantity) {
                        throw new DomainException("Insufficient stock for {$batch->medicine->name} (Batch {$batch->batch_number}). Available: {$batch->quantity}.");
                    }
                    if ($batch->medicine->isPrescriptionRequired()) {
                        $requiresPrescription = true;
                    }
                    $unitPrice = (float) $batch->medicine->unit_price;
                    $subtotal += round($unitPrice * $qty, 2);
                    $allocations[] = ['batch' => $batch, 'quantity' => $qty, 'unit_price' => $unitPrice];
                    continue;
                }

                $medicine = Medicine::whereKey($item['medicine_id'])->firstOrFail();
                if (!$medicine->is_active) {
                    throw new DomainException("{$medicine->name} is inactive and cannot be sold.");
                }
                if ($medicine->isPrescriptionRequired()) {
                    $requiresPrescription = true;
                }

                // Allocate in FEFO order with row locks
                $fefoBatches = Batch::where('medicine_id', $medicine->id)
                    ->where('quantity', '>', 0)
                    ->whereDate('expiry_date', '>=', now()->toDateString())
                    ->orderBy('expiry_date')
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                $availableTotal = (int) $fefoBatches->sum('quantity');
                if ($availableTotal < $qty) {
                    throw new DomainException("Insufficient sellable stock for {$medicine->name}. Available: {$availableTotal}, requested: {$qty}.");
                }

                $remaining = $qty;
                foreach ($fefoBatches as $batch) {
                    if ($remaining <= 0) {
                        break;
                    }
                    $take = min($remaining, $batch->quantity);
                    $unitPrice = (float) $medicine->unit_price;
                    $subtotal += round($unitPrice * $take, 2);
                    $allocations[] = ['batch' => $batch, 'quantity' => $take, 'unit_price' => $unitPrice];
                    $remaining -= $take;
                }
            }

            $cleanRx = $prescriptionNumber !== null ? trim($prescriptionNumber) : null;
            if ($requiresPrescription && ($cleanRx === null || $cleanRx === '')) {
                throw new DomainException('A valid prescription number is required for prescription-only medicines.');
            }

            $subtotal = round($subtotal, 2);
            $total = $discount ? $discount->apply($subtotal) : $subtotal;

            // Polymorphic payment execution
            if (!$paymentMethod->processPayment($total)) {
                throw new DomainException('Payment processing failed.');
            }

            $sale = Sale::create([
                'user_id' => $cashier->id,
                'sale_number' => $this->generateSaleNumber(),
                'status' => Sale::STATUS_PENDING,
                'discount_type' => $discount?->getType() ?? 'none',
                'discount_value' => $discount?->getValue() ?? 0,
                'subtotal' => $subtotal,
                'total' => $total,
                'prescription_number' => $cleanRx !== '' ? $cleanRx : null,
            ]);

            foreach ($allocations as $alloc) {
                /** @var Batch $batch */
                $batch = $alloc['batch'];
                $allocQty = (int) $alloc['quantity'];
                $unitPrice = (float) $alloc['unit_price'];

                $sale->addItem($batch, $allocQty, $unitPrice);
                $batch->decreaseStock($allocQty);

                StockMovement::create([
                    'batch_id' => $batch->id,
                    'user_id' => $cashier->id,
                    'type' => StockMovement::TYPE_SALE,
                    'quantity_change' => -$allocQty,
                    'reference' => $sale->sale_number,
                    'created_at' => now(),
                ]);
            }

            $sale->complete();

            Payment::create([
                'sale_id' => $sale->id,
                'method' => $paymentMethod->getMethod(),
                'amount_tendered' => $paymentMethod->getAmountTendered(),
                'change_amount' => $paymentMethod->getChangeAmount(),
                'reference' => $paymentMethod->getReference(),
                'paid_at' => now(),
            ]);

            $this->auditService->log($cashier, 'sale.completed', 'Sale', $sale->id, [
                'sale_number' => $sale->sale_number,
                'subtotal' => $subtotal,
                'discount_type' => $sale->discount_type,
                'discount_value' => $sale->discount_value,
                'total' => $total,
                'payment_method' => $paymentMethod->getMethod(),
                'prescription_number' => $sale->prescription_number,
            ]);

            return $sale->load(['items.batch.medicine', 'payment', 'user']);
        });
    }

    /**
     * Controlled cancellation: restores batch stock, logs movements, never deletes sale record.
     */
    public function cancelSale(Sale $sale, User $actor, ?string $reason = null): Sale
    {
        return DB::transaction(function () use ($sale, $actor, $reason): Sale {
            $lockedSale = Sale::with(['items.batch'])->whereKey($sale->id)->lockForUpdate()->firstOrFail();

            $lockedSale->cancel();

            foreach ($lockedSale->items as $item) {
                $batch = Batch::whereKey($item->batch_id)->lockForUpdate()->firstOrFail();
                $batch->increaseStock($item->quantity);

                StockMovement::create([
                    'batch_id' => $batch->id,
                    'user_id' => $actor->id,
                    'type' => StockMovement::TYPE_CANCEL,
                    'quantity_change' => $item->quantity,
                    'reference' => $lockedSale->sale_number . ($reason ? " ({$reason})" : ''),
                    'created_at' => now(),
                ]);
            }

            $this->auditService->log($actor, 'sale.cancelled', 'Sale', $lockedSale->id, [
                'sale_number' => $lockedSale->sale_number,
                'reason' => $reason ?: 'Cancelled by user',
                'restored_units' => $lockedSale->items->sum('quantity'),
            ]);

            return $lockedSale->fresh(['items.batch.medicine', 'payment', 'user']);
        });
    }

    private function generateSaleNumber(): string
    {
        return 'SL-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
    }
}
