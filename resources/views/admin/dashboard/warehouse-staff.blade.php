@extends('admin.layouts.master')

@include('admin.dashboard.style')

@section('content')
    <div class="page-body">
        <div class="container-xl">
            @include('admin.dashboard.partials.task')
        </div>
    </div>
    <div class="container-fluid">
        <div class="row g-3 mb-3 mt-3">
            <div class="col-lg-6 col-md-6 col-sm-12">
                <div class="card metric-card gradient-blue text-white h-100 position-relative overflow-hidden">
                    <div class="card-body d-flex align-items-center">
                        <div class="metric-icon me-3">🔢</div>
                        <div class="metric-content">
                            <div class="metric-number" id="totalMaterials">
                                {{ isset($data['totalMaterials']) ? number_format($data['totalMaterials']) : '0' }}
                            </div>
                            <div class="metric-label">{{ __('Tổng số linh kiện') }}</div>
                        </div>
                    </div>
                    <div class="position-absolute bottom-0 start-0"
                        style="width: 100%; height: 3px; background: rgba(255,255,255,0.3);"></div>
                </div>
            </div>

            <div class="col-lg-6 col-md-6 col-sm-12">
                <div class="card metric-card gradient-green text-white h-100 position-relative overflow-hidden">
                    <div class="card-body d-flex align-items-center">
                        <div class="metric-icon me-3">✅</div>
                        <div class="metric-content">
                            <div class="metric-number" id="inStockMaterials">
                                {{ isset($data['inStockMaterials']) ? number_format($data['inStockMaterials']) : '0' }}
                            </div>
                            <div class="metric-label">{{ __('Linh kiện còn hàng') }}</div>
                        </div>
                    </div>
                    <div class="position-absolute bottom-0 start-0"
                        style="width: 100%; height: 3px; background: rgba(255,255,255,0.3);"></div>
                </div>
            </div>

            <div class="col-lg-6 col-md-6 col-sm-12">
                <div class="card metric-card gradient-teal text-white h-100 position-relative overflow-hidden">
                    <div class="card-body d-flex align-items-center">
                        <div class="metric-icon me-3">⚠️</div>
                        <div class="metric-content">
                            <div class="metric-number" id="lowStockMaterials">
                                {{ isset($data['lowStockMaterials']) ? number_format($data['lowStockMaterials']) : '0' }}
                            </div>
                            <div class="metric-label">{{ __('Linh kiện sắp hết hàng') }}</div>
                        </div>
                    </div>
                    <div class="position-absolute bottom-0 start-0"
                        style="width: 100%; height: 3px; background: rgba(255,255,255,0.3);"></div>
                </div>
            </div>

            <div class="col-lg-6 col-md-6 col-sm-12">
                <div class="card metric-card gradient-red text-white h-100 position-relative overflow-hidden">
                    <div class="card-body d-flex align-items-center">
                        <div class="metric-icon me-3">❌</div>
                        <div class="metric-content">
                            <div class="metric-number" id="outOfStockMaterials">
                                {{ isset($data['outOfStockMaterials']) ? number_format($data['outOfStockMaterials']) : '0' }}
                            </div>
                            <div class="metric-label">{{ __('Linh kiện đã hết hàng') }}</div>
                        </div>
                    </div>
                    <div class="position-absolute bottom-0 start-0"
                        style="width: 100%; height: 3px; background: rgba(255,255,255,0.3);"></div>
                </div>
            </div>
        </div>
    </div>
@endsection
