<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Medicine;
use App\Models\Sale;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $todayStart = now()->startOfDay();
        $monthStart = now()->startOfMonth();

        $salesTodayTotal = (float) Sale::where('status', Sale::STATUS_COMPLETED)
            ->where('created_at', '>=', $todayStart)
            ->sum('total');

        $salesTodayCount = Sale::where('status', Sale::STATUS_COMPLETED)
            ->where('created_at', '>=', $todayStart)
            ->count();

        $salesMonthTotal = (float) Sale::where('status', Sale::STATUS_COMPLETED)
            ->where('created_at', '>=', $monthStart)
            ->sum('total');

        $activeMedicinesCount = Medicine::where('is_active', true)->count();

        $expiringBatches = Batch::with(['medicine', 'supplier'])
            ->where('quantity', '>', 0)
            ->whereBetween('expiry_date', [now()->toDateString(), now()->addDays(30)->toDateString()])
            ->orderBy('expiry_date')
            ->limit(8)
            ->get();

        $expiredWithStockCount = Batch::where('quantity', '>', 0)
            ->whereDate('expiry_date', '<', now()->toDateString())
            ->count();

        $lowStockMedicines = Medicine::with('batches')
            ->where('is_active', true)
            ->get()
            ->filter(fn (Medicine $medicine) => $medicine->isLowStock())
            ->values();

        $recentSales = Sale::with(['user', 'payment'])
            ->orderByDesc('created_at')
            ->limit(8)
            ->get();

        return view('dashboard', [
            'salesTodayTotal' => $salesTodayTotal,
            'salesTodayCount' => $salesTodayCount,
            'salesMonthTotal' => $salesMonthTotal,
            'activeMedicinesCount' => $activeMedicinesCount,
            'expiringBatches' => $expiringBatches,
            'expiredWithStockCount' => $expiredWithStockCount,
            'lowStockMedicines' => $lowStockMedicines,
            'recentSales' => $recentSales,
        ]);
    }
}
