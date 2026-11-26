@extends('layouts.master')

@section('title') Pharmacy Inventory | Expiring &amp; Low-Stock Report @endsection

@section('contents')
<div class="md:flex block items-center justify-between mb-6 mt-[2rem] page-header-breadcrumb no-print">
    <div>
        <h5 class="page-title text-[1.3125rem] font-medium text-defaulttextcolor mb-0">Expiring &amp; Low-Stock Report</h5>
        <p class="text-xs text-textmuted mb-0">Generated via <code>ExpiringStockReport</code> implementing <code>ReportGeneratorInterface</code>.</p>
    </div>
    <button type="button" onclick="window.print()" class="ti-btn ti-btn-primary-full text-white !mb-0 mt-3 md:mt-0">
        <i class="ri-printer-line me-1"></i> Print Report
    </button>
</div>

<div class="box no-print">
    <div class="box-body">
        <form method="GET" action="{{ route('reports.expiring') }}" class="grid grid-cols-12 gap-3 items-end">
            <div class="col-span-12 md:col-span-4">
                <label class="form-label text-xs">Expiry Window From</label>
                <input type="date" name="from" value="{{ $report['from']->toDateString() }}" class="form-control">
            </div>
            <div class="col-span-12 md:col-span-4">
                <label class="form-label text-xs">Expiry Window To</label>
                <input type="date" name="to" value="{{ $report['to']->toDateString() }}" class="form-control">
            </div>
            <div class="col-span-12 md:col-span-4 flex gap-2">
                <button type="submit" class="ti-btn ti-btn-primary-full text-white w-full !mb-0">Filter Window</button>
                <a href="{{ route('reports.expiring') }}" class="ti-btn ti-btn-light !mb-0">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12">
        <div class="box">
            <div class="box-header">
                <div class="box-title">Expiring Batches ({{ $report['from']->format('M d, Y') }} &ndash; {{ $report['to']->format('M d, Y') }})</div>
            </div>
            <div class="box-body">
                <div class="table-responsive">
                    <table class="table ti-custom-table table-bordered w-full text-nowrap mb-0">
                        <thead class="bg-light dark:bg-black/20">
                            <tr>
                                <th>Medicine</th>
                                <th>Batch #</th>
                                <th>Supplier</th>
                                <th>Expiry Date</th>
                                <th>Remaining Qty</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($report['expiring_batches'] as $batch)
                                <tr>
                                    <td class="font-medium">{{ $batch->medicine->name }}</td>
                                    <td>{{ $batch->batch_number }}</td>
                                    <td>{{ $batch->supplier->name }}</td>
                                    <td><span class="badge bg-warning/10 text-warning">{{ $batch->expiry_date->format('M d, Y') }}</span></td>
                                    <td class="font-semibold">{{ $batch->quantity }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-textmuted">No batches expiring in this window.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-span-12 lg:col-span-6">
        <div class="box">
            <div class="box-header">
                <div class="box-title text-danger">Already Expired Batches (With Stock)</div>
            </div>
            <div class="box-body">
                <div class="table-responsive">
                    <table class="table ti-custom-table table-bordered w-full text-nowrap mb-0">
                        <thead class="bg-light dark:bg-black/20">
                            <tr>
                                <th>Medicine</th>
                                <th>Batch #</th>
                                <th>Expired On</th>
                                <th>Qty</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($report['expired_batches'] as $batch)
                                <tr>
                                    <td class="font-medium">{{ $batch->medicine->name }}</td>
                                    <td>{{ $batch->batch_number }}</td>
                                    <td><span class="badge bg-danger/10 text-danger">{{ $batch->expiry_date->format('M d, Y') }}</span></td>
                                    <td>{{ $batch->quantity }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-textmuted">No expired stock on hand.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-span-12 lg:col-span-6">
        <div class="box">
            <div class="box-header">
                <div class="box-title text-warning">Low-Stock Medicines</div>
            </div>
            <div class="box-body">
                <div class="table-responsive">
                    <table class="table ti-custom-table table-bordered w-full text-nowrap mb-0">
                        <thead class="bg-light dark:bg-black/20">
                            <tr>
                                <th>Medicine</th>
                                <th>Sellable Stock</th>
                                <th>Reorder Level</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($report['low_stock_medicines'] as $med)
                                <tr>
                                    <td class="font-medium">{{ $med->name }}</td>
                                    <td><span class="badge bg-danger/10 text-danger">{{ $med->totalSellableStock() }}</span></td>
                                    <td>{{ $med->reorder_level }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-textmuted">No low-stock medicines.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
