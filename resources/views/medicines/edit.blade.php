@extends('layouts.master')

@section('title') Pharmacy Inventory | Edit Medicine @endsection

@section('contents')
<div class="md:flex block items-center justify-between mb-6 mt-[2rem] page-header-breadcrumb">
    <h5 class="page-title text-[1.3125rem] font-medium text-defaulttextcolor mb-0">Edit Medicine: {{ $medicine->name }}</h5>
    <a href="{{ route('medicines.index') }}" class="ti-btn ti-btn-light !mb-0">Back to Catalog</a>
</div>

<div class="box">
    <div class="box-body">
        <form method="POST" action="{{ route('medicines.update', $medicine) }}" class="grid grid-cols-12 gap-4">
            @csrf
            @method('PUT')

            <div class="col-span-12 md:col-span-6">
                <label for="name" class="form-label">Brand Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $medicine->name) }}" class="form-control" required>
            </div>

            <div class="col-span-12 md:col-span-6">
                <label for="generic_name" class="form-label">Generic Name</label>
                <input type="text" id="generic_name" name="generic_name" value="{{ old('generic_name', $medicine->generic_name) }}" class="form-control" required>
            </div>

            <div class="col-span-12 md:col-span-4">
                <label for="category" class="form-label">Category</label>
                <input type="text" id="category" name="category" value="{{ old('category', $medicine->category) }}" class="form-control" required>
            </div>

            <div class="col-span-12 md:col-span-4">
                <label for="unit_price" class="form-label">Unit Price (&#8369;)</label>
                <input type="number" step="0.01" min="0.01" id="unit_price" name="unit_price" value="{{ old('unit_price', $medicine->unit_price) }}" class="form-control" required>
            </div>

            <div class="col-span-12 md:col-span-4">
                <label for="reorder_level" class="form-label">Reorder Level</label>
                <input type="number" min="0" id="reorder_level" name="reorder_level" value="{{ old('reorder_level', $medicine->reorder_level) }}" class="form-control" required>
            </div>

            <div class="col-span-12 md:col-span-6 flex items-center gap-2 pt-2">
                <input type="checkbox" id="requires_prescription" name="requires_prescription" value="1" class="ti-form-checkbox" @checked(old('requires_prescription', $medicine->requires_prescription))>
                <label for="requires_prescription" class="mb-0 text-sm">Requires Prescription (Rx)</label>
            </div>

            <div class="col-span-12 md:col-span-6">
                <label for="is_active" class="form-label">Status</label>
                <select id="is_active" name="is_active" class="form-control" required>
                    <option value="1" @selected(old('is_active', (int) $medicine->is_active) == 1)>Active</option>
                    <option value="0" @selected(old('is_active', (int) $medicine->is_active) == 0)>Inactive</option>
                </select>
            </div>

            <div class="col-span-12 flex gap-2 mt-2">
                <button type="submit" class="ti-btn ti-btn-primary-full text-white">Update Medicine</button>
                <a href="{{ route('medicines.index') }}" class="ti-btn ti-btn-light">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
