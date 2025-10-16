<div class="col-12 col-md-9">
    <div class="card">
        <div class="card-header justify-content-center">
            <h2 class="mb-0">{{ __('Thông tin Nhân viên') }}</h2>
        </div>

        <!-- Nav tabs -->
        <ul class="nav nav-tabs nav-fill" id="employeeTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active text-dark" id="info-tab" data-bs-toggle="tab" data-bs-target="#info"
                    type="button" role="tab" aria-controls="info" aria-selected="true">
                    <i class="ti ti-user-edit"></i> {{ __('Thông tin cơ bản') }}
                </button>
            </li>
            @if ($instance->roles->contains('name', 'businessStaff') || $instance->roles->contains('name', 'businessManager'))
                <li class="nav-item" role="presentation">
                    <button class="nav-link text-dark" id="customers-tab" data-bs-toggle="tab"
                        data-bs-target="#customers" type="button" role="tab" aria-controls="customers"
                        aria-selected="false">
                        <i class="ti ti-users"></i> {{ __('Khách hàng phụ trách') }}
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link text-dark" id="statistics-tab" data-bs-toggle="tab"
                        data-bs-target="#statistics" type="button" role="tab" aria-controls="statistics"
                        aria-selected="false">
                        <i class="ti ti-chart-bar"></i> {{ __('Thống kê') }}
                    </button>
                </li>
            @endif
        </ul>

        <!-- Tab panes -->
        <div class="tab-content" id="employeeTabContent">
            <!-- Thông tin cơ bản -->
            <div class="tab-pane fade show active" id="info" role="tabpanel" aria-labelledby="info-tab">
                <div class="row card-body">
                    <!-- Email Address -->
                    <div class="col-md-6 col-sm-12">
                        <div class="mb-3">
                            <label class="control-label"><i class="ti ti-mail"></i> {{ __('Email') }}: <span
                                    class="text-danger">*</span></label>
                            <x-input-email name="email" :value="$instance->email" :required="true" />
                        </div>
                    </div>
                    <!-- Fullname -->
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="control-label"><i class="ti ti-user-edit"></i> {{ __('Họ và tên đệm') }}:
                                <span class="text-danger">*</span></label>
                            <x-input name="lastname" :value="$instance->lastname" :required="true"
                                placeholder="{{ __('Họ và tên đệm') }}" />
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="control-label"><i class="ti ti-user-edit"></i> {{ __('Tên') }}: <span
                                    class="text-danger">*</span></label>
                            <x-input name="firstname" :value="$instance->firstname" :required="true"
                                placeholder="{{ __('Tên') }}" />
                        </div>
                    </div>
                    <!-- new password -->
                    <div class="col-md-6 col-sm-12">
                        <div class="mb-3">
                            <label class="control-label"><i class="ti ti-square-key"></i> {{ __('Mật khẩu') }}: <span
                                    class="text-danger">*</span></label>
                            <x-input-password name="password" />
                        </div>
                    </div>
                    <!-- new password confirmation-->
                    <div class="col-md-6 col-sm-12">
                        <div class="mb-3">
                            <label class="control-label"><i class="ti ti-square-key"></i>
                                {{ __('Xác nhận mật khẩu') }}: <span class="text-danger">*</span></label>
                            <x-input-password name="password_confirmation" data-parsley-equalto="input[name='password']"
                                data-parsley-equalto-message="{{ __('Mật khẩu không khớp.') }}" />
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="mb-3">
                            <label class="control-label"><i class="ti ti-phone"></i> {{ __('Số điện thoại') }}: <span
                                    class="text-danger">*</span></label>
                            <x-input-phone name="phone" :value="$instance->phone" :required="true" />
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="control-label"><i class="ti ti-gender-bigender"></i>
                                {{ __('Giới tính') }}:</label>
                            <x-select name="gender">
                                @foreach ($gender as $key => $value)
                                    <x-select-option :option="$instance->gender" :value="$key" :title="$value" />
                                @endforeach
                            </x-select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="control-label"><i class="ti ti-cake"></i> {{ __('Ngày sinh') }}:</label>
                            <x-input class="flatpickr" name="birthday" :value="$instance->birthday" :required="true"
                                placeholder="{{ __('Ngày sinh') }}" />
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="control-label"><i class="ti ti-map-pin"></i> {{ __('Địa chỉ') }}:</label>
                        <x-input name="address" :value="$instance->address" :required="true"
                            placeholder="{{ __('Địa chỉ') }}" />
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for=""><i class="ti ti-building"></i> {{ __('Tỉnh/Thành phố') }} <span
                                class="text-danger">*</span></label>
                        <x-select name="province_id" id="province_id" class="select2-bs5-ajax"
                            data-url="{{ route('admin.search.select.province') }}" :required="true">
                            <x-select-option :option="$instance->province_id" :value="$instance->province_id" :title="$instance->province->name" />
                        </x-select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for=""><i class="ti ti-building"></i> {{ __('Phường/Xã') }} <span
                                class="text-danger">*</span></label>
                        <x-select name="ward_id" id="ward_id" class="select2-bs5-ajax" data-url=""
                            :required="true">
                            <x-select-option :option="$instance->ward_id" :value="$instance->ward_id" :title="$instance->ward->name" />
                        </x-select>
                    </div>
                </div>

                <!-- Role -->
                <div class="row card-body">
                    <div class="col-md-12 col-sm-12">
                        <div class="mb-3">
                            <label class="control-label"><i class="ti ti-user-check"></i>
                                {{ __('Vai trò') }}:</label>
                            <div class="row">
                                @foreach ($roles as $role)
                                    <div class="col-4">
                                        <label>
                                            <input name="roles" value="{{ $role->name }}" type="radio"
                                                {{ $instance->roles->contains($role->id) ? 'checked' : '' }} />
                                            {{ $role->title }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if ($instance->roles->contains('name', 'businessStaff') || $instance->roles->contains('name', 'businessManager'))
                <!-- Khách hàng phụ trách -->
                <div class="tab-pane fade" id="customers" role="tabpanel" aria-labelledby="customers-tab">
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="control-label"><i class="ti ti-user-circle"></i>
                                {{ __('Danh sách khách hàng đang phụ trách') }}:</label>
                            @if ($instance->customers->count() > 0)
                                @foreach ($instance->customers as $customer)
                                    <div class="card mb-2">
                                        <div class="card-body p-3">
                                            <div class="d-flex align-items-center mb-2">
                                                @if (isset($customer->customer_avatar))
                                                    <img src="{{ asset($customer->customer_avatar) }}" alt="Avatar"
                                                        class="rounded-circle me-3" width="50" height="50">
                                                @else
                                                    <div class="bg-light rounded-circle me-3 d-flex align-items-center justify-content-center"
                                                        style="width: 50px; height: 50px;">
                                                        <i class="ti ti-user"></i>
                                                    </div>
                                                @endif
                                                <div class="fw-bold text-primary fs-4">
                                                    <a href="{{ route('admin.customer.edit', $customer->id) }}">
                                                        {{ $customer->customer_lastname . ' ' . $customer->customer_firstname }}
                                                    </a>
                                                </div>
                                            </div>
                                            @if (isset($customer->customer_phone))
                                                <div class="text-info">
                                                    <i class="ti ti-phone me-1"></i><span
                                                        id="phone-{{ $customer->id ?? '' }}"
                                                        class="fw-medium text-success">{{ $customer->customer_phone }}</span>
                                                    <button type="button" class="btn btn-sm btn-outline-success ms-1"
                                                        onclick="copyToClipboard('phone-{{ $customer->id ?? '' }}')"
                                                        title="Copy số điện thoại">
                                                        <i class="ti ti-copy"></i>
                                                    </button>
                                                </div>
                                            @endif
                                            @if (isset($customer->customer_email))
                                                <div class="text-info">
                                                    <i class="ti ti-mail me-1"></i><span
                                                        id="email-{{ $customer->id ?? '' }}"
                                                        class="fw-medium text-warning">{{ $customer->customer_email }}</span>
                                                    <button type="button" class="btn btn-sm btn-outline-warning ms-1"
                                                        onclick="copyToClipboard('email-{{ $customer->id ?? '' }}')"
                                                        title="Copy email">
                                                        <i class="ti ti-copy"></i>
                                                    </button>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="alert alert-info">
                                    <i class="ti ti-info-circle"></i>
                                    {{ __('Chưa có khách hàng nào được phân công.') }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Thống kê -->
                <div class="tab-pane fade" id="statistics" role="tabpanel" aria-labelledby="statistics-tab">
                    <div class="card-body">
                        <div class="row">
                            <!-- Số khách hàng đang quản lý -->
                            <div class="col-md-6 col-lg-3 mb-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body text-center">
                                        <i class="ti ti-users fs-1 mb-2"></i>
                                        <h3 class="mb-0">{{ $instance->customers->count() }}</h3>
                                        <p class="mb-0">{{ __('Khách hàng quản lý') }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Số đơn hàng đã tạo -->
                            <div class="col-md-6 col-lg-3 mb-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body text-center">
                                        <i class="ti ti-file-text fs-1 mb-2"></i>
                                        <h3 class="mb-0">{{ $instance->orders->count() }}</h3>
                                        <p class="mb-0">{{ __('Đơn hàng đã tạo') }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Số đơn hàng đã duyệt -->
                            <div class="col-md-6 col-lg-3 mb-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body text-center">
                                        <i class="ti ti-check fs-1 mb-2"></i>
                                        <h3 class="mb-0">
                                            {{ $instance->orders->whereIn('status', ['processing', 'completed'])->count() }}
                                        </h3>
                                        <p class="mb-0">{{ __('Đơn hàng đã duyệt') }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Tỷ lệ duyệt -->
                            <div class="col-md-6 col-lg-3 mb-3">
                                <div class="card bg-warning text-white">
                                    <div class="card-body text-center">
                                        <i class="ti ti-percentage fs-1 mb-2"></i>
                                        <h3 class="mb-0">
                                            @if ($instance->orders->count() > 0)
                                                {{ number_format(($instance->orders->whereIn('status', ['processing', 'completed'])->count() / $instance->orders->count()) * 100, 1) }}%
                                            @else
                                                0%
                                            @endif
                                        </h3>
                                        <p class="mb-0">{{ __('Tỷ lệ duyệt') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Chi tiết thống kê -->
                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0"><i class="ti ti-chart-pie"></i>
                                            {{ __('Chi tiết thống kê đơn hàng') }}</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>{{ __('Trạng thái') }}</th>
                                                        <th class="text-center">{{ __('Số lượng') }}</th>
                                                        <th class="text-center">{{ __('Tỷ lệ') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td><span
                                                                class="badge bg-warning">{{ __('Chờ duyệt') }}</span>
                                                        </td>
                                                        <td class="text-center">
                                                            {{ $instance->orders->where('status', 'pending')->count() }}
                                                        </td>
                                                        <td class="text-center">
                                                            @if ($instance->orders->count() > 0)
                                                                {{ number_format(($instance->orders->where('status', 'pending')->count() / $instance->orders->count()) * 100, 1) }}%
                                                            @else
                                                                0%
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><span class="badge bg-info">{{ __('Đang xử lý') }}</span>
                                                        </td>
                                                        <td class="text-center">
                                                            {{ $instance->orders->where('status', 'processing')->count() }}
                                                        </td>
                                                        <td class="text-center">
                                                            @if ($instance->orders->count() > 0)
                                                                {{ number_format(($instance->orders->where('status', 'processing')->count() / $instance->orders->count()) * 100, 1) }}%
                                                            @else
                                                                0%
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><span
                                                                class="badge bg-success">{{ __('Hoàn thành') }}</span>
                                                        </td>
                                                        <td class="text-center">
                                                            {{ $instance->orders->where('status', 'completed')->count() }}
                                                        </td>
                                                        <td class="text-center">
                                                            @if ($instance->orders->count() > 0)
                                                                {{ number_format(($instance->orders->where('status', 'completed')->count() / $instance->orders->count()) * 100, 1) }}%
                                                            @else
                                                                0%
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><span class="badge bg-danger">{{ __('Từ chối') }}</span>
                                                        </td>
                                                        <td class="text-center">
                                                            {{ $instance->orders->where('status', 'rejected')->count() }}
                                                        </td>
                                                        <td class="text-center">
                                                            @if ($instance->orders->count() > 0)
                                                                {{ number_format(($instance->orders->where('status', 'rejected')->count() / $instance->orders->count()) * 100, 1) }}%
                                                            @else
                                                                0%
                                                            @endif
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

    </div>
</div>
