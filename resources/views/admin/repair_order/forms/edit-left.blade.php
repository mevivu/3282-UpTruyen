<div class="col-12 col-md-9">
    <div class="card mb-3">
        <div class="card-header">
            <h2 class="mb-0">{{ __('Thông tin Đơn sửa chữa') }}</h2>
        </div>
        <div class="row card-body">
            <div class="card-header justify-content-center">
                <h2 class="mb-0"><i class="ti ti-list"></i> {{ __('Thông tin Yêu cầu') }}</h2>
            </div>
            <div class="row card-body">
                <div class="mb-3">
                    @if ($instance->service_request)
                        @php
                            $req = $instance->service_request;
                        @endphp
                        <ul class="list-unstyled">
                            <li><i class="ti ti-hash"></i> <strong>ID:</strong> {{ $req->id }}</li>
                            <li><i class="ti ti-note"></i> <strong>Ghi chú:</strong> {{ $req->note ?? 'N/A' }}</li>
                            <li>
                                <i class="ti ti-photo"></i> <strong>Hình ảnh:</strong>
                                @if (!empty($req->images) && $req->images->count() > 0)
                                    <div class="d-flex flex-wrap gap-2 mt-1">
                                        @foreach ($req->images as $img)
                                            <a href="{{ asset($img) }}" target="_blank">
                                                <img src="{{ asset($img) }}" alt="Image" class="img-thumbnail"
                                                    style="width: 100px; height: 100px; object-fit: cover;">
                                            </a>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-muted">Không có hình ảnh</span>
                                @endif
                            </li>
                            <li><i class="ti ti-category"></i> <strong>Loại:</strong> <span
                                    class="badge {{ \App\Enums\Service\ServiceType::getBadge($req->type) }}">{{ \App\Enums\Service\ServiceType::getDescription($req->type) }}</span>
                            </li>
                            <li><i class="ti ti-car"></i> <strong>Ghi chú tình trạng xe:</strong>
                                {{ $req->vehicle_condition_note ?? 'N/A' }}</li>
                            <li><i class="ti ti-flag"></i> <strong>Trạng thái:</strong>
                                <span
                                    class="badge {{ \App\Enums\DefaultStatus::getBadge($req->status) }}">{{ \App\Enums\DefaultStatus::getDescription($req->status) }}</span>
                            </li>
                            <li><i class="ti ti-calendar"></i> <strong>Ngày:</strong> {{ $req->date ?? 'N/A' }}</li>
                            <li><i class="ti ti-clock"></i> <strong>Tạo lúc:</strong> {{ $req->created_at ?? 'N/A' }}
                            </li>
                            <li><i class="ti ti-clock-edit"></i> <strong>Cập nhật lúc:</strong>
                                {{ $req->updated_at ?? 'N/A' }}</li>
                        </ul>
                    @else
                        <span class="text-muted">{{ __('Yêu cầu được thực hiện bên ngoài') }}</span>
                    @endif
                </div>
            </div>


            <div class="card-header justify-content-center">
                <h2 class="mb-0"><i class="ti ti-settings"></i> {{ __('Thông tin Dịch vụ') }}</h2>
            </div>
            <div class="row card-body">
                <div class="mb-3">
                    @php
                        $services = $instance->services()->get();
                    @endphp
                    @if ($services->count() > 0)
                        @foreach ($services as $service)
                            <div class="mb-2">
                                <a href="{{ route('admin.service.edit', $service->id) }}" class="text-decoration-none">
                                    <i class="ti ti-link"></i> {{ $service->name ?? 'N/A' }}
                                </a>
                                <span class="ms-2 text-muted">
                                    ({{ $service->from_price ? format_price($service->from_price) : 'N/A' }} -
                                    {{ $service->to_price ? format_price($service->to_price) : 'N/A' }})
                                </span>
                            </div>
                        @endforeach
                    @else
                        <span class="text-muted">{{ __('Chưa có dịch vụ') }}</span>
                    @endif
                </div>
            </div>

            <div class="card-header justify-content-center">
                <h2 class="mb-0"><i class="ti ti-user"></i> {{ __('Thông tin Khách hàng') }}</h2>
            </div>
            <div class="row card-body">
                <div class="mb-3">
                    <label class="control-label d-inline"><i class="ti ti-user-circle"></i> {{ __('Họ tên') }}:
                    </label>
                    @if ($instance->customer)
                        <a href="{{ route('admin.customer.edit', $instance->customer->id) }}"
                            class="text-decoration-none">
                            <i class="ti ti-link"></i> {{ $instance->customer->full_name ?? 'N/A' }}
                        </a>
                    @else
                        <span class="text-muted">{{ __('Chưa có thông tin khách hàng') }}</span>
                    @endif
                </div>
                <div class="mb-3">
                    <label class="control-label d-inline"><i class="ti ti-phone"></i> {{ __('Số điện thoại') }}:
                    </label>
                    <span>{{ $instance->customer->customer_phone ?? 'N/A' }}</span>
                </div>
                <div class="mb-3">
                    <label class="control-label d-inline"><i class="ti ti-mail"></i> {{ __('Email') }}: </label>
                    <span>{{ $instance->customer->customer_email ?? 'N/A' }}</span>
                </div>
                <div class="mb-3">
                    <label class="control-label d-inline"><i class="ti ti-map-pin"></i> {{ __('Địa chỉ') }}:
                    </label>
                    <span>{{ $instance->customer->customer_address ?? 'N/A' }}</span>
                </div>
            </div>

            <div class="card-header justify-content-center">
                <h2 class="mb-0"><i class="ti ti-car"></i> {{ __('Thông tin Phương tiện') }}</h2>
            </div>
            <div class="row card-body">
                <div class="mb-3">
                    <label class="control-label d-inline"><i class="ti ti-car"></i> {{ __('Tên xe') }}: </label>
                    @if ($instance->vehicle)
                        <a href="{{ route('admin.vehicle.edit', $instance->vehicle->id) }}"
                            class="text-decoration-none">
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
                    <label class="control-label d-inline"><i class="ti ti-palette"></i> {{ __('Màu sắc') }}:
                    </label>
                    <span>{{ $instance->vehicle->color ?? 'N/A' }}</span>
                </div>
                <div class="mb-3">
                    <label class="control-label d-inline"><i class="ti ti-calendar"></i> {{ __('Năm sản xuất') }}:
                    </label>
                    <span>{{ $instance->vehicle->manufacture_year ?? 'N/A' }}</span>
                </div>
                <div class="mb-3">
                    <label class="control-label d-inline"><i class="ti ti-currency-dong"></i> {{ __('Giá xe') }}:
                    </label>
                    <span>
                        @if ($instance->vehicle->price)
                            {{ format_price($instance->vehicle->price) }}
                        @else
                            N/A
                        @endif
                    </span>
                </div>
            </div>

            <div class="card-header justify-content-center">
                <h2 class="mb-0"><i class="ti ti-users"></i> {{ __('Thông tin Nhân viên') }}</h2>
            </div>
            <div class="row card-body">
                <div class="mb-3">
                    <label class="control-label d-inline"><i class="ti ti-user-circle"></i>
                        {{ __('Kế toán xử lý') }}:
                    </label>
                    @if ($instance->accountant)
                        <a href="{{ route('admin.admin.edit', $instance->accountant->id) }}"
                            class="text-decoration-none">
                            <i class="ti ti-link"></i> {{ $instance->accountant->full_name ?? 'N/A' }}
                        </a>
                    @else
                        <span class="text-muted">{{ __('Chưa có thông tin kế toán') }}</span>
                    @endif
                </div>
                <div class="mb-3">
                    <label class="control-label d-inline"><i class="ti ti-user-check"></i>
                        {{ __('Kỹ thuật viên thực hiện') }}: </label>
                    @if ($instance->production)
                        <a href="{{ route('admin.admin.edit', $instance->production->id) }}"
                            class="text-decoration-none">
                            <i class="ti ti-link"></i> {{ $instance->production->full_name ?? 'N/A' }}
                        </a>
                    @else
                        <span class="text-muted">{{ __('Chưa có thông tin kỹ thuật viên') }}</span>
                    @endif
                </div>
            </div>

            <div class="mb-3 col-md-4">
                <label class="control-label"><i class="ti ti-currency-dollar"></i>
                    {{ __('Tổng tiền công') }}: <span class="text-danger">*</span></label>
                <x-input-price id="total_labor_amount" name="total_labor_amount" :required="true"
                    :value="$instance->total_labor_amount" />
            </div>
            <div class="mb-3 col-md-4">
                <label class="control-label"><i class="ti ti-currency-dollar"></i>
                    {{ __('Tổng tiền vật tư') }}:</label>
                <x-input-price disabled id="total_material_amount" name="total_material_amount" :value="$instance->total_material_amount" />
            </div>
            <div class="mb-3 col-md-4">
                <label class="control-label"><i class="ti ti-currency-dollar"></i>
                    {{ __('Tổng đơn') }}: </label>
                <x-input-price disabled id="total_amount" name="total_amount" :value="$instance->total_amount" />
            </div>
            <x-input type="hidden" id="total_material_amount" name="total_material_amount" :value="$instance->total_material_amount" />
            <div class="mb-3 maintenance-order-items-container">
                @foreach ($instance->items as $item)
                    <div class="material-item mb-3 p-3 border rounded shadow-sm d-flex align-items-start bg-white">
                        <img src="{{ asset($item->material->avatar) }}" alt="{{ $item->material->name }}"
                            class="rounded-3 me-3 shadow-sm" style="width:80px;height:80px;object-fit:cover;">
                        <div class="flex-grow-1">
                            <div class="mb-2">
                                <h5 class="mb-1">{{ $item->material->name }}</h5>
                                <div class="d-flex align-items-center gap-3">
                                    <span class="badge bg-secondary">{{ $item->material->unit }}</span>
                                    <span
                                        class="unit-price fs-5 text-danger fw-bold">{{ number_format($item->unit_price) }}
                                        đ</span>
                                </div>
                            </div>
                            <div class="material-details mt-3 p-2 border rounded bg-light">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fw-bold">Số lượng: {{ $item->quantity }}</span>
                                    <span class="text-muted">x</span>
                                    <span class="unit-price fw-bold">{{ number_format($item->unit_price) }} đ</span>
                                    <span class="text-muted">=</span>
                                    <strong
                                        class="material-total text-success fs-5">{{ number_format($item->total_price) }}
                                        đ</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-file-description"></i> {{ __('Mô tả công việc') }}:
                    <span class="text-danger">*</span></label>
                <textarea name="job_description" class="ckeditor visually-hidden">{{ $instance->job_description }}</textarea>
            </div>
        </div>
    </div>
</div>
