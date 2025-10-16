@extends('admin.layouts.master')

@section('content')
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <nav class="fancy-breadcrumb" aria-label="breadcrumb">
                        <ol class="breadcrumb-list">
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.dashboard') }}" class="breadcrumb-link">
                                    <span class="breadcrumb-icon">
                                        🏠
                                    </span>
                                    <span class="breadcrumb-text">{{ __('Dashboard') }}</span>
                                </a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">
                                <span class="breadcrumb-link">
                                    <span class="breadcrumb-icon">📍</span>
                                    <span class="breadcrumb-text">{{ __('change_password') }}</span>
                                </span>
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <div class="page-body">
        <div class="container-xl">
            <div class="row justify-content-center">
                <div class="col-12 col-md-6">
                    <x-form :action="route('admin.password.update')" type="put" enctype="multipart/form-data" :validate="true">
                        <div class="card">
                            <div class="card-header justify-content-center">
                                <h2 class="mb-0">{{ __('change_password') }}</h2>
                            </div>
                            <div class="card-body">
                                <!-- password old -->
                                <div class="mb-3">
                                    <label class="control-label"><i class="ti ti-key"></i> {{ __('old_password') }}:
                                        <span class="text-danger">*</span></label>
                                    <x-input-password name="old_password" :required="true" :placeholder="__('old_password')" />
                                </div>
                                <!-- new password -->
                                <div class="mb-3">
                                    <label class="control-label"><i class="ti ti-key"></i> {{ __('new_password') }}:
                                        <span class="text-danger">*</span></label>
                                    <x-input-password name="password" :required="true" :placeholder="__('new_password')" />
                                </div>
                                <!-- new password confirmation-->
                                <div class="mb-3">
                                    <label class="control-label"><i class="ti ti-key"></i> {{ __('confirm_password') }}:
                                        <span class="text-danger">*</span></label>
                                    <x-input-password name="password_confirmation" :required="true"
                                        data-parsley-equalto="input[name='password']"
                                        data-parsley-equalto-message="{{ __('password_mismatch') }}" />
                                </div>
                            </div>
                            <div class="card-footer mt-auto bg-transparent">
                                <div class="btn-list justify-content-center">
                                    <x-button.submit :title="__('change_password')" />
                                </div>
                            </div>
                        </div>
                    </x-form>
                </div>
            </div>
        </div>
    </div>
@endsection
