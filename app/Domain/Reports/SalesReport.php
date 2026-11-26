<?php

namespace App\Domain\Reports;

use App\Models\Sale;
use Carbon\CarbonInterface;

class SalesReport implements ReportGeneratorInterface
{
    public function generate(?CarbonInterface $from = null, ?CarbonInterface $to = null): array
    {
        $start = ($from ?? now()->startOfMonth())->copy()->startOfDay();
        $end = ($to ?? now())->copy()->endOfDay();

        $sales = Sale::with(['user', 'payment', 'items.batch.medicine'])
            ->whereBetween('created_at', [$start, $end])
            ->orderByDesc('created_at')
            ->get();

        $completed = $sales->where('status', Sale::STATUS_COMPLETED);
        $cancelled = $sales->where('status', Sale::STATUS_CANCELLED);

        return [
            'from' => $start,
            'to' => $end,
            'sales' => $sales,
            'summary' => [
                'total_transactions' => $completed->count(),
                'cancelled_transactions' => $cancelled->count(),
                'gross_subtotal' => round((float) $completed->sum('subtotal'), 2),
                'total_discounts' => round((float) $completed->sum(fn (Sale $s) => max(0, (float) $s->subtotal - (float) $s->total)), 2),
                'net_revenue' => round((float) $completed->sum('total'), 2),
                'cash_total' => round((float) $completed->filter(fn (Sale $s) => $s->payment?->method === 'cash')->sum('total'), 2),
                'ewallet_total' => round((float) $completed->filter(fn (Sale $s) => $s->payment?->method === 'ewallet')->sum('total'), 2),
                'units_dispensed' => (int) $completed->sum(fn (Sale $s) => $s->items->sum('quantity')),
            ],
        ];
    }
}
