<?php

use App\Domain\Discounts\FixedDiscount;
use App\Domain\Discounts\PercentageDiscount;
use App\Domain\Payments\CashPayment;
use App\Domain\Payments\EWalletPayment;
use App\Domain\Reports\ExpiringStockReport;
use App\Domain\Reports\ReportGeneratorInterface;
use App\Domain\Reports\SalesReport;
use App\Models\AuditLog;
use App\Models\Batch;
use App\Models\Medicine;
use App\Models\Sale;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\User;
use App\Services\InventoryService;
use App\Services\SaleService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function seedBasicCatalog(): array
{
    $admin = User::factory()->admin()->create();
    $pharmacist = User::factory()->create(['role' => User::ROLE_PHARMACIST]);
    $supplier = Supplier::create([
        'name' => 'Test Pharma Supply',
        'contact_number' => '09170000000',
        'address' => 'Test City',
        'is_active' => true,
    ]);

    $otc = Medicine::create([
        'name' => 'Paracetamol 500mg',
        'generic_name' => 'Paracetamol',
        'category' => 'Analgesic',
        'unit_price' => 10.00,
        'reorder_level' => 20,
        'requires_prescription' => false,
        'is_active' => true,
    ]);

    $rx = Medicine::create([
        'name' => 'Amoxicillin 500mg',
        'generic_name' => 'Amoxicillin',
        'category' => 'Antibiotic',
        'unit_price' => 25.00,
        'reorder_level' => 15,
        'requires_prescription' => true,
        'is_active' => true,
    ]);

    return compact('admin', 'pharmacist', 'supplier', 'otc', 'rx');
}

test('sale service allocates batches in FEFO order, skips expired batches, deducts stock, and snapshots unit price', function () {
    ['admin' => $admin, 'pharmacist' => $pharmacist, 'supplier' => $supplier, 'otc' => $otc] = seedBasicCatalog();

    $inventory = app(InventoryService::class);
    $saleService = app(SaleService::class);

    $expired = $inventory->receiveStock($otc, $supplier, [
        'batch_number' => 'EXP-01',
        'expiry_date' => now()->subDays(5)->toDateString(),
        'quantity' => 50,
        'cost_price' => 5.00,
        'received_date' => now()->subYear()->toDateString(),
    ], $admin);

    $earlier = $inventory->receiveStock($otc, $supplier, [
        'batch_number' => 'FEFO-01',
        'expiry_date' => now()->addDays(15)->toDateString(),
        'quantity' => 8,
        'cost_price' => 6.00,
        'received_date' => now()->subDays(10)->toDateString(),
    ], $admin);

    $later = $inventory->receiveStock($otc, $supplier, [
        'batch_number' => 'FEFO-02',
        'expiry_date' => now()->addMonths(6)->toDateString(),
        'quantity' => 20,
        'cost_price' => 6.00,
        'received_date' => now()->toDateString(),
    ], $admin);

    $sale = $saleService->createSale(
        cashier: $pharmacist,
        items: [['medicine_id' => $otc->id, 'quantity' => 12]],
        discount: new PercentageDiscount(10),
        paymentMethod: new CashPayment(150.00),
    );

    expect($sale->status)->toBe(Sale::STATUS_COMPLETED);
    expect((float) $sale->subtotal)->toBe(120.00);
    expect((float) $sale->total)->toBe(108.00);
    expect((float) $sale->payment->change_amount)->toBe(42.00);

    // Expired batch untouched, FEFO-01 fully depleted (8), FEFO-02 reduced by 4
    expect($expired->fresh()->quantity)->toBe(50);
    expect($earlier->fresh()->quantity)->toBe(0);
    expect($later->fresh()->quantity)->toBe(16);

    // Price snapshot stays 10.00 even if medicine price changes later
    $otc->update(['unit_price' => 99.00]);
    expect((float) $sale->items->first()->unit_price)->toBe(10.00);

    expect(StockMovement::where('reference', $sale->sale_number)->where('type', StockMovement::TYPE_SALE)->count())->toBe(2);
    expect(AuditLog::where('action', 'sale.completed')->where('entity_id', $sale->id)->exists())->toBeTrue();
});

test('sale service rejects insufficient stock and expired batch without modifying inventory', function () {
    ['admin' => $admin, 'pharmacist' => $pharmacist, 'supplier' => $supplier, 'otc' => $otc] = seedBasicCatalog();

    $inventory = app(InventoryService::class);
    $saleService = app(SaleService::class);

    $expired = $inventory->receiveStock($otc, $supplier, [
        'batch_number' => 'EXP-ONLY',
        'expiry_date' => now()->subDay()->toDateString(),
        'quantity' => 20,
        'cost_price' => 4.00,
        'received_date' => now()->subMonths(6)->toDateString(),
    ], $admin);

    $valid = $inventory->receiveStock($otc, $supplier, [
        'batch_number' => 'VAL-ONLY',
        'expiry_date' => now()->addDays(40)->toDateString(),
        'quantity' => 5,
        'cost_price' => 5.00,
        'received_date' => now()->toDateString(),
    ], $admin);

    // Insufficient sellable stock (only 5 sellable, expired 20 ignored)
    expect(fn () => $saleService->createSale(
        $pharmacist,
        [['medicine_id' => $otc->id, 'quantity' => 10]],
        null,
        new CashPayment(200.00)
    ))->toThrow(DomainException::class);

    // Direct expired batch rejection
    expect(fn () => $saleService->createSale(
        $pharmacist,
        [['batch_id' => $expired->id, 'quantity' => 1]],
        null,
        new CashPayment(20.00)
    ))->toThrow(DomainException::class);

    expect($valid->fresh()->quantity)->toBe(5);
    expect(Sale::count())->toBe(0);
});

test('prescription-required medicine blocks sale without prescription number and allows with one', function () {
    ['admin' => $admin, 'pharmacist' => $pharmacist, 'supplier' => $supplier, 'rx' => $rx] = seedBasicCatalog();

    $inventory = app(InventoryService::class);
    $saleService = app(SaleService::class);

    $inventory->receiveStock($rx, $supplier, [
        'batch_number' => 'RX-B1',
        'expiry_date' => now()->addMonths(4)->toDateString(),
        'quantity' => 30,
        'cost_price' => 12.00,
        'received_date' => now()->toDateString(),
    ], $admin);

    expect(fn () => $saleService->createSale(
        $pharmacist,
        [['medicine_id' => $rx->id, 'quantity' => 2]],
        null,
        new CashPayment(50.00),
        null
    ))->toThrow(DomainException::class);

    $sale = $saleService->createSale(
        $pharmacist,
        [['medicine_id' => $rx->id, 'quantity' => 2]],
        new FixedDiscount(10),
        new EWalletPayment(40.00, 'MAYA-5511'),
        'RX-2026-9901'
    );

    expect($sale->prescription_number)->toBe('RX-2026-9901');
    expect((float) $sale->total)->toBe(40.00);
});

test('cancelling a sale restores batch stock, logs movements, and preserves the sale record', function () {
    ['admin' => $admin, 'pharmacist' => $pharmacist, 'supplier' => $supplier, 'otc' => $otc] = seedBasicCatalog();

    $inventory = app(InventoryService::class);
    $saleService = app(SaleService::class);

    $batch = $inventory->receiveStock($otc, $supplier, [
        'batch_number' => 'CAN-01',
        'expiry_date' => now()->addMonths(3)->toDateString(),
        'quantity' => 15,
        'cost_price' => 5.00,
        'received_date' => now()->toDateString(),
    ], $admin);

    $sale = $saleService->createSale(
        $pharmacist,
        [['medicine_id' => $otc->id, 'quantity' => 6]],
        null,
        new CashPayment(100.00)
    );

    expect($batch->fresh()->quantity)->toBe(9);

    $cancelled = $saleService->cancelSale($sale, $admin, 'Customer changed order');

    expect($cancelled->status)->toBe(Sale::STATUS_CANCELLED);
    expect($cancelled->cancelled_at)->not->toBeNull();
    expect($batch->fresh()->quantity)->toBe(15);
    expect(StockMovement::where('type', StockMovement::TYPE_CANCEL)->count())->toBe(1);
    expect(AuditLog::where('action', 'sale.cancelled')->where('entity_id', $sale->id)->exists())->toBeTrue();

    // Double cancellation blocked
    expect(fn () => $saleService->cancelSale($cancelled, $admin))->toThrow(DomainException::class);
});

test('reports implement ReportGeneratorInterface and return accurate summaries', function () {
    ['admin' => $admin, 'pharmacist' => $pharmacist, 'supplier' => $supplier, 'otc' => $otc] = seedBasicCatalog();

    $inventory = app(InventoryService::class);
    $saleService = app(SaleService::class);

    $inventory->receiveStock($otc, $supplier, [
        'batch_number' => 'REP-01',
        'expiry_date' => now()->addDays(10)->toDateString(),
        'quantity' => 12,
        'cost_price' => 5.00,
        'received_date' => now()->toDateString(),
    ], $admin);

    $saleService->createSale($pharmacist, [['medicine_id' => $otc->id, 'quantity' => 4]], null, new CashPayment(50.00));

    $salesReport = app(SalesReport::class);
    $expiringReport = app(ExpiringStockReport::class);

    expect($salesReport)->toBeInstanceOf(ReportGeneratorInterface::class);
    expect($expiringReport)->toBeInstanceOf(ReportGeneratorInterface::class);

    $salesData = $salesReport->generate(now()->subDay(), now()->addDay());
    expect($salesData['summary']['total_transactions'])->toBe(1);
    expect($salesData['summary']['net_revenue'])->toBe(40.00);

    $expiringData = $expiringReport->generate(now(), now()->addDays(30));
    expect($expiringData['summary']['expiring_count'])->toBe(1);
    expect($expiringData['summary']['low_stock_count'])->toBe(2); // otc remaining 8 <= 20, rx 0 <= 15
});

test('role-based access control restricts admin modules and blocks inactive users', function () {
    ['admin' => $admin, 'pharmacist' => $pharmacist] = seedBasicCatalog();

    // Pharmacist can access dashboard, medicines index, POS create
    $this->actingAs($pharmacist)->get('/dashboard')->assertOk();
    $this->actingAs($pharmacist)->get('/medicines')->assertOk();
    $this->actingAs($pharmacist)->get('/sales/create')->assertOk();

    // Pharmacist is forbidden from admin-only endpoints
    $this->actingAs($pharmacist)->get('/users')->assertForbidden();
    $this->actingAs($pharmacist)->get('/reports/sales')->assertForbidden();
    $this->actingAs($pharmacist)->get('/audit-logs')->assertForbidden();
    $this->actingAs($pharmacist)->get('/batches/receive')->assertForbidden();

    // Admin can access admin endpoints and all module views render cleanly
    $this->actingAs($admin)->get('/users')->assertOk();
    $this->actingAs($admin)->get('/suppliers')->assertOk();
    $this->actingAs($admin)->get('/batches')->assertOk();
    $this->actingAs($admin)->get('/batches/receive')->assertOk();
    $this->actingAs($admin)->get('/stock-movements')->assertOk();
    $this->actingAs($admin)->get('/sales')->assertOk();
    $this->actingAs($admin)->get('/reports/sales')->assertOk();
    $this->actingAs($admin)->get('/reports/expiring')->assertOk();
    $this->actingAs($admin)->get('/audit-logs')->assertOk();

    // Deactivated user is logged out by active middleware and cannot log back in
    $pharmacist->deactivate();
    $this->actingAs($pharmacist)->get('/dashboard')->assertRedirect('/login');
    $this->assertGuest();

    $this->post('/login', [
        'email' => $pharmacist->email,
        'password' => 'password',
    ])->assertSessionHasErrors('email');
    $this->assertGuest();
});
