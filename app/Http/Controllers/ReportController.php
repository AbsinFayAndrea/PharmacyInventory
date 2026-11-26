<?php

namespace App\Http\Controllers;

use App\Domain\Reports\ExpiringStockReport;
use App\Domain\Reports\ReportGeneratorInterface;
use App\Domain\Reports\SalesReport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function sales(Request $request, SalesReport $salesReport): View
    {
        Gate::authorize('view-reports');

        [$from, $to] = $this->parseDates($request, now()->startOfMonth(), now());
        $data = $this->runReport($salesReport, $from, $to);

        return view('reports.sales', [
            'report' => $data,
            'printable' => $request->boolean('print'),
        ]);
    }

    public function expiring(Request $request, ExpiringStockReport $expiringReport): View
    {
        Gate::authorize('view-reports');

        [$from, $to] = $this->parseDates($request, now(), now()->addDays(30));
        $data = $this->runReport($expiringReport, $from, $to);

        return view('reports.expiring', [
            'report' => $data,
            'printable' => $request->boolean('print'),
        ]);
    }

    private function runReport(ReportGeneratorInterface $generator, Carbon $from, Carbon $to): array
    {
        return $generator->generate($from, $to);
    }

    /**
     * @return array{0: Carbon, 1: Carbon}
     */
    private function parseDates(Request $request, Carbon $defaultFrom, Carbon $defaultTo): array
    {
        $from = $request->filled('from') ? Carbon::parse($request->input('from')) : $defaultFrom;
        $to = $request->filled('to') ? Carbon::parse($request->input('to')) : $defaultTo;

        if ($from->gt($to)) {
            [$from, $to] = [$to->copy(), $from->copy()];
        }

        return [$from, $to];
    }
}
