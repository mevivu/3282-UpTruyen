<div class="col-12 col-md-9">
    <!-- Service Information Section -->
    <div class="card mb-3">
        <div class="card-header justify-content-center">
            <h2 class="mb-0"><i class="ti ti-settings"></i> {{ __('Thông tin Dịch vụ') }}</h2>
        </div>
        <div class="row card-body">
            <div class="mb-3">
                <label class="control-label d-inline"><i class="ti ti-service"></i> {{ __('Tên dịch vụ') }}: </label>
                @if ($instance->service)
                    <a href="{{ route('admin.service.edit', $instance->service->id) }}" class="text-decoration-none">
                        <i class="ti ti-link"></i> {{ $instance->service->name ?? 'N/A' }}
                    </a>
                @else
                    <span class="text-muted">{{ __('Chưa có dịch vụ') }}</span>
                @endif
            </div>
            <div class="mb-3">
                <label class="control-label d-inline"><i class="ti ti-category"></i> {{ __('Loại dịch vụ') }}: </label>
                @if ($instance->service)
                    <span>{{ $instance->service->from_price ? format_price($instance->service->from_price) : 'N/A' }} -
                        {{ $instance->service->to_price ? format_price($instance->service->to_price) : 'N/A' }}</span>
                @else
                    <span class="text-white badge bg-primary"><strong>Bảo hành</strong></span>
                @endif
            </div>
            <div class="mb-3">
                <label class="control-label d-inline"><i class="ti ti-note"></i> {{ __('Ghi chú yêu cầu') }}: </label>
                <span>{{ $instance->note ?? __('Không có ghi chú') }}</span>
            </div>
        </div>
    </div>

    <!-- Customer Information Section -->
    <div class="card mb-3">
        <div class="card-header justify-content-center">
            <h2 class="mb-0"><i class="ti ti-user"></i> {{ __('Thông tin Khách hàng') }}</h2>
        </div>
        <div class="row card-body">
            <div class="mb-3">
                <label class="control-label d-inline"><i class="ti ti-user-circle"></i> {{ __('Họ tên') }}: </label>
                @if ($instance->customer)
                    <a href="{{ route('admin.customer.edit', $instance->customer->id) }}" class="text-decoration-none">
                        <i class="ti ti-link"></i> {{ $instance->customer->full_name ?? 'N/A' }}
                    </a>
                @else
                    <span class="text-muted">{{ __('Chưa có thông tin khách hàng') }}</span>
                @endif
            </div>
            <div class="mb-3">
                <label class="control-label d-inline"><i class="ti ti-phone"></i> {{ __('Số điện thoại') }}: </label>
                <span>{{ $instance->customer->customer_phone ?? 'N/A' }}</span>
            </div>
            <div class="mb-3">
                <label class="control-label d-inline"><i class="ti ti-mail"></i> {{ __('Email') }}: </label>
                <span>{{ $instance->customer->customer_email ?? 'N/A' }}</span>
            </div>
            <div class="mb-3">
                <label class="control-label d-inline"><i class="ti ti-map-pin"></i> {{ __('Địa chỉ') }}: </label>
                <span>{{ $instance->customer->customer_address ?? 'N/A' }}</span>
            </div>
        </div>
    </div>

    <!-- Vehicle Information Section -->
    <div class="card mb-3">
        <div class="card-header justify-content-center">
            <h2 class="mb-0"><i class="ti ti-car"></i> {{ __('Thông tin Phương tiện') }}</h2>
        </div>
        <div class="row card-body">
            <div class="mb-3">
                <label class="control-label d-inline"><i class="ti ti-car"></i> {{ __('Tên xe') }}: </label>
                @if ($instance->vehicle)
                    <a href="{{ route('admin.vehicle.edit', $instance->vehicle->id) }}" class="text-decoration-none">
                        <i class="ti ti-link"></i> {{ $instance->vehicle->name ?? 'N/A' }}
                    </a>
                @else
                    <span class="text-muted">{{ __('Chưa có thông tin xe') }}</span>
                @endif
            </div>
            <div class="mb-3">
                <label class="control-label d-inline"><i class="ti ti-tag"></i> {{ __('Hãng xe') }}: </label>
                <span>{{ $instance->vehicle->brand->name ?? 'N/A' }}</span>
            </div>
            <div class="mb-3">
                <label class="control-label d-inline"><i class="ti ti-palette"></i> {{ __('Màu sắc') }}: </label>
                <span>{{ $instance->vehicle->color ?? 'N/A' }}</span>
            </div>
            <div class="mb-3">
                <label class="control-label d-inline"><i class="ti ti-calendar"></i> {{ __('Năm sản xuất') }}: </label>
                <span>{{ $instance->vehicle->manufacture_year ?? 'N/A' }}</span>
            </div>
            <div class="mb-3">
                <label class="control-label d-inline"><i class="ti ti-currency-dong"></i> {{ __('Giá xe') }}: </label>
                <span>
                    @if ($instance->vehicle->price)
                        {{ format_price($instance->vehicle->price) }}
                    @else
                        N/A
                    @endif
                </span>
            </div>
        </div>
    </div>

    <!-- Images Section (if exists) -->
    @if ($instance->images && count($instance->images) > 0)
        <div class="card mb-3">
            <div class="card-header justify-content-center">
                <h2 class="mb-0"><i class="ti ti-photo"></i> {{ __('Hình ảnh đính kèm') }}</h2>
            </div>
            <div class="card-body">
                <div class="row g-2">
                    @foreach ($instance->images as $image)
                        <div class="col-md-4 col-sm-6">
                            <img src="{{ asset($image) }}" class="img-fluid rounded" alt="Service Request Image"
                                style="height: 200px; object-fit: cover; width: 100%;">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>
