@extends('admin.layouts.master')

@include('admin.dashboard.style')
<script src="{{ asset('libs/chart/chart.min.js') }}"></script>

@section('content')
    <script>
        window.dashboardData = @json($data ?? []);
    </script>
    <div class="page-body">
        <div class="container-xl">
            @include('admin.dashboard.partials.task')
        </div>
    </div>
    <div class="container-fluid">
        <!-- Date Filter Section -->
        @include('admin.dashboard.partials.date-filter')
        <div class="row g-3 mb-3 mt-3">
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card metric-card gradient-blue text-white h-100 position-relative overflow-hidden">
                    <div class="card-body d-flex align-items-center">
                        <div class="metric-icon me-3">💰</div>
                        <div class="metric-content">
                            <div class="metric-number" id="totalRevenue">
                                {{ isset($data['totalRevenue']) ? format_price($data['totalRevenue']) : '0đ' }}
                            </div>
                            <div class="metric-label">{{ __('Tổng doanh thu') }}</div>
                        </div>
                    </div>
                    <div class="position-absolute bottom-0 start-0"
                        style="width: 100%; height: 3px; background: rgba(255,255,255,0.3);"></div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card metric-card gradient-green text-white h-100 position-relative overflow-hidden">
                    <div class="card-body d-flex align-items-center">
                        <div class="metric-icon me-3">✅</div>
                        <div class="metric-content">
                            <div class="metric-number" id="paidAmount">
                                {{ isset($data['paidAmount']) ? format_price($data['paidAmount']) : '0đ' }}
                            </div>
                            <div class="metric-label">{{ __('Đã thanh toán') }}</div>
                        </div>
                    </div>
                    <div class="position-absolute bottom-0 start-0"
                        style="width: 100%; height: 3px; background: rgba(255,255,255,0.3);"></div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card metric-card gradient-orange text-white h-100 position-relative overflow-hidden">
                    <div class="card-body d-flex align-items-center">
                        <div class="metric-icon me-3">⏳</div>
                        <div class="metric-content">
                            <div class="metric-number" id="unpaidAmount">
                                {{ isset($data['unpaidAmount']) ? format_price($data['unpaidAmount']) : '0đ' }}
                            </div>
                            <div class="metric-label">{{ __('Chưa thanh toán') }}</div>
                        </div>
                    </div>
                    <div class="position-absolute bottom-0 start-0"
                        style="width: 100%; height: 3px; background: rgba(255,255,255,0.3);"></div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card metric-card gradient-purple text-white h-100 position-relative overflow-hidden">
                    <div class="card-body d-flex align-items-center">
                        <div class="metric-icon me-3">📋</div>
                        <div class="metric-content">
                            <div class="metric-number" id="completedOrdersCount">
                                {{ isset($data['completedOrdersCount']) ? number_format($data['completedOrdersCount']) : '0' }}
                                / {{ isset($data['totalOrdersCount']) ? number_format($data['totalOrdersCount']) : '0' }}
                            </div>
                            <div class="metric-label">{{ __('Hóa đơn hoàn thành') }}</div>
                        </div>
                    </div>
                    <div class="position-absolute bottom-0 start-0"
                        style="width: 100%; height: 3px; background: rgba(255,255,255,0.3);"></div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card metric-card gradient-teal text-white h-100 position-relative overflow-hidden">
                    <div class="card-body d-flex align-items-center">
                        <div class="metric-icon me-3">📝</div>
                        <div class="metric-content">
                            <div class="metric-number" id="paidOrdersCount">
                                {{ isset($data['paidOrdersCount']) ? number_format($data['paidOrdersCount']) : '0' }}
                            </div>
                            <div class="metric-label">{{ __('Số đơn đã thanh toán') }}</div>
                        </div>
                    </div>
                    <div class="position-absolute bottom-0 start-0"
                        style="width: 100%; height: 3px; background: rgba(255,255,255,0.3);"></div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card metric-card gradient-red text-white h-100 position-relative overflow-hidden">
                    <div class="card-body d-flex align-items-center">
                        <div class="metric-icon me-3">📄</div>
                        <div class="metric-content">
                            <div class="metric-number" id="unpaidOrdersCount">
                                {{ isset($data['unpaidOrdersCount']) ? number_format($data['unpaidOrdersCount']) : '0' }}
                            </div>
                            <div class="metric-label">{{ __('Số đơn chưa thanh toán') }}</div>
                        </div>
                    </div>
                    <div class="position-absolute bottom-0 start-0"
                        style="width: 100%; height: 3px; background: rgba(255,255,255,0.3);"></div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="chart-header">
                    <h3>{{ __('Doanh thu theo loại đơn hàng') }}</h3>
                </div>
                <div class="chart-container">
                    <canvas id="revenueByOrderTypeChart"></canvas>
                </div>
            </div>

            <div class="col-md-6">
                <div class="chart-header">
                    <h3>{{ __('Tình hình thanh toán') }}</h3>
                </div>
                <div class="chart-container">
                    <canvas id="paymentStatusChart"></canvas>
                </div>
            </div>
        </div>
    </div>
@endsection

@include('admin.dashboard.script.choose-date-filter')

@push('custom-js')
    <script>
        $(document).ready(function() {
            // Get dashboard data from PHP
            const dashboardData = window.dashboardData || {};

            const revenueByOrderTypeCtx = $('#revenueByOrderTypeChart')[0].getContext('2d');
            const revenueByOrderTypeChart = new Chart(revenueByOrderTypeCtx, {
                type: 'doughnut',
                data: {
                    labels: ['{{ __('Đơn bảo hành') }}', '{{ __('Đơn sửa chữa') }}',
                        '{{ __('Đơn bảo dưỡng') }}', '{{ __('Đơn hàng') }}'
                    ],
                    datasets: [{
                        data: [
                            dashboardData.warrantyRevenue || 0,
                            dashboardData.repairRevenue || 0,
                            dashboardData.maintenanceRevenue || 0,
                            dashboardData.orderRevenue || 0
                        ],
                        backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6'],
                        borderWidth: 0,
                        hoverOffset: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                usePointStyle: true
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    label += new Intl.NumberFormat('vi-VN', {
                                        style: 'currency',
                                        currency: 'VND'
                                    }).format(context.parsed);
                                    return label;
                                }
                            }
                        }
                    }
                }
            });

            const paymentStatusCtx = $('#paymentStatusChart')[0].getContext('2d');
            const paymentStatusChart = new Chart(paymentStatusCtx, {
                type: 'pie',
                data: {
                    labels: ['{{ __('Đã thanh toán') }}', '{{ __('Chưa thanh toán') }}'],
                    datasets: [{
                        data: [
                            dashboardData.paidAmount || 0,
                            dashboardData.unpaidAmount || 0
                        ],
                        backgroundColor: ['#10b981', '#ef4444'],
                        borderWidth: 0,
                        hoverOffset: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                usePointStyle: true
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    label += new Intl.NumberFormat('vi-VN', {
                                        style: 'currency',
                                        currency: 'VND'
                                    }).format(context.parsed);
                                    return label;
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
@endpush
