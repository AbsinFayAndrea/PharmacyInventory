@extends('layouts.master')

@section('title') Pharmacy Inventory | Suppliers @endsection

@section('contents')
<div class="md:flex block items-center justify-between mb-6 mt-[2rem] page-header-breadcrumb">
    <div>
        <h5 class="page-title text-[1.3125rem] font-medium text-defaulttextcolor mb-0">Suppliers</h5>
        <p class="text-xs text-textmuted mb-0">Pharmaceutical distributors and batch suppliers.</p>
    </div>
    @can('manage-master-data')
        <a href="{{ route('suppliers.create') }}" class="ti-btn ti-btn-primary-full text-white !mb-0 mt-3 md:mt-0">
            <i class="ri-add-line me-1"></i> Add Supplier
        </a>
    @endcan
</div>

<div class="box">
    <div class="box-header">
        <form method="GET" action="{{ route('suppliers.index') }}" class="grid grid-cols-12 gap-3 w-full">
            <div class="col-span-12 md:col-span-6">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search supplier name, phone, or address...">
            </div>
            <div class="col-span-12 md:col-span-3">
                <select name="status" class="form-control">
                    <option value="">All Status</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                </select>
            </div>
            <div class="col-span-12 md:col-span-3 flex gap-2">
                <button type="submit" class="ti-btn ti-btn-primary-full text-white w-full !mb-0">Filter</button>
                <a href="{{ route('suppliers.index') }}" class="ti-btn ti-btn-light !mb-0">Reset</a>
            </div>
        </form>
    </div>

    <div class="box-body">
        <div class="table-responsive">
            <table class="table ti-custom-table table-bordered w-full text-nowrap mb-0">
                <thead class="bg-light dark:bg-black/20">
                    <tr>
                        <th>Supplier Name</th>
                        <th>Contact Number</th>
                        <th>Address</th>
                        <th>Batches</th>
                        <th>Status</th>
                        @can('manage-master-data')
                            <th>Actions</th>
                        @endcan
                    </tr>
                </thead>
                <tbody>
                    @forelse ($suppliers as $supplier)
                        <tr>
                            <td class="font-medium">{{ $supplier->name }}</td>
                            <td>{{ $supplier->contact_number }}</td>
                            <td>{{ $supplier->address }}</td>
                            <td><span class="badge bg-light text-defaulttextcolor">{{ $supplier->batches_count }}</span></td>
                            <td>
                                @if ($supplier->is_active)
                                    <span class="badge bg-success/10 text-success">Active</span>
                                @else
                                    <span class="badge bg-danger/10 text-danger">Inactive</span>
                                @endif
                            </td>
                            @can('manage-master-data')
                                <td>
                                    <div class="flex gap-2">
                                        <a href="{{ route('suppliers.edit', $supplier) }}" class="ti-btn ti-btn-sm ti-btn-primary"><i class="ri-edit-line"></i></a>
                                        <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}" onsubmit="return confirm('Remove or deactivate {{ $supplier->name }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="ti-btn ti-btn-sm ti-btn-danger"><i class="ri-delete-bin-7-line"></i></button>
                                        </form>
                                    </div>
                                </td>
                            @endcan
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-textmuted">No suppliers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="box-footer">
        {{ $suppliers->links() }}
    </div>
</div>
@endsection
