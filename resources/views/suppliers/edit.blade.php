@extends('layouts.master')

@section('title') Pharmacy Inventory | Edit Supplier @endsection

@section('contents')
<div class="md:flex block items-center justify-between mb-6 mt-[2rem] page-header-breadcrumb">
    <h5 class="page-title text-[1.3125rem] font-medium text-defaulttextcolor mb-0">Edit Supplier</h5>
    <a href="{{ route('suppliers.index') }}" class="ti-btn ti-btn-light !mb-0">Back to Suppliers</a>
</div>

<div class="box">
    <div class="box-body">
        <form method="POST" action="{{ route('suppliers.update', $supplier) }}" class="grid grid-cols-12 gap-4">
            @csrf
            @method('PUT')

            <div class="col-span-12 md:col-span-6">
                <label for="name" class="form-label">Supplier Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $supplier->name) }}" class="form-control" required>
            </div>

            <div class="col-span-12 md:col-span-6">
                <label for="contact_number" class="form-label">Contact Number</label>
                <input type="text" id="contact_number" name="contact_number" value="{{ old('contact_number', $supplier->contact_number) }}" class="form-control" required>
            </div>

            <div class="col-span-12 md:col-span-8">
                <label for="address" class="form-label">Address</label>
                <input type="text" id="address" name="address" value="{{ old('address', $supplier->address) }}" class="form-control" required>
            </div>

            <div class="col-span-12 md:col-span-4">
                <label for="is_active" class="form-label">Status</label>
                <select id="is_active" name="is_active" class="form-control" required>
                    <option value="1" @selected(old('is_active', (int) $supplier->is_active) == 1)>Active</option>
                    <option value="0" @selected(old('is_active', (int) $supplier->is_active) == 0)>Inactive</option>
                </select>
            </div>

            <div class="col-span-12 flex gap-2 mt-2">
                <button type="submit" class="ti-btn ti-btn-primary-full text-white">Update Supplier</button>
                <a href="{{ route('suppliers.index') }}" class="ti-btn ti-btn-light">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
