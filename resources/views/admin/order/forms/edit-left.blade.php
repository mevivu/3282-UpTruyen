<div class="col-12 col-md-9">
    <div class="card mb-3">
        <div class="card-header">
            <ul class="nav nav-tabs card-header-tabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active text-dark" id="order-info-tab" data-bs-toggle="tab"
                        data-bs-target="#order-info" type="button" role="tab" aria-controls="order-info"
                        aria-selected="true">
                        <i class="ti ti-file-text me-1"></i>{{ __('Thông tin Đơn hàng') }}
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link text-dark" id="order-tasks-tab" data-bs-toggle="tab"
                        data-bs-target="#order-tasks" type="button" role="tab" aria-controls="order-tasks"
                        aria-selected="false">
                        <i class="ti ti-list-check me-1"></i>{{ __('Công việc được giao') }}
                    </button>
                </li>
            </ul>
        </div>
        <div class="tab-content">
            <div class="tab-pane fade show active" id="order-info" role="tabpanel" aria-labelledby="order-info-tab">
                <div class="row card-body">
                    <div class="card-header justify-content-center">
                        <h2 class="mb-0"><i class="ti ti-users"></i> {{ __('Thông tin Nhân viên') }}</h2>
                    </div>
                    <div class="row card-body">
                        <div class="mb-3">
                            <label class="control-label d-inline"><i class="ti ti-user-circle"></i>
                                {{ __('Người tạo đơn') }}:
                            </label>
                            @if ($instance->admin)
                                <a href="{{ route('admin.admin.edit', $instance->admin->id) }}"
                                    class="text-decoration-none">
                                    <i class="ti ti-link"></i> {{ $instance->admin->full_name ?? 'N/A' }}
                                </a>
                            @else
                                <span class="text-muted">{{ __('Chưa có thông tin nhân viên') }}</span>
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
                            <label class="control-label d-inline"><i class="ti ti-phone"></i>
                                {{ __('Số điện thoại') }}:
                            </label>
                            <span>{{ $instance->customer->customer_phone ?? 'N/A' }}</span>
                        </div>
                        <div class="mb-3">
                            <label class="control-label d-inline"><i class="ti ti-mail"></i> {{ __('Email') }}:
                            </label>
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
                            <label class="control-label d-inline"><i class="ti ti-car"></i> {{ __('Tên xe') }}:
                            </label>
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
                            <label class="control-label d-inline"><i class="ti ti-tag"></i> {{ __('Hãng xe') }}:
                            </label>
                            <span>{{ $instance->vehicle->brand->name ?? 'N/A' }}</span>
                        </div>
                        <div class="mb-3">
                            <label class="control-label d-inline"><i class="ti ti-palette"></i> {{ __('Màu sắc') }}:
                            </label>
                            <span>{{ $instance->vehicle->color ?? 'N/A' }}</span>
                        </div>
                        <div class="mb-3">
                            <label class="control-label d-inline"><i class="ti ti-calendar"></i>
                                {{ __('Năm sản xuất') }}:
                            </label>
                            <span>{{ $instance->vehicle->manufacture_year ?? 'N/A' }}</span>
                        </div>
                        <div class="mb-3">
                            <label class="control-label d-inline"><i class="ti ti-currency-dong"></i>
                                {{ __('Giá xe') }}:
                            </label>
                            <span>
                                @if ($instance->vehicle->price)
                                    {{ format_price($instance->vehicle->price) }}
                                @else
                                    N/A
                                @endif
                            </span>
                        </div>
                        <div class="mb-3" id="vehicle_boxes_wrapper">
                            <label class="control-label"><i class="ti ti-box"></i> {{ __('Thùng xe') }}:</label>
                            <div id="vehicle_boxes_container" class="row g-2">
                                @foreach ($instance->vehicle_boxes as $item)
                                    <div class="col-md-6">
                                        <div class="form-check border rounded p-2 h-100">
                                            <label class="form-check-label" for="vehicle_box_{{ $item->id }}">
                                                <strong class="text-primary">{{ $item->name }}</strong>
                                                @if ($item->price)
                                                    <span class="text-success">-
                                                        {{ format_price($item->price) }}</span>
                                                @endif
                                                @if ($item->description)
                                                    <span class="text-muted">- {{ $item->description }}</span>
                                                @endif
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="mb-3" style="{{ $instance->design_requirements ? '' : 'display: none' }}">
                        <label class="control-label"><i class="ti ti-file-description"></i>
                            {{ __('Yêu cầu thiết kế') }}:</label>
                        <textarea name="design_requirements" class="ckeditor visually-hidden">{{ $instance->design_requirements }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="control-label"><i class="ti ti-currency-dollar"></i>
                            {{ __('Hoa hồng') }}:</label>
                        <x-input-price id="commission" name="commission" :value="$instance->commission" />
                    </div>
                    <div class="mb-3">
                        <label class="control-label"><i class="ti ti-clock"></i>
                            {{ __('Thời gian giao xe') }}:</label>
                        <input type="datetime-local" name="delivery_time" class="form-control"
                            value="{{ $instance->delivery_time ? $instance->delivery_time->format('Y-m-d\TH:i') : '' }}">
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="order-tasks" role="tabpanel" aria-labelledby="order-tasks-tab">
                <div class="card-body">
                    <ul class="nav nav-pills mb-3" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active text-dark" id="business-tasks-tab" data-bs-toggle="pill"
                                data-bs-target="#business-tasks" type="button" role="tab"
                                aria-controls="business-tasks" aria-selected="true">
                                <i class="ti ti-briefcase me-1"></i>{{ __('Kinh doanh') }}
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link text-dark" id="production-tasks-tab" data-bs-toggle="pill"
                                data-bs-target="#production-tasks" type="button" role="tab"
                                aria-controls="production-tasks" aria-selected="false">
                                <i class="ti ti-tool me-1"></i>{{ __('Sản xuất') }}
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link text-dark" id="hr-tasks-tab" data-bs-toggle="pill"
                                data-bs-target="#hr-tasks" type="button" role="tab" aria-controls="hr-tasks"
                                aria-selected="false">
                                <i class="ti ti-building-hr me-1"></i>{{ __('Nhân sự') }}
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link text-dark" id="procurement-tasks-tab" data-bs-toggle="pill"
                                data-bs-target="#procurement-tasks" type="button" role="tab"
                                aria-controls="procurement-tasks" aria-selected="false">
                                <i class="ti ti-shopping-cart me-1"></i>{{ __('Thu mua') }}
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link text-dark" id="accounting-tasks-tab" data-bs-toggle="pill"
                                data-bs-target="#accounting-tasks" type="button" role="tab"
                                aria-controls="accounting-tasks" aria-selected="false">
                                <i class="ti ti-calculator me-1"></i>{{ __('Kế toán') }}
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link text-dark" id="rd-tasks-tab" data-bs-toggle="pill"
                                data-bs-target="#rd-tasks" type="button" role="tab" aria-controls="rd-tasks"
                                aria-selected="false">
                                <i class="ti ti-flask me-1"></i>{{ __('R&D') }}
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="business-tasks" role="tabpanel"
                            aria-labelledby="business-tasks-tab">
                            @if ($instance->business_tasks->count() > 0)
                                <div class="list-group list-group-flush">
                                    @foreach ($instance->business_tasks as $task)
                                        <div class="list-group-item border rounded mb-3 shadow-sm">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <h5 class="mb-0 fw-bold">
                                                    <i class="ti ti-heading me-2 text-primary"></i>{{ $task->title }}
                                                </h5>
                                                <span
                                                    class="badge {{ \App\Enums\TaskStatus::getBadge($task->status) }}">
                                                    {{ \App\Enums\TaskStatus::getDescription($task->status) }}
                                                </span>
                                            </div>

                                            <div class="row g-2 mb-2">
                                                <div class="col-md-6">
                                                    <small class="text-muted">
                                                        <i class="ti ti-calendar me-1"></i>Ngày tạo:
                                                        <span
                                                            class="fw-semibold">{{ $task->created_at->format('d/m/Y H:i') }}</span>
                                                    </small>
                                                </div>
                                                <div class="col-md-6">
                                                    <small class="text-muted">
                                                        <i class="ti ti-calendar me-1"></i>Cập nhật:
                                                        <span
                                                            class="fw-semibold">{{ $task->updated_at->format('d/m/Y H:i') }}</span>
                                                    </small>
                                                </div>
                                            </div>

                                            <div class="mb-2">
                                                <small class="text-muted">
                                                    <i class="ti ti-user me-1"></i>Người thực hiện:
                                                </small>
                                                @if ($task->admin)
                                                    <a href="{{ route('admin.employee.edit', $task->admin->id) }}"
                                                        class="text-decoration-none fw-semibold">
                                                        <i class="ti ti-link"></i> {{ $task->admin->full_name }}
                                                    </a>
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </div>

                                            <div class="border-top pt-2 mb-2">
                                                <p class="mb-1 small">
                                                    <i class="ti ti-file-text me-1 text-info"></i>
                                                    <strong>Nội dung:</strong>
                                                </p>
                                                <div class="ps-3">{!! $task->content !!}</div>
                                            </div>

                                            @if ($task->employee_note)
                                                <div class="border-top pt-2">
                                                    <p class="mb-1 small">
                                                        <i class="ti ti-note me-1 text-warning"></i>
                                                        <strong>Ghi chú nhân viên:</strong>
                                                    </p>
                                                    <div class="ps-3 text-muted">{!! $task->employee_note !!}</div>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted">{{ __('Chưa có công việc nào được giao cho bộ phận này') }}</p>
                            @endif
                        </div>

                        <div class="tab-pane fade" id="production-tasks" role="tabpanel"
                            aria-labelledby="production-tasks-tab">
                            @if ($instance->production_tasks->count() > 0)
                                <div class="list-group list-group-flush">
                                    @foreach ($instance->production_tasks as $task)
                                        <div class="list-group-item border rounded mb-3 shadow-sm">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <h5 class="mb-0 fw-bold">
                                                    <i class="ti ti-heading me-2 text-primary"></i>{{ $task->title }}
                                                </h5>
                                                <span
                                                    class="badge {{ \App\Enums\TaskStatus::getBadge($task->status) }}">
                                                    {{ \App\Enums\TaskStatus::getDescription($task->status) }}
                                                </span>
                                            </div>

                                            <div class="row g-2 mb-2">
                                                <div class="col-md-6">
                                                    <small class="text-muted">
                                                        <i class="ti ti-calendar me-1"></i>Ngày tạo:
                                                        <span
                                                            class="fw-semibold">{{ $task->created_at->format('d/m/Y H:i') }}</span>
                                                    </small>
                                                </div>
                                                <div class="col-md-6">
                                                    <small class="text-muted">
                                                        <i class="ti ti-calendar me-1"></i>Cập nhật:
                                                        <span
                                                            class="fw-semibold">{{ $task->updated_at->format('d/m/Y H:i') }}</span>
                                                    </small>
                                                </div>
                                            </div>

                                            <div class="mb-2">
                                                <small class="text-muted">
                                                    <i class="ti ti-user me-1"></i>Người thực hiện:
                                                </small>
                                                @if ($task->admin)
                                                    <a href="{{ route('admin.employee.edit', $task->admin->id) }}"
                                                        class="text-decoration-none fw-semibold">
                                                        <i class="ti ti-link"></i> {{ $task->admin->full_name }}
                                                    </a>
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </div>

                                            <div class="border-top pt-2 mb-2">
                                                <p class="mb-1 small">
                                                    <i class="ti ti-file-text me-1 text-info"></i>
                                                    <strong>Nội dung:</strong>
                                                </p>
                                                <div class="ps-3">{!! $task->content !!}</div>
                                            </div>

                                            @if ($task->employee_note)
                                                <div class="border-top pt-2">
                                                    <p class="mb-1 small">
                                                        <i class="ti ti-note me-1 text-warning"></i>
                                                        <strong>Ghi chú nhân viên:</strong>
                                                    </p>
                                                    <div class="ps-3 text-muted">{!! $task->employee_note !!}</div>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted">{{ __('Chưa có công việc nào được giao cho bộ phận này') }}</p>
                            @endif
                        </div>

                        <div class="tab-pane fade" id="hr-tasks" role="tabpanel" aria-labelledby="hr-tasks-tab">
                            @if ($instance->hr_tasks->count() > 0)
                                <div class="list-group list-group-flush">
                                    @foreach ($instance->hr_tasks as $task)
                                        <div class="list-group-item border rounded mb-3 shadow-sm">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <h5 class="mb-0 fw-bold">
                                                    <i class="ti ti-heading me-2 text-primary"></i>{{ $task->title }}
                                                </h5>
                                                <span
                                                    class="badge {{ \App\Enums\TaskStatus::getBadge($task->status) }}">
                                                    {{ \App\Enums\TaskStatus::getDescription($task->status) }}
                                                </span>
                                            </div>

                                            <div class="row g-2 mb-2">
                                                <div class="col-md-6">
                                                    <small class="text-muted">
                                                        <i class="ti ti-calendar me-1"></i>Ngày tạo:
                                                        <span
                                                            class="fw-semibold">{{ $task->created_at->format('d/m/Y H:i') }}</span>
                                                    </small>
                                                </div>
                                                <div class="col-md-6">
                                                    <small class="text-muted">
                                                        <i class="ti ti-calendar me-1"></i>Cập nhật:
                                                        <span
                                                            class="fw-semibold">{{ $task->updated_at->format('d/m/Y H:i') }}</span>
                                                    </small>
                                                </div>
                                            </div>

                                            <div class="mb-2">
                                                <small class="text-muted">
                                                    <i class="ti ti-user me-1"></i>Người thực hiện:
                                                </small>
                                                @if ($task->admin)
                                                    <a href="{{ route('admin.employee.edit', $task->admin->id) }}"
                                                        class="text-decoration-none fw-semibold">
                                                        <i class="ti ti-link"></i> {{ $task->admin->full_name }}
                                                    </a>
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </div>

                                            <div class="border-top pt-2 mb-2">
                                                <p class="mb-1 small">
                                                    <i class="ti ti-file-text me-1 text-info"></i>
                                                    <strong>Nội dung:</strong>
                                                </p>
                                                <div class="ps-3">{!! $task->content !!}</div>
                                            </div>

                                            @if ($task->employee_note)
                                                <div class="border-top pt-2">
                                                    <p class="mb-1 small">
                                                        <i class="ti ti-note me-1 text-warning"></i>
                                                        <strong>Ghi chú nhân viên:</strong>
                                                    </p>
                                                    <div class="ps-3 text-muted">{!! $task->employee_note !!}</div>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted">{{ __('Chưa có công việc nào được giao cho bộ phận này') }}</p>
                            @endif
                        </div>

                        <div class="tab-pane fade" id="procurement-tasks" role="tabpanel"
                            aria-labelledby="procurement-tasks-tab">
                            @if ($instance->procurement_tasks->count() > 0)
                                <div class="list-group list-group-flush">
                                    @foreach ($instance->procurement_tasks as $task)
                                        <div class="list-group-item border rounded mb-3 shadow-sm">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <h5 class="mb-0 fw-bold">
                                                    <i class="ti ti-heading me-2 text-primary"></i>{{ $task->title }}
                                                </h5>
                                                <span
                                                    class="badge {{ \App\Enums\TaskStatus::getBadge($task->status) }}">
                                                    {{ \App\Enums\TaskStatus::getDescription($task->status) }}
                                                </span>
                                            </div>

                                            <div class="row g-2 mb-2">
                                                <div class="col-md-6">
                                                    <small class="text-muted">
                                                        <i class="ti ti-calendar me-1"></i>Ngày tạo:
                                                        <span
                                                            class="fw-semibold">{{ $task->created_at->format('d/m/Y H:i') }}</span>
                                                    </small>
                                                </div>
                                                <div class="col-md-6">
                                                    <small class="text-muted">
                                                        <i class="ti ti-calendar me-1"></i>Cập nhật:
                                                        <span
                                                            class="fw-semibold">{{ $task->updated_at->format('d/m/Y H:i') }}</span>
                                                    </small>
                                                </div>
                                            </div>

                                            <div class="mb-2">
                                                <small class="text-muted">
                                                    <i class="ti ti-user me-1"></i>Người thực hiện:
                                                </small>
                                                @if ($task->admin)
                                                    <a href="{{ route('admin.employee.edit', $task->admin->id) }}"
                                                        class="text-decoration-none fw-semibold">
                                                        <i class="ti ti-link"></i> {{ $task->admin->full_name }}
                                                    </a>
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </div>

                                            <div class="border-top pt-2 mb-2">
                                                <p class="mb-1 small">
                                                    <i class="ti ti-file-text me-1 text-info"></i>
                                                    <strong>Nội dung:</strong>
                                                </p>
                                                <div class="ps-3">{!! $task->content !!}</div>
                                            </div>

                                            @if ($task->employee_note)
                                                <div class="border-top pt-2">
                                                    <p class="mb-1 small">
                                                        <i class="ti ti-note me-1 text-warning"></i>
                                                        <strong>Ghi chú nhân viên:</strong>
                                                    </p>
                                                    <div class="ps-3 text-muted">{!! $task->employee_note !!}</div>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted">{{ __('Chưa có công việc nào được giao cho bộ phận này') }}</p>
                            @endif
                        </div>

                        <div class="tab-pane fade" id="accounting-tasks" role="tabpanel"
                            aria-labelledby="accounting-tasks-tab">
                            @if ($instance->accounting_tasks->count() > 0)
                                <div class="list-group list-group-flush">
                                    @foreach ($instance->accounting_tasks as $task)
                                        <div class="list-group-item border rounded mb-3 shadow-sm">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <h5 class="mb-0 fw-bold">
                                                    <i class="ti ti-heading me-2 text-primary"></i>{{ $task->title }}
                                                </h5>
                                                <span
                                                    class="badge {{ \App\Enums\TaskStatus::getBadge($task->status) }}">
                                                    {{ \App\Enums\TaskStatus::getDescription($task->status) }}
                                                </span>
                                            </div>

                                            <div class="row g-2 mb-2">
                                                <div class="col-md-6">
                                                    <small class="text-muted">
                                                        <i class="ti ti-calendar me-1"></i>Ngày tạo:
                                                        <span
                                                            class="fw-semibold">{{ $task->created_at->format('d/m/Y H:i') }}</span>
                                                    </small>
                                                </div>
                                                <div class="col-md-6">
                                                    <small class="text-muted">
                                                        <i class="ti ti-calendar me-1"></i>Cập nhật:
                                                        <span
                                                            class="fw-semibold">{{ $task->updated_at->format('d/m/Y H:i') }}</span>
                                                    </small>
                                                </div>
                                            </div>

                                            <div class="mb-2">
                                                <small class="text-muted">
                                                    <i class="ti ti-user me-1"></i>Người thực hiện:
                                                </small>
                                                @if ($task->admin)
                                                    <a href="{{ route('admin.employee.edit', $task->admin->id) }}"
                                                        class="text-decoration-none fw-semibold">
                                                        <i class="ti ti-link"></i> {{ $task->admin->full_name }}
                                                    </a>
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </div>

                                            <div class="border-top pt-2 mb-2">
                                                <p class="mb-1 small">
                                                    <i class="ti ti-file-text me-1 text-info"></i>
                                                    <strong>Nội dung:</strong>
                                                </p>
                                                <div class="ps-3">{!! $task->content !!}</div>
                                            </div>

                                            @if ($task->employee_note)
                                                <div class="border-top pt-2">
                                                    <p class="mb-1 small">
                                                        <i class="ti ti-note me-1 text-warning"></i>
                                                        <strong>Ghi chú nhân viên:</strong>
                                                    </p>
                                                    <div class="ps-3 text-muted">{!! $task->employee_note !!}</div>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted">{{ __('Chưa có công việc nào được giao cho bộ phận này') }}</p>
                            @endif
                        </div>

                        <div class="tab-pane fade" id="rd-tasks" role="tabpanel" aria-labelledby="rd-tasks-tab">
                            @if ($instance->rd_tasks->count() > 0)
                                <div class="list-group list-group-flush">
                                    @foreach ($instance->rd_tasks as $task)
                                        <div class="list-group-item border rounded mb-3 shadow-sm">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <h5 class="mb-0 fw-bold">
                                                    <i class="ti ti-heading me-2 text-primary"></i>{{ $task->title }}
                                                </h5>
                                                <span
                                                    class="badge {{ \App\Enums\TaskStatus::getBadge($task->status) }}">
                                                    {{ \App\Enums\TaskStatus::getDescription($task->status) }}
                                                </span>
                                            </div>

                                            <div class="row g-2 mb-2">
                                                <div class="col-md-6">
                                                    <small class="text-muted">
                                                        <i class="ti ti-calendar me-1"></i>Ngày tạo:
                                                        <span
                                                            class="fw-semibold">{{ $task->created_at->format('d/m/Y H:i') }}</span>
                                                    </small>
                                                </div>
                                                <div class="col-md-6">
                                                    <small class="text-muted">
                                                        <i class="ti ti-calendar me-1"></i>Cập nhật:
                                                        <span
                                                            class="fw-semibold">{{ $task->updated_at->format('d/m/Y H:i') }}</span>
                                                    </small>
                                                </div>
                                            </div>

                                            <div class="mb-2">
                                                <small class="text-muted">
                                                    <i class="ti ti-user me-1"></i>Người thực hiện:
                                                </small>
                                                @if ($task->admin)
                                                    <a href="{{ route('admin.employee.edit', $task->admin->id) }}"
                                                        class="text-decoration-none fw-semibold">
                                                        <i class="ti ti-link"></i> {{ $task->admin->full_name }}
                                                    </a>
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </div>

                                            <div class="border-top pt-2 mb-2">
                                                <p class="mb-1 small">
                                                    <i class="ti ti-file-text me-1 text-info"></i>
                                                    <strong>Nội dung:</strong>
                                                </p>
                                                <div class="ps-3">{!! $task->content !!}</div>
                                            </div>

                                            @if ($task->employee_note)
                                                <div class="border-top pt-2">
                                                    <p class="mb-1 small">
                                                        <i class="ti ti-note me-1 text-warning"></i>
                                                        <strong>Ghi chú nhân viên:</strong>
                                                    </p>
                                                    <div class="ps-3 text-muted">{!! $task->employee_note !!}</div>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted">{{ __('Chưa có công việc nào được giao cho bộ phận này') }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
