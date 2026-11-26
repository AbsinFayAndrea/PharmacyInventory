@extends('layouts.master')

@section('title') Pharmacy Inventory | User Management @endsection

@section('contents')
<div class="md:flex block items-center justify-between mb-6 mt-[2rem] page-header-breadcrumb">
    <div>
        <h5 class="page-title text-[1.3125rem] font-medium text-defaulttextcolor mb-0">User Management</h5>
        <p class="text-xs text-textmuted mb-0">Manage Admin &amp; Pharmacist accounts, roles, and active status.</p>
    </div>
    <a href="{{ route('users.create') }}" class="ti-btn ti-btn-primary-full text-white !mb-0 mt-3 md:mt-0">
        <i class="ri-user-add-line me-1"></i> New User
    </a>
</div>

<div class="box">
    <div class="box-header">
        <form method="GET" action="{{ route('users.index') }}" class="grid grid-cols-12 gap-3 w-full">
            <div class="col-span-12 md:col-span-4">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search name or email...">
            </div>
            <div class="col-span-6 md:col-span-3">
                <select name="role" class="form-control">
                    <option value="">All Roles</option>
                    <option value="admin" @selected(request('role') === 'admin')>Admin</option>
                    <option value="pharmacist" @selected(request('role') === 'pharmacist')>Pharmacist / Cashier</option>
                </select>
            </div>
            <div class="col-span-6 md:col-span-3">
                <select name="status" class="form-control">
                    <option value="">All Status</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                </select>
            </div>
            <div class="col-span-12 md:col-span-2 flex gap-2">
                <button type="submit" class="ti-btn ti-btn-primary-full text-white w-full !mb-0">Filter</button>
                <a href="{{ route('users.index') }}" class="ti-btn ti-btn-light !mb-0">Reset</a>
            </div>
        </form>
    </div>

    <div class="box-body">
        <div class="table-responsive">
            <table class="table ti-custom-table table-bordered w-full text-nowrap mb-0">
                <thead class="bg-light dark:bg-black/20">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td class="font-medium">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="badge {{ $user->isAdmin() ? 'bg-primary/10 text-primary' : 'bg-info/10 text-info' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td>
                                @if ($user->is_active)
                                    <span class="badge bg-success/10 text-success">Active</span>
                                @else
                                    <span class="badge bg-danger/10 text-danger">Inactive</span>
                                @endif
                            </td>
                            <td>{{ $user->created_at->format('M d, Y') }}</td>
                            <td>
                                <div class="flex gap-2">
                                    <a href="{{ route('users.edit', $user) }}" class="ti-btn ti-btn-sm ti-btn-primary" title="Edit">
                                        <i class="ri-edit-line"></i>
                                    </a>
                                    @if (auth()->id() !== $user->id)
                                        <form method="POST" action="{{ route('users.toggle-status', $user) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="ti-btn ti-btn-sm {{ $user->is_active ? 'ti-btn-danger' : 'ti-btn-success' }}"
                                                title="{{ $user->is_active ? 'Deactivate' : 'Activate' }}">
                                                <i class="{{ $user->is_active ? 'ri-user-unfollow-line' : 'ri-user-follow-line' }}"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-textmuted">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="box-footer">
        {{ $users->links() }}
    </div>
</div>
@endsection
