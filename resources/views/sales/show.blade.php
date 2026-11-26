@extends('layouts.master')

@section('title') Pharmacy Inventory | Sale {{ $sale->sale_number }} @endsection

@section('contents')
<div class="md:flex block items-center justify-between mb-6 mt-[2rem] page-header-breadcrumb no-print">
    <div>
        <h5 class="page-title text-[1.3125rem] font-medium text-defaulttextcolor mb-0">Sale Receipt: {{ $sale->sale_number }}</h5>
        <p class="text-xs text-textmuted mb-0">Recorded by {{ $sale->user->name }} on {{ $sale->created_at->format('M d, Y h:i A') }}</p>
    </div>
    <div class="flex gap-2 mt-3 md:mt-0">
        <button type="button" onclick="window.print()" class="ti-btn ti-btn-light !mb-0">
            <i class="ri-printer-line me-1"></i> Print Receipt
        </button>
        <a href="{{ route('sales.index') }}" class="ti-btn ti-btn-primary-full text-white !mb-0">Back to Sales</a>
    </div>
</div>

<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12 lg:col-span-8">
        <div class="box">
            <div class="box-header flex justify-between items-center">
                <div>
                    <div class="box-title">PharmaCare Official Receipt</div>
                    <p class="text-xs text-textmuted mb-0">Sale #: {{ $sale->sale_number }} | Cashier: {{ $sale->user->name }}</p>
                </div>
                @if ($sale->status === 'completed')
                    <span class="badge bg-success/10 text-success">COMPLETED</span>
                @elseif ($sale->status === 'cancelled')
                    <span class="badge bg-danger/10 text-danger">CANCELLED</span>
                @endif
            </div>
            <div class="box-body">
                @if ($sale->prescription_number)
                    <div class="mb-4 p-3 rounded-md bg-light border border-defaultborder text-xs">
                        <strong>Prescription Number:</strong> {{ $sale->prescription_number }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table ti-custom-table table-bordered w-full text-nowrap mb-0">
                        <thead class="bg-light dark:bg-black/20">
                            <tr>
                                <th>Medicine</th>
                                <th>Batch #</th>
                                <th>Expiry</th>
                                <th>Qty</th>
                                <th>Unit Price (Snapshot)</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sale->items as $item)
                                <tr>
                                    <td class="font-medium">{{ $item->batch->medicine->name }}</td>
                                    <td><span class="badge bg-light text-defaulttextcolor">{{ $item->batch->batch_number }}</span></td>
                                    <td>{{ $item->batch->expiry_date->format('M d, Y') }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>&#8369;{{ number_format((float) $item->unit_price, 2) }}</td>
                                    <td class="font-semibold">&#8369;{{ number_format((float) $item->subtotal, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-span-12 lg:col-span-4 space-y-6">
        <div class="box">
            <div class="box-header">
                <div class="box-title">Payment Summary</div>
            </div>
            <div class="box-body space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-textmuted">Subtotal:</span>
                    <span>&#8369;{{ number_format((float) $sale->subtotal, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-textmuted">Discount ({{ ucfirst($sale->discount_type ?? 'none') }}):</span>
                    <span class="text-danger">
                        -&#8369;{{ number_format(max(0, (float) $sale->subtotal - (float) $sale->total), 2) }}
                    </span>
                </div>
                <div class="flex justify-between text-base font-bold border-t border-defaultborder pt-2">
                    <span>Total Paid:</span>
                    <span class="text-primary">&#8369;{{ number_format((float) $sale->total, 2) }}</span>
                </div>

                @if ($sale->payment)
                    <div class="border-t border-defaultborder pt-3 mt-3 space-y-1 text-xs">
                        <div class="flex justify-between">
                            <span class="text-textmuted">Method:</span>
                            <span class="uppercase font-semibold">{{ $sale->payment->method }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-textmuted">Amount Tendered:</span>
                            <span>&#8369;{{ number_format((float) $sale->payment->amount_tendered, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-textmuted">Change:</span>
                            <span>&#8369;{{ number_format((float) $sale->payment->change_amount, 2) }}</span>
                        </div>
                        @if ($sale->payment->reference)
                            <div class="flex justify-between">
                                <span class="text-textmuted">Reference #:</span>
                                <span class="font-semibold">{{ $sale->payment->reference }}</span>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        @can('cancel', $sale)
            <div class="box no-print">
                <div class="box-header">
                    <div class="box-title text-danger">Cancel Transaction</div>
                </div>
                <div class="box-body">
                    <p class="text-xs text-textmuted mb-3">
                        Cancelling preserves this sale record, sets its status to <strong>Cancelled</strong>, and restores deducted quantities back to their original batches.
                    </p>
                    <form method="POST" action="{{ route('sales.cancel', $sale) }}"
                        onsubmit="return confirm('Cancel sale {{ $sale->sale_number }} and restore batch stock?');">
                        @csrf
                        <div class="mb-3">
                            <label for="reason" class="form-label text-xs">Cancellation Reason</label>
                            <input type="text" id="reason" name="reason" class="form-control" placeholder="e.g. Customer returned before leaving">
                        </div>
                        <button type="submit" class="ti-btn ti-btn-danger-full text-white w-full !mb-0">
                            <i class="ri-close-circle-line me-1"></i> Cancel Sale &amp; Restore Stock
                        </button>
                    </form>
                </div>
            </div>
        @endcan
    </div>
</div>
@endsection
