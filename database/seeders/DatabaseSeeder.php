<?php

namespace Database\Seeders;

use App\Domain\Discounts\PercentageDiscount;
use App\Domain\Payments\CashPayment;
use App\Domain\Payments\EWalletPayment;
use App\Models\Medicine;
use App\Models\Supplier;
use App\Models\User;
use App\Services\InventoryService;
use App\Services\SaleService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@pharmacy.local'],
            [
                'name' => 'Fay Andrea Jane Absin',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $pharmacist = User::updateOrCreate(
            ['email' => 'pharmacist@pharmacy.local'],
            [
                'name' => 'Kobe Julius Cornelio',
                'password' => Hash::make('password'),
                'role' => User::ROLE_PHARMACIST,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $unilab = Supplier::create([
            'name' => 'Unilab Distribution Inc.',
            'contact_number' => '+63 2 8858 1000',
            'address' => '66 United St., Mandaluyong City',
            'is_active' => true,
        ]);

        $zuellig = Supplier::create([
            'name' => 'Zuellig Pharma Supply',
            'contact_number' => '+63 2 8908 2222',
            'address' => 'Km 14 West Service Rd., Paranaque',
            'is_active' => true,
        ]);

        $medcore = Supplier::create([
            'name' => 'MedCore Wholesale',
            'contact_number' => '+63 82 221 4450',
            'address' => 'J.P. Laurel Ave., Davao City',
            'is_active' => true,
        ]);

        $biogesic = Medicine::create([
            'name' => 'Biogesic 500mg Tablet',
            'generic_name' => 'Paracetamol',
            'category' => 'Analgesic',
            'unit_price' => 5.50,
            'reorder_level' => 50,
            'requires_prescription' => false,
            'is_active' => true,
        ]);

        $amoxicillin = Medicine::create([
            'name' => 'Amoxil 500mg Capsule',
            'generic_name' => 'Amoxicillin',
            'category' => 'Antibiotic',
            'unit_price' => 18.00,
            'reorder_level' => 30,
            'requires_prescription' => true,
            'is_active' => true,
        ]);

        $cetirizine = Medicine::create([
            'name' => 'Alnix 10mg Tablet',
            'generic_name' => 'Cetirizine',
            'category' => 'Antihistamine',
            'unit_price' => 12.00,
            'reorder_level' => 40,
            'requires_prescription' => false,
            'is_active' => true,
        ]);

        $losartan = Medicine::create([
            'name' => 'Lifezar 50mg Tablet',
            'generic_name' => 'Losartan Potassium',
            'category' => 'Maintenance',
            'unit_price' => 22.50,
            'reorder_level' => 25,
            'requires_prescription' => true,
            'is_active' => true,
        ]);

        $vitaminC = Medicine::create([
            'name' => 'Ceelin Plus 500mg Tablet',
            'generic_name' => 'Ascorbic Acid + Zinc',
            'category' => 'Vitamins',
            'unit_price' => 9.75,
            'reorder_level' => 40,
            'requires_prescription' => false,
            'is_active' => true,
        ]);

        $omeprazole = Medicine::create([
            'name' => 'Omepron 20mg Capsule',
            'generic_name' => 'Omeprazole',
            'category' => 'Gastrointestinal',
            'unit_price' => 16.00,
            'reorder_level' => 25,
            'requires_prescription' => true,
            'is_active' => true,
        ]);

        /** @var InventoryService $inventoryService */
        $inventoryService = app(InventoryService::class);

        // Healthy & near-expiry batches for FEFO demonstration
        $inventoryService->receiveStock($biogesic, $unilab, [
            'batch_number' => 'BIO-2026-A1',
            'expiry_date' => now()->addDays(18)->toDateString(),
            'quantity' => 60,
            'cost_price' => 3.50,
            'received_date' => now()->subDays(40)->toDateString(),
        ], $admin);

        $inventoryService->receiveStock($biogesic, $unilab, [
            'batch_number' => 'BIO-2027-B2',
            'expiry_date' => now()->addMonths(10)->toDateString(),
            'quantity' => 200,
            'cost_price' => 3.40,
            'received_date' => now()->subDays(5)->toDateString(),
        ], $admin);

        // Expired batch to verify FEFO skips and rejects expired stock
        $inventoryService->receiveStock($biogesic, $unilab, [
            'batch_number' => 'BIO-2025-EXP',
            'expiry_date' => now()->subDays(12)->toDateString(),
            'quantity' => 15,
            'cost_price' => 3.10,
            'received_date' => now()->subMonths(12)->toDateString(),
        ], $admin);

        $inventoryService->receiveStock($amoxicillin, $zuellig, [
            'batch_number' => 'AMX-2027-01',
            'expiry_date' => now()->addMonths(8)->toDateString(),
            'quantity' => 90,
            'cost_price' => 11.20,
            'received_date' => now()->subDays(15)->toDateString(),
        ], $admin);

        // Low-stock medicine (reorder level 40, stock 18)
        $inventoryService->receiveStock($cetirizine, $unilab, [
            'batch_number' => 'CET-2026-09',
            'expiry_date' => now()->addDays(22)->toDateString(),
            'quantity' => 18,
            'cost_price' => 7.50,
            'received_date' => now()->subDays(25)->toDateString(),
        ], $admin);

        $inventoryService->receiveStock($losartan, $medcore, [
            'batch_number' => 'LOS-2027-04',
            'expiry_date' => now()->addMonths(14)->toDateString(),
            'quantity' => 120,
            'cost_price' => 14.00,
            'received_date' => now()->subDays(10)->toDateString(),
        ], $admin);

        $inventoryService->receiveStock($vitaminC, $unilab, [
            'batch_number' => 'VIT-2027-11',
            'expiry_date' => now()->addMonths(16)->toDateString(),
            'quantity' => 150,
            'cost_price' => 5.80,
            'received_date' => now()->subDays(7)->toDateString(),
        ], $admin);

        // Low-stock & near-expiry Rx medicine
        $inventoryService->receiveStock($omeprazole, $zuellig, [
            'batch_number' => 'OMP-2026-03',
            'expiry_date' => now()->addDays(15)->toDateString(),
            'quantity' => 12,
            'cost_price' => 10.00,
            'received_date' => now()->subDays(30)->toDateString(),
        ], $admin);

        /** @var SaleService $saleService */
        $saleService = app(SaleService::class);

        $saleService->createSale(
            cashier: $pharmacist,
            items: [
                ['medicine_id' => $biogesic->id, 'quantity' => 10],
                ['medicine_id' => $vitaminC->id, 'quantity' => 5],
            ],
            discount: new PercentageDiscount(10),
            paymentMethod: new CashPayment(100.00),
        );

        $saleService->createSale(
            cashier: $pharmacist,
            items: [
                ['medicine_id' => $amoxicillin->id, 'quantity' => 6],
            ],
            discount: null,
            paymentMethod: new EWalletPayment(108.00, 'GCASH-884210'),
            prescriptionNumber: 'RX-2026-00412',
        );
    }
}
