@extends('layouts.master')

@section('title') Pharmacy Inventory | Sales by Period Report @endsection

@section('contents')
<div class="md:flex block items-center justify-between mb-6 mt-[2rem] page-header-breadcrumb no-print">
    <div>
        <h5 class="page-title text-[1.3125rem] font-medium text-defaulttextcolor mb-0">Sales by Period Report</h5>
        <p class="text-xs text-textmuted mb-0">Generated via <code>SalesReport</code> implementing <code>ReportGeneratorInterface</code>.</p>
    </div>
    <button type="button" onclick="window.print()" class="ti-btn ti-btn-primary-full text-white !mb-0 mt-3 md:mt-0">
        <i class="ri-printer-line me-1"></i> Print Report
    </button>
</div>

<div class="box no-print">
    <div class="box-body">
        <form method="GET" action="{{ route('reports.sales') }}" class="grid grid-cols-12 gap-3 items-end">
            <div class="col-span-12 md:col-span-4">
                <label class="form-label text-xs">From Date</label>
                <input type="date" name="from" value="{{ $report['from']->toDateString() }}" class="form-control">
            </div>
            <div class="col-span-12 md:col-span-4">
                <label class="form-label text-xs">To Date</label>
                <input type="date" name="to" value="{{ $report['to']->toDateString() }}" class="form-control">
            </div>
            <div class="col-span-12 md:col-span-4 flex gap-2">
                <button type="submit" class="ti-btn ti-btn-primary-full text-white w-full !mb-0">Generate</button>
                <a href="{{ route('reports.sales') }}" class="ti-btn ti-btn-light !mb-0">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="box">
    <div class="box-header flex justify-between items-center">
        <div>
            <div class="box-title">PharmaCare &mdash; Sales Summary</div>
            <p class="text-xs text-textmuted mb-0">Period: {{ $report['from']->format('M d, Y') }} to {{ $report['to']->format('M d, Y') }}</p>
        </div>
    </div>
    <div class="box-body">
        <div class="grid grid-cols-12 gap-4 mb-6">
            <div class="col-span-6 md:col-span-3 p-3 rounded-md bg-light border border-defaultborder">
                <div class="text-xs text-textmuted">Completed Sales</div>
                <div class="text-lg font-bold">{{ $report['summary']['total_transactions'] }}</div>
            </div>
            <div class="col-span-6 md:col-span-3 p-3 rounded-md bg-light border border-defaultborder">
                <div class="text-xs text-textmuted">Units Dispensed</div>
                <div class="text-lg font-bold">{{ $report['summary']['units_dispensed'] }}</div>
            </div>
            <div class="col-span-6 md:col-span-3 p-3 rounded-md bg-light border border-defaultborder">
                <div class="text-xs text-textmuted">Total Discounts</div>
                <div class="text-lg font-bold text-danger">&#8369;{{ number_format($report['summary']['total_discounts'], 2) }}</div>
            </div>
            <div class="col-span-6 md:col-span-3 p-3 rounded-md bg-light border border-defaultborder">
                <div class="text-xs text-textmuted">Net Revenue</div>
                <div class="text-lg font-bold text-primary">&#8369;{{ number_format($report['summary']['net_revenue'], 2) }}</div>
            </div>
        </div>

        <div class="text-xs text-textmuted mb-4">
            Cash Total: <strong>&#8369;{{ number_format($report['summary']['cash_total'], 2) }}</strong> |
            E-Wallet Total: <strong>&#8369;{{ number_format($report['summary']['ewallet_total'], 2) }}</strong> |
            Cancelled Transactions: <strong>{{ $report['summary']['cancelled_transactions'] }}</strong>
        </div>

        <div class="table-responsive">
            <table class="table ti-custom-table table-bordered w-full text-nowrap mb-0">
                <thead class="bg-light dark:bg-black/20">
                    <tr>
                        <th>Sale #</th>
                        <th>Date</th>
                        <th>Cashier</th>
                        <th>Method</th>
                        <th>Subtotal</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($report['sales'] as $sale)
                        <tr>
                            <td class="font-medium">{{ $sale->sale_number }}</td>
                            <td>{{ $sale->created_at->format('M d, Y h:i A') }}</td>
                            <td>{{ $sale->user->name }}</td>
                            <td class="uppercase text-xs">{{ $sale->payment?->method ?? 'N/A' }}</td>
                            <td>&#8369;{{ number_format((float) $sale->subtotal, 2) }}</td>
                            <td class="font-semibold">&#8369;{{ number_format((float) $sale->total, 2) }}</td>
                            <td>{{ ucfirst($sale->status) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-textmuted">No sales found in selected date range.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
