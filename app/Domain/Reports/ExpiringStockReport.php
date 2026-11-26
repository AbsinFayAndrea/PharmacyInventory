<?php

namespace App\Domain\Reports;

use App\Models\Batch;
use App\Models\Medicine;
use Carbon\CarbonInterface;

class ExpiringStockReport implements ReportGeneratorInterface
{
    public function generate(?CarbonInterface $from = null, ?CarbonInterface $to = null): array
    {
        $start = ($from ?? now())->copy()->startOfDay();
        $end = ($to ?? now()->addDays(30))->copy()->endOfDay();

        $expiringBatches = Batch::with(['medicine', 'supplier'])
            ->where('quantity', '>', 0)
            ->whereBetween('expiry_date', [$start->toDateString(), $end->toDateString()])
            ->orderBy('expiry_date')
            ->get();

        $expiredBatches = Batch::with(['medicine', 'supplier'])
            ->where('quantity', '>', 0)
            ->whereDate('expiry_date', '<', now()->toDateString())
            ->orderBy('expiry_date')
            ->get();

        $lowStockMedicines = Medicine::with(['batches'])
            ->where('is_active', true)
            ->get()
            ->filter(fn (Medicine $medicine) => $medicine->isLowStock())
            ->values();

        return [
            'from' => $start,
            'to' => $end,
            'expiring_batches' => $expiringBatches,
            'expired_batches' => $expiredBatches,
            'low_stock_medicines' => $lowStockMedicines,
            'summary' => [
                'expiring_count' => $expiringBatches->count(),
                'expiring_units' => (int) $expiringBatches->sum('quantity'),
                'expired_count' => $expiredBatches->count(),
                'expired_units' => (int) $expiredBatches->sum('quantity'),
                'low_stock_count' => $lowStockMedicines->count(),
            ],
        ];
    }
}
