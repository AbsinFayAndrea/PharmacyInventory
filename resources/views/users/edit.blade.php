@extends('layouts.master')

@section('title') Pharmacy Inventory | Edit User @endsection

@section('contents')
<div class="md:flex block items-center justify-between mb-6 mt-[2rem] page-header-breadcrumb">
    <h5 class="page-title text-[1.3125rem] font-medium text-defaulttextcolor mb-0">Edit User: {{ $user->name }}</h5>
    <a href="{{ route('users.index') }}" class="ti-btn ti-btn-light !mb-0">Back to Users</a>
</div>

<div class="box">
    <div class="box-body">
        <form method="POST" action="{{ route('users.update', $user) }}" class="grid grid-cols-12 gap-4">
            @csrf
            @method('PUT')

            <div class="col-span-12 md:col-span-6">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
            </div>

            <div class="col-span-12 md:col-span-6">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
            </div>

            <div class="col-span-12 md:col-span-6">
                <label for="role" class="form-label">Role</label>
                <select id="role" name="role" class="form-control" required>
                    <option value="pharmacist" @selected(old('role', $user->role) === 'pharmacist')>Pharmacist / Cashier</option>
                    <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                </select>
            </div>

            <div class="col-span-12 md:col-span-6">
                <label for="is_active" class="form-label">Status</label>
                <select id="is_active" name="is_active" class="form-control" required>
                    <option value="1" @selected(old('is_active', (int) $user->is_active) == 1)>Active</option>
                    <option value="0" @selected(old('is_active', (int) $user->is_active) == 0)>Inactive</option>
                </select>
            </div>

            <div class="col-span-12 md:col-span-6">
                <label for="password" class="form-label">New Password (leave blank to keep current)</label>
                <input type="password" id="password" name="password" class="form-control">
            </div>

            <div class="col-span-12 md:col-span-6">
                <label for="password_confirmation" class="form-label">Confirm New Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
            </div>

            <div class="col-span-12 flex gap-2 mt-2">
                <button type="submit" class="ti-btn ti-btn-primary-full text-white">Save Changes</button>
                <a href="{{ route('users.index') }}" class="ti-btn ti-btn-light">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
