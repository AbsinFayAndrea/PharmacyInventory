<?php

namespace App\Services;

use App\Models\Batch;
use App\Models\Medicine;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\User;
use DomainException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    public function __construct(
        private readonly AuditService $auditService
    ) {
    }

    /**
     * Receive stock into a new or existing batch inside a transaction.
     */
    public function receiveStock(
        Medicine $medicine,
        Supplier $supplier,
        array $data,
        User $actor
    ): Batch {
        return DB::transaction(function () use ($medicine, $supplier, $data, $actor): Batch {
            $quantity = (int) $data['quantity'];
            if ($quantity <= 0) {
                throw new DomainException('Received stock quantity must be greater than zero.');
            }

            $existing = Batch::where('medicine_id', $medicine->id)
                ->where('batch_number', $data['batch_number'])
                ->lockForUpdate()
                ->first();

            if ($existing) {
                $before = $existing->quantity;
                $existing->increaseStock($quantity);
                $existing->update([
                    'supplier_id' => $supplier->id,
                    'expiry_date' => $data['expiry_date'],
                    'cost_price' => $data['cost_price'],
                    'received_date' => $data['received_date'] ?? now()->toDateString(),
                ]);
                $batch = $existing->fresh();
                $action = 'batch.restocked';
                $changes = ['before_qty' => $before, 'after_qty' => $batch->quantity, 'added' => $quantity];
            } else {
                $batch = Batch::create([
                    'medicine_id' => $medicine->id,
                    'supplier_id' => $supplier->id,
                    'batch_number' => $data['batch_number'],
                    'expiry_date' => $data['expiry_date'],
                    'quantity' => $quantity,
                    'cost_price' => $data['cost_price'],
                    'received_date' => $data['received_date'] ?? now()->toDateString(),
                ]);
                $action = 'batch.received';
                $changes = ['batch_number' => $batch->batch_number, 'quantity' => $quantity, 'expiry_date' => $batch->expiry_date->toDateString()];
            }

            StockMovement::create([
                'batch_id' => $batch->id,
                'user_id' => $actor->id,
                'type' => StockMovement::TYPE_RECEIVE,
                'quantity_change' => $quantity,
                'reference' => 'Batch ' . $batch->batch_number,
                'created_at' => now(),
            ]);

            $this->auditService->log($actor, $action, 'Batch', $batch->id, $changes);

            return $batch;
        });
    }

    /**
     * Adjust batch stock up or down using Batch's encapsulated stock methods.
     */
    public function adjustStock(
        Batch $batch,
        int $delta,
        string $reason,
        User $actor,
        bool $allowExpired = true
    ): Batch {
        if ($delta === 0) {
            throw new DomainException('Adjustment delta cannot be zero.');
        }

        return DB::transaction(function () use ($batch, $delta, $reason, $actor, $allowExpired): Batch {
            $locked = Batch::whereKey($batch->id)->lockForUpdate()->firstOrFail();
            $before = $locked->quantity;

            if ($delta > 0) {
                $locked->increaseStock($delta);
            } else {
                $locked->decreaseStock(abs($delta), $allowExpired);
            }

            StockMovement::create([
                'batch_id' => $locked->id,
                'user_id' => $actor->id,
                'type' => StockMovement::TYPE_ADJUST,
                'quantity_change' => $delta,
                'reference' => $reason,
                'created_at' => now(),
            ]);

            $this->auditService->log($actor, 'batch.adjusted', 'Batch', $locked->id, [
                'before_qty' => $before,
                'after_qty' => $locked->quantity,
                'delta' => $delta,
                'reason' => $reason,
            ]);

            return $locked->fresh();
        });
    }

    /**
     * Return non-expired, in-stock batches ordered by First-Expired, First-Out (FEFO).
     */
    public function getSellableBatchesFEFO(Medicine $medicine): Collection
    {
        return Batch::where('medicine_id', $medicine->id)
            ->where('quantity', '>', 0)
            ->whereDate('expiry_date', '>=', now()->toDateString())
            ->orderBy('expiry_date')
            ->orderBy('id')
            ->get();
    }
}
