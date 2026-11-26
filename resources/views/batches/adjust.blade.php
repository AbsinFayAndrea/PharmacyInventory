@extends('layouts.master')

@section('title') Pharmacy Inventory | Adjust Batch Stock @endsection

@section('contents')
<div class="md:flex block items-center justify-between mb-6 mt-[2rem] page-header-breadcrumb">
    <h5 class="page-title text-[1.3125rem] font-medium text-defaulttextcolor mb-0">Adjust Stock: {{ $batch->batch_number }}</h5>
    <a href="{{ route('batches.index') }}" class="ti-btn ti-btn-light !mb-0">Back to Batches</a>
</div>

<div class="box">
    <div class="box-header">
        <div class="text-sm">
            <span class="font-semibold">{{ $batch->medicine->name }}</span> &mdash; Current Quantity:
            <span class="badge bg-primary/10 text-primary">{{ $batch->quantity }}</span>
            | Expiry: <span class="font-medium">{{ $batch->expiry_date->format('M d, Y') }}</span>
        </div>
    </div>
    <div class="box-body">
        <form method="POST" action="{{ route('batches.adjust', $batch) }}" class="grid grid-cols-12 gap-4">
            @csrf

            <div class="col-span-12 md:col-span-4">
                <label for="direction" class="form-label">Adjustment Type</label>
                <select id="direction" name="direction" class="form-control" required>
                    <option value="decrease" @selected(old('direction') === 'decrease')>Decrease (Damage / Disposal / Audit)</option>
                    <option value="increase" @selected(old('direction') === 'increase')>Increase (Recount Correction)</option>
                </select>
            </div>

            <div class="col-span-12 md:col-span-4">
                <label for="quantity" class="form-label">Quantity</label>
                <input type="number" min="1" id="quantity" name="quantity" value="{{ old('quantity', 1) }}" class="form-control" required>
            </div>

            <div class="col-span-12 md:col-span-4">
                <label for="reason" class="form-label">Reason / Reference</label>
                <input type="text" id="reason" name="reason" value="{{ old('reason') }}" class="form-control" placeholder="e.g. Damaged blister pack / Expired disposal" required>
            </div>

            <div class="col-span-12 flex gap-2 mt-2">
                <button type="submit" class="ti-btn ti-btn-primary-full text-white">Apply Adjustment</button>
                <a href="{{ route('batches.index') }}" class="ti-btn ti-btn-light">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
