@extends('layouts.master')

@section('title') Pharmacy Inventory | Receive Stock @endsection

@section('contents')
<div class="md:flex block items-center justify-between mb-6 mt-[2rem] page-header-breadcrumb">
    <h5 class="page-title text-[1.3125rem] font-medium text-defaulttextcolor mb-0">Receive Medicine Stock (Batch)</h5>
    <a href="{{ route('batches.index') }}" class="ti-btn ti-btn-light !mb-0">Back to Batches</a>
</div>

<div class="box">
    <div class="box-body">
        <form method="POST" action="{{ route('batches.store') }}" class="grid grid-cols-12 gap-4">
            @csrf

            <div class="col-span-12 md:col-span-6">
                <label for="medicine_id" class="form-label">Medicine</label>
                <select id="medicine_id" name="medicine_id" class="form-control" required>
                    <option value="">Select Medicine...</option>
                    @foreach ($medicines as $medicine)
                        <option value="{{ $medicine->id }}" @selected(old('medicine_id') == $medicine->id)>
                            {{ $medicine->name }} ({{ $medicine->generic_name }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-span-12 md:col-span-6">
                <label for="supplier_id" class="form-label">Supplier</label>
                <select id="supplier_id" name="supplier_id" class="form-control" required>
                    <option value="">Select Supplier...</option>
                    @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" @selected(old('supplier_id') == $supplier->id)>
                            {{ $supplier->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-span-12 md:col-span-4">
                <label for="batch_number" class="form-label">Batch Number</label>
                <input type="text" id="batch_number" name="batch_number" value="{{ old('batch_number') }}" class="form-control" placeholder="e.g. BIO-2027-01" required>
            </div>

            <div class="col-span-12 md:col-span-4">
                <label for="expiry_date" class="form-label">Expiry Date</label>
                <input type="date" id="expiry_date" name="expiry_date" value="{{ old('expiry_date', now()->addYear()->toDateString()) }}" class="form-control" required>
            </div>

            <div class="col-span-12 md:col-span-4">
                <label for="received_date" class="form-label">Received Date</label>
                <input type="date" id="received_date" name="received_date" value="{{ old('received_date', now()->toDateString()) }}" class="form-control" required>
            </div>

            <div class="col-span-12 md:col-span-6">
                <label for="quantity" class="form-label">Quantity Received</label>
                <input type="number" min="1" id="quantity" name="quantity" value="{{ old('quantity', 100) }}" class="form-control" required>
            </div>

            <div class="col-span-12 md:col-span-6">
                <label for="cost_price" class="form-label">Unit Cost Price (&#8369;)</label>
                <input type="number" step="0.01" min="0" id="cost_price" name="cost_price" value="{{ old('cost_price') }}" class="form-control" required>
            </div>

            <div class="col-span-12 flex gap-2 mt-2">
                <button type="submit" class="ti-btn ti-btn-primary-full text-white">Receive Stock</button>
                <a href="{{ route('batches.index') }}" class="ti-btn ti-btn-light">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
