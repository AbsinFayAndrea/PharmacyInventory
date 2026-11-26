@extends('layouts.master')

@section('title') Pharmacy Inventory | Medicines @endsection

@section('contents')
<div class="md:flex block items-center justify-between mb-6 mt-[2rem] page-header-breadcrumb">
    <div>
        <h5 class="page-title text-[1.3125rem] font-medium text-defaulttextcolor mb-0">Medicine Catalog</h5>
        <p class="text-xs text-textmuted mb-0">Master list of medicines, unit pricing, prescription flags, and sellable stock.</p>
    </div>
    @can('manage-master-data')
        <a href="{{ route('medicines.create') }}" class="ti-btn ti-btn-primary-full text-white !mb-0 mt-3 md:mt-0">
            <i class="ri-add-line me-1"></i> Add Medicine
        </a>
    @endcan
</div>

<div class="box">
    <div class="box-header">
        <form method="GET" action="{{ route('medicines.index') }}" class="grid grid-cols-12 gap-3 w-full">
            <div class="col-span-12 md:col-span-4">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search brand, generic, or category...">
            </div>
            <div class="col-span-6 md:col-span-2">
                <select name="category" class="form-control">
                    <option value="">All Categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-span-6 md:col-span-2">
                <select name="rx" class="form-control">
                    <option value="">All Rx Types</option>
                    <option value="yes" @selected(request('rx') === 'yes')>Rx Required</option>
                    <option value="no" @selected(request('rx') === 'no')>OTC</option>
                </select>
            </div>
            <div class="col-span-6 md:col-span-2">
                <select name="status" class="form-control">
                    <option value="">All Status</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                </select>
            </div>
            <div class="col-span-6 md:col-span-2 flex gap-2">
                <button type="submit" class="ti-btn ti-btn-primary-full text-white w-full !mb-0">Filter</button>
                <a href="{{ route('medicines.index') }}" class="ti-btn ti-btn-light !mb-0">Reset</a>
            </div>
        </form>
    </div>

    <div class="box-body">
        <div class="table-responsive">
            <table class="table ti-custom-table table-bordered w-full text-nowrap mb-0">
                <thead class="bg-light dark:bg-black/20">
                    <tr>
                        <th>Brand Name</th>
                        <th>Generic Name</th>
                        <th>Category</th>
                        <th>Unit Price</th>
                        <th>Sellable Stock</th>
                        <th>Type</th>
                        <th>Status</th>
                        @can('manage-master-data')
                            <th>Actions</th>
                        @endcan
                    </tr>
                </thead>
                <tbody>
                    @forelse ($medicines as $medicine)
                        @php $stock = $medicine->totalSellableStock(); @endphp
                        <tr>
                            <td class="font-medium">{{ $medicine->name }}</td>
                            <td>{{ $medicine->generic_name }}</td>
                            <td>{{ $medicine->category }}</td>
                            <td>&#8369;{{ number_format((float) $medicine->unit_price, 2) }}</td>
                            <td>
                                @if ($stock <= $medicine->reorder_level)
                                    <span class="badge bg-danger/10 text-danger">{{ $stock }} (Reorder &le; {{ $medicine->reorder_level }})</span>
                                @else
                                    <span class="badge bg-success/10 text-success">{{ $stock }}</span>
                                @endif
                            </td>
                            <td>
                                @if ($medicine->isPrescriptionRequired())
                                    <span class="badge bg-warning/10 text-warning">Rx Required</span>
                                @else
                                    <span class="badge bg-info/10 text-info">OTC</span>
                                @endif
                            </td>
                            <td>
                                @if ($medicine->is_active)
                                    <span class="badge bg-success/10 text-success">Active</span>
                                @else
                                    <span class="badge bg-danger/10 text-danger">Inactive</span>
                                @endif
                            </td>
                            @can('manage-master-data')
                                <td>
                                    <div class="flex gap-2">
                                        <a href="{{ route('medicines.edit', $medicine) }}" class="ti-btn ti-btn-sm ti-btn-primary"><i class="ri-edit-line"></i></a>
                                        <form method="POST" action="{{ route('medicines.destroy', $medicine) }}" onsubmit="return confirm('Delete or deactivate {{ $medicine->name }}?');">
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
                            <td colspan="8" class="text-center py-4 text-textmuted">No medicines found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="box-footer">
        {{ $medicines->links() }}
    </div>
</div>
@endsection
