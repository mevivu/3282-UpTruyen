@extends('admin.layouts.guest.master')

@section('content')
    <div class="page page-center">
        <div class="container-tight py-4">
            <div class="row justify-content-center">
                <div class="card shadow-lg border-0 text-center">
                    <!-- Animated Success Icon -->
                    <div class="card-body p-5">
                        <div class="success-animation mb-4">
                            <div class="checkmark-circle">
                                <svg xmlns="http://www.w3.org/2000/svg" class="text-success checkmark-icon" width="100"
                                    height="100" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                    <path
                                        d="M17 3.34a10 10 0 1 1 -14.995 8.984l-.005 -.324l.005 -.324a10 10 0 0 1 14.995 -8.336zm-1.293 5.953a1 1 0 0 0 -1.32 -.083l-.094 .083l-3.293 3.292l-1.293 -1.292l-.094 -.083a1 1 0 0 0 -1.403 1.403l.083 .094l2 2l.094 .083a1 1 0 0 0 1.226 0l.094 -.083l4 -4l.083 -.094a1 1 0 0 0 -.083 -1.32z"
                                        stroke-width="0" fill="currentColor"></path>
                                </svg>
                            </div>
                        </div>

                        <!-- Success Content -->
                        <div class="success-content">
                            <h2 class="text-success fw-bold mb-3 success-title">{{ __('success_title') }}</h2>
                            <p class="text-muted mb-4 fs-6 lh-base success-message">
                                {{ __('password_reset_success_message') }}</p>

                            <!-- Additional Success Info -->
                            <div class="alert alert-success border-0 bg-light-success mb-4">
                                <div class="d-flex align-items-center justify-content-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class=" me-2" width="20" height="20"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                        <path d="M9 12l2 2l4 -4"></path>
                                        <path
                                            d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3">
                                        </path>
                                    </svg>
                                    <small class="text-success mb-0 fw-medium">
                                        {{ __('security_updated') }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .card {
            border-radius: 20px;
            overflow: hidden;
        }

        .bg-light-success {
            background-color: #d1e7dd !important;
        }

        .success-animation {
            position: relative;
        }

        .checkmark-circle {
            display: inline-block;
            animation: scaleIn 0.6s ease-in-out;
        }

        .checkmark-icon {
            animation: checkmark 0.8s ease-in-out 0.3s both;
            font-size: 100px;
        }

        .success-title {
            animation: slideInUp 0.6s ease-out 0.5s both;
            opacity: 0;
        }

        .success-message {
            animation: slideInUp 0.6s ease-out 0.7s both;
            opacity: 0;
        }

        .action-buttons {
            animation: slideInUp 0.6s ease-out 0.9s both;
            opacity: 0;
        }

        .btn-success {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.4);
        }

        .btn-outline-secondary {
            border-width: 2px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-outline-secondary:hover {
            transform: translateY(-1px);
        }

        .shadow-lg {
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1) !important;
        }

        .card-footer {
            border-radius: 0 0 20px 20px;
        }

        /* Animations */
        @keyframes scaleIn {
            0% {
                transform: scale(0);
                opacity: 0;
            }

            50% {
                transform: scale(1.1);
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        @keyframes checkmark {
            0% {
                transform: scale(0) rotate(45deg);
                opacity: 0;
            }

            100% {
                transform: scale(1) rotate(0deg);
                opacity: 1;
            }
        }

        @keyframes slideInUp {
            0% {
                transform: translateY(30px);
                opacity: 0;
            }

            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        .checkmark-circle:hover {
            animation: pulse 1s infinite;
        }

        @media (max-width: 768px) {
            .container-tight {
                padding: 1rem;
            }

            .card-body {
                padding: 2rem 1.5rem;
            }

            .checkmark-icon {
                width: 80px;
                height: 80px;
            }

            .success-title {
                font-size: 1.5rem;
            }
        }
    </style>
@endsection
