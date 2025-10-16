@extends('admin.layouts.master')

@section('content')
    <!-- Task Management -->
    <div class="row">
        <div class="col-12">
            @include('admin.dashboard.partials.task')
        </div>
    </div>
    <div class="page-body">
        <div class="container-xl">
            @include('admin.dashboard.partials.date-filter')
            <!-- Business Overview Cards -->
            <div class="row mb-4">
                <div class="col-12">
                    <h3 class="mb-3">📊 Tổng quan Kinh doanh</h3>
                </div>
                <div class="col-md-3">
                    <div class="card bg-azure text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="card-title">{{ number_format($data['newCustomersCount']) }}</h4>
                                    <p class="card-text">Khách hàng mới</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-users fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-teal text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="card-title">{{ number_format($data['totalCommissionAmount']) }} VNĐ</h4>
                                    <p class="card-text">Tổng hoa hồng</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-dollar-sign fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-orange text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="card-title">{{ number_format($data['unpaidCommissionAmount']) }} VNĐ</h4>
                                    <p class="card-text">Hoa hồng chưa thanh toán</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-clock fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-cyan text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="card-title">{{ number_format($data['totalOrdersCount']) }}</h4>
                                    <p class="card-text">Tổng đơn hàng</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-shopping-cart fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Financial Overview Cards -->
            <div class="row mb-4">
                <div class="col-12">
                    <h3 class="mb-3">💰 Tổng quan Tài chính</h3>
                </div>
                <div class="col-md-3">
                    <div class="card bg-lime text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="card-title">{{ number_format($data['totalRevenue']) }} VNĐ</h4>
                                    <p class="card-text">Tổng doanh thu</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-chart-line fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-indigo text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="card-title">{{ number_format($data['paidAmount']) }} VNĐ</h4>
                                    <p class="card-text">Đã thanh toán</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-check-circle fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-yellow text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="card-title">{{ number_format($data['unpaidAmount']) }} VNĐ</h4>
                                    <p class="card-text">Chưa thanh toán</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-exclamation-triangle fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-purple text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="card-title">{{ number_format($data['completedOrdersCount']) }}</h4>
                                    <p class="card-text">Đơn đã hoàn thành</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-check-double fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Production & Warehouse Overview -->
            <div class="row mb-4">
                <div class="col-12">
                    <h3 class="mb-3">🏭 Tổng quan Sản xuất & Thu mua</h3>
                </div>
                <div class="col-md-3">
                    <div class="card bg-pink text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="card-title">{{ number_format($data['pendingProductionCount']) }}</h4>
                                    <p class="card-text">Đơn chờ sản xuất</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-clock fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-green text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="card-title">{{ number_format($data['completedProductionCount']) }}</h4>
                                    <p class="card-text">Đơn đã sản xuất</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-check-circle fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-blue text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="card-title">{{ number_format($data['totalMaterials']) }}</h4>
                                    <p class="card-text">Tổng vật liệu</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-boxes fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-red text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="card-title">{{ number_format($data['lowStockMaterials']) }}</h4>
                                    <p class="card-text">Vật liệu sắp hết</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-exclamation-triangle fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Staff & Task Overview -->
            <div class="row mb-4">
                <div class="col-12">
                    <h3 class="mb-3">👥 Tổng quan Nhân sự & Công việc</h3>
                </div>
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="card-title">{{ number_format($data['totalAdmins']) }}</h4>
                                    <p class="card-text">Tổng nhân viên</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-users fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="card-title">{{ number_format($data['activeAdmins']) }}</h4>
                                    <p class="card-text">Nhân viên hoạt động</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-user-check fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="card-title">{{ number_format($data['totalTasks']) }}</h4>
                                    <p class="card-text">Tổng công việc</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-tasks fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="card-title">{{ number_format($data['pendingTasks']) }}</h4>
                                    <p class="card-text">Công việc chờ xử lý</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-hourglass-half fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Review Overview -->
            <div class="row mb-4">
                <div class="col-12">
                    <h3 class="mb-3">⭐ Tổng quan Đánh giá</h3>
                </div>
                <div class="col-md-3">
                    <div class="card bg-muted text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="card-title">{{ number_format($data['totalReview']) }}</h4>
                                    <p class="card-text">Tổng đánh giá</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-star fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-dark text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="card-title">{{ number_format($data['warrantyReview']) }}</h4>
                                    <p class="card-text">Đánh giá Bảo hành</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-shield-alt fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="card-title">{{ number_format($data['repairReview']) }}</h4>
                                    <p class="card-text">Đánh giá Sửa chữa</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-wrench fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-secondary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="card-title">{{ number_format($data['maintenanceReview']) }}</h4>
                                    <p class="card-text">Đánh giá Bảo trì</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-tools fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Average Rating Overview -->
            <div class="row mb-4">
                <div class="col-12">
                    <h3 class="mb-3">📊 Điểm đánh giá trung bình</h3>
                </div>
                <div class="col-md-3">
                    <div class="card bg-facebook text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="card-title">{{ number_format($data['avgRating'], 2) }}/5</h4>
                                    <p class="card-text">Điểm TB chung</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-star-half-alt fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-twitter text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="card-title">{{ number_format($data['avgRatingWarranty'], 2) }}/5</h4>
                                    <p class="card-text">Điểm TB Bảo hành</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-shield-alt fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-google text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="card-title">{{ number_format($data['avgRatingRepair'], 2) }}/5</h4>
                                    <p class="card-text">Điểm TB Sửa chữa</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-wrench fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-youtube text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="card-title">{{ number_format($data['avgRatingMaintenance'], 2) }}/5</h4>
                                    <p class="card-text">Điểm TB Bảo trì</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-tools fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">📈 Trạng thái Đơn hàng</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="orderStatusChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">🏭 Trạng thái Sản xuất</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="productionChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">📦 Tình trạng Kho</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="warehouseChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">💳 Trạng thái Thanh toán</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="paymentChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">💰 Doanh thu theo Loại đơn</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="revenueChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">📋 Trạng thái Công việc</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="taskChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Order Status Chart
        const orderStatusCtx = document.getElementById('orderStatusChart').getContext('2d');
        new Chart(orderStatusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Đã duyệt', 'Hoàn thành', 'Từ chối', 'Chờ duyệt'],
                datasets: [{
                    data: @json($data['orderStatusCount']),
                    backgroundColor: ['#28a745', '#007bff', '#dc3545', '#ffc107']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Revenue Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        new Chart(revenueCtx, {
            type: 'bar',
            data: {
                labels: ['Bảo hành', 'Sửa chữa', 'Bảo dưỡng', 'Đơn thường'],
                datasets: [{
                    label: 'Doanh thu (VNĐ)',
                    data: [
                        {{ $data['warrantyRevenue'] }},
                        {{ $data['repairRevenue'] }},
                        {{ $data['maintenanceRevenue'] }},
                        {{ $data['orderRevenue'] }}
                    ],
                    backgroundColor: ['#28a745', '#007bff', '#ffc107', '#6f42c1']
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return new Intl.NumberFormat('vi-VN').format(value) + ' VNĐ';
                            }
                        }
                    }
                }
            }
        });

        // Production Chart
        const productionCtx = document.getElementById('productionChart').getContext('2d');
        new Chart(productionCtx, {
            type: 'pie',
            data: {
                labels: ['Chờ sản xuất', 'Đã sản xuất'],
                datasets: [{
                    data: [{{ $data['pendingProductionCount'] }},
                        {{ $data['completedProductionCount'] }}
                    ],
                    backgroundColor: ['#ffc107', '#28a745']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Warehouse Chart
        const warehouseCtx = document.getElementById('warehouseChart').getContext('2d');
        new Chart(warehouseCtx, {
            type: 'doughnut',
            data: {
                labels: ['Còn hàng', 'Sắp hết', 'Hết hàng'],
                datasets: [{
                    data: [
                        {{ $data['inStockMaterials'] }},
                        {{ $data['lowStockMaterials'] }},
                        {{ $data['outOfStockMaterials'] }}
                    ],
                    backgroundColor: ['#28a745', '#ffc107', '#dc3545']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Payment Chart
        const paymentCtx = document.getElementById('paymentChart').getContext('2d');
        new Chart(paymentCtx, {
            type: 'doughnut',
            data: {
                labels: ['Đã thanh toán', 'Chưa thanh toán'],
                datasets: [{
                    data: [{{ $data['paidOrdersCount'] }}, {{ $data['unpaidOrdersCount'] }}],
                    backgroundColor: ['#28a745', '#dc3545']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Task Chart
        const taskCtx = document.getElementById('taskChart').getContext('2d');
        new Chart(taskCtx, {
            type: 'bar',
            data: {
                labels: ['Hoàn thành', 'Đang xử lý', 'Chờ xử lý'],
                datasets: [{
                    label: 'Số lượng công việc',
                    data: [
                        {{ $data['completedTasks'] }},
                        {{ $data['inProgressTasks'] }},
                        {{ $data['pendingTasks'] }}
                    ],
                    backgroundColor: ['#28a745', '#007bff', '#ffc107']
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
@endsection
