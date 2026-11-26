@extends('layouts.master')

@section('title') Pharmacy Inventory | Profile Settings @endsection

@section('contents')
    <div class="md:flex block items-center justify-between mb-6 mt-[2rem] page-header-breadcrumb">
        <div class="my-auto">
            <h5 class="page-title text-[1.3125rem] font-medium text-defaulttextcolor mb-0">Profile Settings</h5>
        </div>
    </div>

    <div class="grid grid-cols-12 gap-6">
        <div class="col-span-12 lg:col-span-6">
            <div class="box">
                <div class="box-header"><div class="box-title">Profile Information</div></div>
                <div class="box-body">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>
        </div>
        <div class="col-span-12 lg:col-span-6">
            <div class="box">
                <div class="box-header"><div class="box-title">Update Password</div></div>
                <div class="box-body">
                    @include('profile.partials.update-password-form')
                </div>
            </div>
        </div>
        <div class="col-span-12">
            <div class="box">
                <div class="box-header"><div class="box-title text-danger">Delete Account</div></div>
                <div class="box-body">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
@endsection
