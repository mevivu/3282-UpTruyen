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
                            <div class="metric-number" id="unpaidCommissionAmount">
                                {{ isset($data['unpaidCommissionAmount']) ? format_price($data['unpaidCommissionAmount']) : '0' }}
                            </div>
                            <div class="metric-label">{{ __('Hoa hồng chưa thanh toán') }}</div>
                        </div>
                    </div>
                    <div class="position-absolute bottom-0 start-0"
                        style="width: 100%; height: 3px; background: rgba(255,255,255,0.3);"></div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card metric-card gradient-green text-white h-100 position-relative overflow-hidden">
                    <div class="card-body d-flex align-items-center">
                        <div class="metric-icon me-3">📈</div>
                        <div class="metric-content">
                            <div class="metric-number" id="totalCommissionAmount">
                                {{ isset($data['totalCommissionAmount']) ? format_price($data['totalCommissionAmount']) : '0đ' }}
                            </div>
                            <div class="metric-label">{{ __('Tổng hoa hồng') }}</div>
                        </div>
                    </div>
                    <div class="position-absolute bottom-0 start-0"
                        style="width: 100%; height: 3px; background: rgba(255,255,255,0.3);"></div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card metric-card gradient-purple text-white h-100 position-relative overflow-hidden">
                    <div class="card-body d-flex align-items-center">
                        <div class="metric-icon me-3">👥</div>
                        <div class="metric-content">
                            <div class="metric-number" id="newCustomersCount">
                                {{ isset($data['newCustomersCount']) ? number_format($data['newCustomersCount']) : '0' }}
                            </div>
                            <div class="metric-label">{{ __('Số khách hàng mới') }}</div>
                        </div>
                    </div>
                    <div class="position-absolute bottom-0 start-0"
                        style="width: 100%; height: 3px; background: rgba(255,255,255,0.3);"></div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="chart-header">
                    <h3>{{ __('Tình hình đơn hàng') }}</h3>
                </div>
                <div class="chart-container">
                    <canvas id="orderStatusChart"></canvas>
                </div>
            </div>

            <div class="col-md-6">
                <div class="chart-header">
                    <h3>{{ __('Tình hình hoa hồng') }}</h3>
                </div>
                <div class="chart-container">
                    <canvas id="commissionChart"></canvas>
                </div>
            </div>

            <div class="activity-section">
                <div class="chart-card full">
                    <div class="chart-header">
                        <h3>{{ __('Chi tiết hoa hồng từng đơn hàng') }}</h3>
                    </div>
                    <div class="activity-list" id="activityList">
                        @foreach ($data['orders'] as $order)
                            <div class="activity-item">
                                <div
                                    class="activity-icon {{ in_array($order->status, ['approved', 'completed']) ? 'success' : 'warning' }}">
                                    📦
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">Đơn hàng #{{ $order->id }}</div>
                                    <div class="activity-desc">
                                        {{ App\Enums\Order\OrderStatus::getDescription($order->status) }}</div>
                                    <div class="activity-desc">
                                        <span
                                            class="{{ in_array($order->status, ['approved', 'completed']) ? 'text-success' : 'text-muted' }}">
                                            {{ in_array($order->status, ['approved', 'completed']) ? '+' : '' }}{{ format_price($order->commission) }}
                                        </span>
                                    </div>
                                    <div class="activity-time">Ngày tạo đơn:
                                        {{ $order->created_at->format('d/m/Y H:i:s') }}</div>
                                </div>
                                <div class="d-flex align-items-center">
                                    <a href="{{ route('admin.order.edit', $order->id) }}"
                                        class="btn btn-outline-primary">
                                        <i class="ti ti-eye"></i>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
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

            const orderStatusCtx = $('#orderStatusChart')[0].getContext('2d');
            const orderStatusChart = new Chart(orderStatusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['{{ __('Đã duyệt') }}', '{{ __('Đã hoàn thành') }}',
                        '{{ __('Đã từ chối') }}',
                        '{{ __('Đang chờ') }}'
                    ],
                    datasets: [{
                        data: dashboardData.orderStatusCount,
                        backgroundColor: ['Blue ', 'Green', 'Red', 'Orange'],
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
                        }
                    }
                }
            });

            const commissionCtx = $('#commissionChart')[0].getContext('2d');
            const commissionChart = new Chart(commissionCtx, {
                type: 'pie',
                data: {
                    labels: ['{{ __('Đã thanh toán') }}', '{{ __('Chưa thanh toán') }}'],
                    datasets: [{
                        data: dashboardData.commissionCount,
                        backgroundColor: ['Green', 'Red'],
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
                        }
                    }
                }
            });
        });
    </script>
@endpush
