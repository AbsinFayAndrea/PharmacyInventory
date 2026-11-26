@extends('layouts.master')

@section('title') Pharmacy Inventory | Stock Movements @endsection

@section('contents')
<div class="md:flex block items-center justify-between mb-6 mt-[2rem] page-header-breadcrumb">
    <div>
        <h5 class="page-title text-[1.3125rem] font-medium text-defaulttextcolor mb-0">Stock Movements Ledger</h5>
        <p class="text-xs text-textmuted mb-0">Append-only inventory movement history across receives, sales, cancellations, and adjustments.</p>
    </div>
</div>

<div class="box">
    <div class="box-header">
        <form method="GET" action="{{ route('batches.movements') }}" class="grid grid-cols-12 gap-3 w-full">
            <div class="col-span-12 md:col-span-6">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search batch number or reference...">
            </div>
            <div class="col-span-12 md:col-span-3">
                <select name="type" class="form-control">
                    <option value="">All Types</option>
                    <option value="receive" @selected(request('type') === 'receive')>Receive</option>
                    <option value="sale" @selected(request('type') === 'sale')>Sale</option>
                    <option value="cancel" @selected(request('type') === 'cancel')>Cancel Restore</option>
                    <option value="adjust" @selected(request('type') === 'adjust')>Adjustment</option>
                </select>
            </div>
            <div class="col-span-12 md:col-span-3 flex gap-2">
                <button type="submit" class="ti-btn ti-btn-primary-full text-white w-full !mb-0">Filter</button>
                <a href="{{ route('batches.movements') }}" class="ti-btn ti-btn-light !mb-0">Reset</a>
            </div>
        </form>
    </div>

    <div class="box-body">
        <div class="table-responsive">
            <table class="table ti-custom-table table-bordered w-full text-nowrap mb-0">
                <thead class="bg-light dark:bg-black/20">
                    <tr>
                        <th>Timestamp</th>
                        <th>Medicine</th>
                        <th>Batch #</th>
                        <th>Type</th>
                        <th>Qty Change</th>
                        <th>Reference</th>
                        <th>Recorded By</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($movements as $movement)
                        <tr>
                            <td>{{ $movement->created_at->format('M d, Y h:i A') }}</td>
                            <td class="font-medium">{{ $movement->batch->medicine->name }}</td>
                            <td><span class="badge bg-light text-defaulttextcolor">{{ $movement->batch->batch_number }}</span></td>
                            <td>
                                <span class="badge {{ $movement->quantity_change > 0 ? 'bg-success/10 text-success' : 'bg-danger/10 text-danger' }}">
                                    {{ strtoupper($movement->type) }}
                                </span>
                            </td>
                            <td class="font-semibold {{ $movement->quantity_change > 0 ? 'text-success' : 'text-danger' }}">
                                {{ $movement->quantity_change > 0 ? '+' . $movement->quantity_change : $movement->quantity_change }}
                            </td>
                            <td>{{ $movement->reference ?? '-' }}</td>
                            <td>{{ $movement->user->name }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-textmuted">No stock movements recorded.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="box-footer">
        {{ $movements->links() }}
    </div>
</div>
@endsection
