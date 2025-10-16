@extends('admin.layouts.guest.master')

@section('content')
    <div class="page page-center">
        <div class="container-tight py-4">
            <div class="row justify-content-center">
                <x-form :action="route('employee.password.reset.update')" class="card card-md shadow-lg border-0" type="put" :validate="true">
                    <x-input type="hidden" name="token" :value="$token" />
                    <x-input type="hidden" name="code" :value="$code" />

                    <div class="card-body px-4 py-4">
                        <!-- Password Field -->
                        <div class="mb-4">
                            <label class="form-label fw-medium text-dark">
                                <i class="ti ti-key me-2 text-primary"></i>
                                {{ __('new_password') }}
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="icon icon-tabler icon-tabler-lock text-muted" width="20" height="20"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                        <path
                                            d="M5 13a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-6z">
                                        </path>
                                        <path d="M11 16a1 1 0 1 0 2 0a1 1 0 0 0 -2 0"></path>
                                        <path d="M8 11v-4a4 4 0 0 1 8 0v4"></path>
                                    </svg>
                                </span>
                                <x-input-password name="password" :required="true" :placeholder="__('new_password')"
                                    class="form-control border-start-0 ps-0" />
                            </div>
                        </div>

                        <!-- Confirm Password Field -->
                        <div class="mb-4">
                            <label class="form-label fw-medium text-dark">
                                <i class="ti ti-lock-check me-2 text-primary"></i>
                                {{ __('confirm_password') }}
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="icon icon-tabler icon-tabler-lock-check text-muted" width="20"
                                        height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                        <path d="M11.5 21h-4.5a2 2 0 0 1 -2 -2v-6a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v.5">
                                        </path>
                                        <path d="M11 16a1 1 0 1 0 2 0a1 1 0 0 0 -2 0"></path>
                                        <path d="M8 11v-4a4 4 0 0 1 8 0v4"></path>
                                        <path d="M15 19l2 2l4 -4"></path>
                                    </svg>
                                </span>
                                <x-input-password name="password_confirmation" :required="true" :placeholder="__('confirm_password')"
                                    class="form-control border-start-0 ps-0" data-parsley-equalto="input[name='password']"
                                    data-parsley-equalto-message="{{ __('password_mismatch') }}" />
                            </div>
                        </div>

                        <!-- Security Tips -->
                        <div class="alert alert-info border-0 bg-light-blue mb-4">
                            <div class="d-flex align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="icon icon-tabler icon-tabler-info-circle me-2" width="20" height="20"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                    <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"></path>
                                    <path d="M12 9h.01"></path>
                                    <path d="M11 12h1v4h1"></path>
                                </svg>
                                <small class="text-primary mb-0">
                                    {{ __('security_tip') }}
                                </small>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="form-footer">
                            <button type="submit"
                                class="btn btn-primary w-100 py-3 rounded-pill position-relative overflow-hidden">
                                <span class="btn-text d-flex align-items-center justify-content-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-check me-2"
                                        width="20" height="20" viewBox="0 0 24 24" stroke-width="2"
                                        stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                        <path d="M5 12l5 5l10 -10"></path>
                                    </svg>
                                    {{ __('reset_password_button') }}
                                </span>
                            </button>
                        </div>
                    </div>
                </x-form>
            </div>
        </div>
    </div>

    <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .bg-light-blue {
            background-color: #e3f2fd !important;
        }

        .card {
            border-radius: 16px;
            overflow: hidden;
        }

        .input-group-text {
            border-radius: 8px 0 0 8px;
        }

        .form-control {
            border-radius: 0 8px 8px 0;
            padding: 12px 16px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .alert {
            border-radius: 10px;
        }

        .shadow-lg {
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1) !important;
        }

        .form-label {
            margin-bottom: 8px;
        }

        @media (max-width: 768px) {
            .container-tight {
                padding: 1rem;
            }

            .card-header {
                padding: 2rem 1.5rem;
            }

            .card-body {
                padding: 2rem 1.5rem;
            }
        }
    </style>
@endsection
