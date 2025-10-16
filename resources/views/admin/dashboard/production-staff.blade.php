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
                        <div class="metric-icon me-3">📦</div>
                        <div class="metric-content">
                            <div class="metric-number" id="totalOrdersCount">
                                {{ isset($data['totalOrdersCount']) ? number_format($data['totalOrdersCount']) : '0' }}
                            </div>
                            <div class="metric-label">{{ __('Tổng số đơn hàng') }}</div>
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
                            <div class="metric-number" id="pendingProductionCount">
                                {{ isset($data['pendingProductionCount']) ? number_format($data['pendingProductionCount']) : '0' }}
                            </div>
                            <div class="metric-label">{{ __('Đơn hàng chờ sản xuất') }}</div>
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
                            <div class="metric-number" id="completedProductionCount">
                                {{ isset($data['completedProductionCount']) ? number_format($data['completedProductionCount']) : '0' }}
                            </div>
                            <div class="metric-label">{{ __('Đơn hàng đã hoàn thành') }}</div>
                        </div>
                    </div>
                    <div class="position-absolute bottom-0 start-0"
                        style="width: 100%; height: 3px; background: rgba(255,255,255,0.3);"></div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card metric-card gradient-purple text-white h-100 position-relative overflow-hidden">
                    <div class="card-body d-flex align-items-center">
                        <div class="metric-icon me-3">🛡️</div>
                        <div class="metric-content">
                            <div class="metric-number" id="warrantyOrdersCount">
                                {{ isset($data['warrantyOrdersCount']) ? number_format($data['warrantyOrdersCount']) : '0' }}
                            </div>
                            <div class="metric-label">{{ __('Đơn bảo hành') }}</div>
                        </div>
                    </div>
                    <div class="position-absolute bottom-0 start-0"
                        style="width: 100%; height: 3px; background: rgba(255,255,255,0.3);"></div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card metric-card gradient-teal text-white h-100 position-relative overflow-hidden">
                    <div class="card-body d-flex align-items-center">
                        <div class="metric-icon me-3">🔧</div>
                        <div class="metric-content">
                            <div class="metric-number" id="repairOrdersCount">
                                {{ isset($data['repairOrdersCount']) ? number_format($data['repairOrdersCount']) : '0' }}
                            </div>
                            <div class="metric-label">{{ __('Đơn sửa chữa') }}</div>
                        </div>
                    </div>
                    <div class="position-absolute bottom-0 start-0"
                        style="width: 100%; height: 3px; background: rgba(255,255,255,0.3);"></div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card metric-card gradient-red text-white h-100 position-relative overflow-hidden">
                    <div class="card-body d-flex align-items-center">
                        <div class="metric-icon me-3">⚙️</div>
                        <div class="metric-content">
                            <div class="metric-number" id="maintenanceOrdersCount">
                                {{ isset($data['maintenanceOrdersCount']) ? number_format($data['maintenanceOrdersCount']) : '0' }}
                            </div>
                            <div class="metric-label">{{ __('Đơn bảo dưỡng') }}</div>
                        </div>
                    </div>
                    <div class="position-absolute bottom-0 start-0"
                        style="width: 100%; height: 3px; background: rgba(255,255,255,0.3);"></div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card metric-card gradient-yellow text-white h-100 position-relative overflow-hidden">
                    <div class="card-body d-flex align-items-center">
                        <div class="metric-icon me-3">🛡️⏳</div>
                        <div class="metric-content">
                            <div class="metric-number" id="pendingWarrantyCount">
                                {{ isset($data['pendingWarrantyCount']) ? number_format($data['pendingWarrantyCount']) : '0' }}
                            </div>
                            <div class="metric-label">{{ __('Bảo hành chờ xử lý') }}</div>
                        </div>
                    </div>
                    <div class="position-absolute bottom-0 start-0"
                        style="width: 100%; height: 3px; background: rgba(255,255,255,0.3);"></div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card metric-card gradient-indigo text-white h-100 position-relative overflow-hidden">
                    <div class="card-body d-flex align-items-center">
                        <div class="metric-icon me-3">🔧⏳</div>
                        <div class="metric-content">
                            <div class="metric-number" id="pendingRepairCount">
                                {{ isset($data['pendingRepairCount']) ? number_format($data['pendingRepairCount']) : '0' }}
                            </div>
                            <div class="metric-label">{{ __('Sửa chữa chờ xử lý') }}</div>
                        </div>
                    </div>
                    <div class="position-absolute bottom-0 start-0"
                        style="width: 100%; height: 3px; background: rgba(255,255,255,0.3);"></div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card metric-card gradient-pink text-white h-100 position-relative overflow-hidden">
                    <div class="card-body d-flex align-items-center">
                        <div class="metric-icon me-3">⚙️⏳</div>
                        <div class="metric-content">
                            <div class="metric-number" id="pendingMaintenanceCount">
                                {{ isset($data['pendingMaintenanceCount']) ? number_format($data['pendingMaintenanceCount']) : '0' }}
                            </div>
                            <div class="metric-label">{{ __('Bảo dưỡng chờ xử lý') }}</div>
                        </div>
                    </div>
                    <div class="position-absolute bottom-0 start-0"
                        style="width: 100%; height: 3px; background: rgba(255,255,255,0.3);"></div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="chart-header">
                    <h3>{{ __('Phân loại đơn hàng') }}</h3>
                </div>
                <div class="chart-container">
                    <canvas id="orderTypeChart"></canvas>
                </div>
            </div>

            <div class="col-md-6">
                <div class="chart-header">
                    <h3>{{ __('Tình trạng sản xuất') }}</h3>
                </div>
                <div class="chart-container">
                    <canvas id="productionStatusChart"></canvas>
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

            const orderTypeCtx = $('#orderTypeChart')[0].getContext('2d');
            const orderTypeChart = new Chart(orderTypeCtx, {
                type: 'doughnut',
                data: {
                    labels: ['{{ __('Đơn bảo hành') }}', '{{ __('Đơn sửa chữa') }}',
                        '{{ __('Đơn bảo dưỡng') }}'
                    ],
                    datasets: [{
                        data: [
                            dashboardData.warrantyOrdersCount || 0,
                            dashboardData.repairOrdersCount || 0,
                            dashboardData.maintenanceOrdersCount || 0
                        ],
                        backgroundColor: ['#8b5cf6', '#14b8a6', '#ef4444'],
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
                                    label += context.parsed + ' đơn';
                                    return label;
                                }
                            }
                        }
                    }
                }
            });

            const productionStatusCtx = $('#productionStatusChart')[0].getContext('2d');
            const productionStatusChart = new Chart(productionStatusCtx, {
                type: 'pie',
                data: {
                    labels: ['{{ __('Chờ sản xuất') }}', '{{ __('Đã hoàn thành') }}'],
                    datasets: [{
                        data: [
                            dashboardData.pendingProductionCount || 0,
                            dashboardData.completedProductionCount || 0
                        ],
                        backgroundColor: ['#f59e0b', '#10b981'],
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
                                    label += context.parsed + ' đơn';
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
