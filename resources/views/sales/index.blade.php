@extends('layouts.master')

@section('title') Pharmacy Inventory | Sales Transactions @endsection

@section('contents')
<div class="md:flex block items-center justify-between mb-6 mt-[2rem] page-header-breadcrumb">
    <div>
        <h5 class="page-title text-[1.3125rem] font-medium text-defaulttextcolor mb-0">Sales Transactions</h5>
        <p class="text-xs text-textmuted mb-0">Completed and cancelled dispensing transactions (records are never deleted).</p>
    </div>
    <a href="{{ route('sales.create') }}" class="ti-btn ti-btn-primary-full text-white !mb-0 mt-3 md:mt-0">
        <i class="ri-shopping-cart-2-line me-1"></i> New Sale (POS)
    </a>
</div>

<div class="box">
    <div class="box-header">
        <form method="GET" action="{{ route('sales.index') }}" class="grid grid-cols-12 gap-3 w-full">
            <div class="col-span-12 md:col-span-4">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search sale # or Rx #...">
            </div>
            <div class="col-span-6 md:col-span-2">
                <select name="status" class="form-control">
                    <option value="">All Status</option>
                    <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                    <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
                </select>
            </div>
            <div class="col-span-6 md:col-span-2">
                <input type="date" name="from" value="{{ request('from') }}" class="form-control">
            </div>
            <div class="col-span-6 md:col-span-2">
                <input type="date" name="to" value="{{ request('to') }}" class="form-control">
            </div>
            <div class="col-span-6 md:col-span-2 flex gap-2">
                <button type="submit" class="ti-btn ti-btn-primary-full text-white w-full !mb-0">Filter</button>
                <a href="{{ route('sales.index') }}" class="ti-btn ti-btn-light !mb-0">Reset</a>
            </div>
        </form>
    </div>

    <div class="box-body">
        <div class="table-responsive">
            <table class="table ti-custom-table table-bordered w-full text-nowrap mb-0">
                <thead class="bg-light dark:bg-black/20">
                    <tr>
                        <th>Sale #</th>
                        <th>Cashier</th>
                        <th>Rx #</th>
                        <th>Payment</th>
                        <th>Subtotal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sales as $sale)
                        <tr>
                            <td class="font-semibold">{{ $sale->sale_number }}</td>
                            <td>{{ $sale->user->name }}</td>
                            <td>{{ $sale->prescription_number ?? '-' }}</td>
                            <td class="uppercase text-xs">{{ $sale->payment?->method ?? 'N/A' }}</td>
                            <td>&#8369;{{ number_format((float) $sale->subtotal, 2) }}</td>
                            <td class="font-semibold">&#8369;{{ number_format((float) $sale->total, 2) }}</td>
                            <td>
                                @if ($sale->status === 'completed')
                                    <span class="badge bg-success/10 text-success">Completed</span>
                                @elseif ($sale->status === 'cancelled')
                                    <span class="badge bg-danger/10 text-danger">Cancelled</span>
                                @else
                                    <span class="badge bg-warning/10 text-warning">{{ ucfirst($sale->status) }}</span>
                                @endif
                            </td>
                            <td>{{ $sale->created_at->format('M d, Y h:i A') }}</td>
                            <td>
                                <a href="{{ route('sales.show', $sale) }}" class="ti-btn ti-btn-sm ti-btn-primary">View / Receipt</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-textmuted">No sales found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="box-footer">
        {{ $sales->links() }}
    </div>
</div>
@endsection
