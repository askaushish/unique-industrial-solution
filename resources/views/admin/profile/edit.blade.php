@extends('admin.layouts.app')

@section('page_title', 'Edit Profile')

@section('page_content')
<div class="row justify-content-center">
    <div class="col-xl-10">
        <div class="row">
            <div class="col-lg-8">
                <div class="card card-outline card-primary shadow-sm mb-4">
                    <div class="card-header border-0">
                        <h3 class="card-title mb-0">
                            <i class="fas fa-user-edit text-primary mr-2"></i>
                            Profile Information
                        </h3>
                    </div>
                    <div class="card-body p-4">
                        @include('admin.profile.partials.update-profile-information-form')
                    </div>
                </div>

                <div class="card card-outline card-warning shadow-sm mb-4">
                    <div class="card-header border-0">
                        <h3 class="card-title mb-0">
                            <i class="fas fa-lock text-warning mr-2"></i>
                            Update Password
                        </h3>
                    </div>
                    <div class="card-body p-4">
                        @include('admin.profile.partials.update-password-form')
                    </div>
                </div>

                <div class="card card-outline card-danger shadow-sm">
                    <div class="card-header border-0">
                        <h3 class="card-title mb-0">
                            <i class="fas fa-trash-alt text-danger mr-2"></i>
                            Delete Account
                        </h3>
                    </div>
                    <div class="card-body p-4">
                        @include('admin.profile.partials.delete-user-form')
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center py-4">
                        <img
                            src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=0D6EFD&color=fff&size=160"
                            class="rounded-circle shadow-sm border mb-3"
                            alt="Profile Avatar"
                            style="width: 120px; height: 120px; object-fit: cover;">

                        <h4 class="font-weight-bold mb-1">{{ auth()->user()->name }}</h4>
                        <p class="text-muted mb-2">{{ auth()->user()->email }}</p>

                        <span class="badge badge-primary px-3 py-2">
                            <i class="fas fa-user-shield mr-1"></i>
                            {{ auth()->user()->roles->pluck('name')->implode(', ') ?: 'User' }}
                        </span>

                        <hr>

                        <div class="text-left small">
                            <div class="d-flex justify-content-between py-2">
                                <span class="text-muted">Account Status</span>
                                <span class="text-success font-weight-bold">Active</span>
                            </div>
                            <div class="d-flex justify-content-between py-2">
                                <span class="text-muted">Member Since</span>
                                <span>{{ auth()->user()->created_at?->format('d M Y') }}</span>
                            </div>
                            <div class="d-flex justify-content-between py-2">
                                <span class="text-muted">Last Updated</span>
                                <span>{{ auth()->user()->updated_at?->format('d M Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm mt-4">
                    <div class="card-body">
                        <h5 class="mb-3">
                            <i class="fas fa-info-circle text-info mr-2"></i>
                            Security Tips
                        </h5>
                        <ul class="pl-3 mb-0 text-muted small">
                            <li class="mb-2">Use a strong password with letters, numbers, and symbols.</li>
                            <li class="mb-2">Keep your email address up to date.</li>
                            <li>Review your account details regularly.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop