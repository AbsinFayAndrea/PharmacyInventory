@extends('layouts.master')

@section('title') Pharmacy Inventory | Batches &amp; Expiry @endsection

@section('contents')
<div class="md:flex block items-center justify-between mb-6 mt-[2rem] page-header-breadcrumb">
    <div>
        <h5 class="page-title text-[1.3125rem] font-medium text-defaulttextcolor mb-0">Batches &amp; Expiry Control</h5>
        <p class="text-xs text-textmuted mb-0">Ordered by expiry date (FEFO). Expired batches are automatically blocked from sales.</p>
    </div>
    @can('manage-inventory')
        <a href="{{ route('batches.create') }}" class="ti-btn ti-btn-primary-full text-white !mb-0 mt-3 md:mt-0">
            <i class="ri-inbox-archive-line me-1"></i> Receive Stock
        </a>
    @endcan
</div>

<div class="box">
    <div class="box-header">
        <form method="GET" action="{{ route('batches.index') }}" class="grid grid-cols-12 gap-3 w-full">
            <div class="col-span-12 md:col-span-6">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search batch number or medicine...">
            </div>
            <div class="col-span-12 md:col-span-3">
                <select name="status" class="form-control">
                    <option value="">All Batches</option>
                    <option value="sellable" @selected(request('status') === 'sellable')>Sellable</option>
                    <option value="expiring" @selected(request('status') === 'expiring')>Expiring &le; 30 Days</option>
                    <option value="expired" @selected(request('status') === 'expired')>Expired</option>
                    <option value="empty" @selected(request('status') === 'empty')>Out of Stock</option>
                </select>
            </div>
            <div class="col-span-12 md:col-span-3 flex gap-2">
                <button type="submit" class="ti-btn ti-btn-primary-full text-white w-full !mb-0">Filter</button>
                <a href="{{ route('batches.index') }}" class="ti-btn ti-btn-light !mb-0">Reset</a>
            </div>
        </form>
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
                        <th>Quantity</th>
                        <th>Cost Price</th>
                        <th>Status</th>
                        @can('manage-inventory')
                            <th>Actions</th>
                        @endcan
                    </tr>
                </thead>
                <tbody>
                    @forelse ($batches as $batch)
                        <tr>
                            <td class="font-medium">{{ $batch->medicine->name }}</td>
                            <td><span class="badge bg-light text-defaulttextcolor">{{ $batch->batch_number }}</span></td>
                            <td>{{ $batch->supplier->name }}</td>
                            <td>{{ $batch->expiry_date->format('M d, Y') }}</td>
                            <td class="font-semibold">{{ $batch->quantity }}</td>
                            <td>&#8369;{{ number_format((float) $batch->cost_price, 2) }}</td>
                            <td>
                                @if ($batch->isExpired())
                                    <span class="badge bg-danger/10 text-danger">Expired</span>
                                @elseif ($batch->quantity <= 0)
                                    <span class="badge bg-light text-textmuted">Depleted</span>
                                @elseif ($batch->isExpiringSoon())
                                    <span class="badge bg-warning/10 text-warning">Expiring Soon</span>
                                @else
                                    <span class="badge bg-success/10 text-success">Sellable</span>
                                @endif
                            </td>
                            @can('manage-inventory')
                                <td>
                                    <a href="{{ route('batches.adjust.form', $batch) }}" class="ti-btn ti-btn-sm ti-btn-primary">
                                        <i class="ri-equalizer-line me-1"></i> Adjust
                                    </a>
                                </td>
                            @endcan
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-textmuted">No batches found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="box-footer">
        {{ $batches->links() }}
    </div>
</div>
@endsection
