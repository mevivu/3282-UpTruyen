<div class="col-12 col-md-9">

    <div class="card mb-3">
        <div class="card-header justify-content-between">
            <h2 class="mb-0"><i class="ti ti-key"></i> {{ __('Thông tin đăng nhập') }}</h2>
        </div>
        <div class="row card-body">
            @if (!isEmployee())
                <div class="mb-3">
                    <label class="control-label" for=""><i class="ti ti-building"></i>
                        {{ __('Nhân viên quản lý') }}
                        <span class="text-danger">*</span></label>
                    <x-select name="admin_id" id="admin_id" class="select2-bs5-ajax"
                        data-url="{{ route('admin.search.select.business') }}">
                        @if ($customer->admin_id)
                            <x-select-option :option="$customer->admin_id" :value="$customer->admin_id" :title="'Nhân viên quản lý: ' . $customer->admin->full_name" />
                        @endif
                    </x-select>
                </div>
            @endif
            <!-- customer_phone -->
            <div class="col-6">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-phone"></i> {{ __('Số điện thoại') }}:</label> <span
                        class="text-danger">*</span>
                    <x-input name="customer_phone" :value="$customer->customer_phone" :required="true"
                        placeholder="{{ __('Ví dụ: 0707070444') }}" />
                </div>
            </div>

            <!-- customer_email -->
            <div class="col-6">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-mail"></i> {{ __('Email') }}:</label>
                    <x-input type="email" name="customer_email" :value="$customer->customer_email"
                        placeholder="{{ __('Ví dụ: contact@mevivu.com') }}" />
                </div>
            </div>

            <div class="col-6">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-lock-open"></i>
                        {{ __('Mật khẩu ( để trống nếu không muốn thay đổi )') }}:</label>
                    <x-input type="password" name="password" />
                </div>
            </div>

            <div class="col-6">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-key"></i> {{ __('Xác nhận mật khẩu') }}:</label>
                    <x-input-password name="password_confirmation" data-parsley-equalto="input[name='password']"
                        data-parsley-equalto-message="{{ __('Mật khẩu không khớp.') }}" />
                </div>
            </div>

        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header justify-content-between">
            <h2 class="mb-0"><i class="ti ti-user me-1"></i>{{ __('Thông tin Khách hàng') }}</h2>
        </div>
        <div class="row card-body">
            <div class="col-md-6 mb-3">
                <label class="control-label" for=""><i class="ti ti-building"></i> {{ __('Tỉnh/Thành phố') }}
                    <span class="text-danger">*</span></label>
                <x-select name="province_id" id="province_id" class="select2-bs5-ajax"
                    data-url="{{ route('admin.search.select.province') }}" :required="true">
                    <x-select-option :option="$customer->province_id" :value="$customer->province_id" :title="$customer->province->name" />
                </x-select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="control-label" for=""><i class="ti ti-building"></i> {{ __('Phường/Xã') }} <span
                        class="text-danger">*</span></label>
                <x-select name="ward_id" id="ward_id" class="select2-bs5-ajax" data-url="" :required="true">
                    <x-select-option :option="$customer->ward_id" :value="$customer->ward_id" :title="$customer->ward->name" />
                </x-select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="control-label" for=""><i class="ti ti-car"></i> {{ __('Loại xe') }} <span
                        class="text-danger">*</span></label>
                <x-select name="vehicle_type_id" id="vehicle_type_id" class="select2-bs5-ajax"
                    data-url="{{ route('admin.search.select.vehicleType') }}" :required="true">
                    @if ($customer->vehicle_type_id)
                        <x-select-option :option="$customer->vehicle_type_id" :value="$customer->vehicle_type_id" :title="$customer->vehicle_type->name" />
                    @endif
                </x-select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="control-label"><i class="ti ti-user-circle"></i>
                    {{ __('Loại khách hàng') }}:</label>
                <x-select style="width: 100%" name="customer_category_id" id="customer_category_id"
                    class="select2-bs5-ajax" :required="true"
                    data-url="{{ route('admin.search.select.customer_category') }}">
                    @if ($customer->customer_category_id)
                        <x-select-option :option="$customer->customer_category_id" :value="$customer->customer_category_id" :title="$customer->customer_category->name" />
                    @endif
                </x-select>
            </div>

            <div class="col-6">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-user"></i> {{ __('Họ và Tên lót') }}:</label> <span
                        class="text-danger">*</span>
                    <x-input name="customer_lastname" :value="$customer->customer_lastname" :required="true"
                        placeholder="{{ __('Ví dụ: Nguyễn Văn') }}" />
                </div>
            </div>

            <!-- customer_firstname -->
            <div class="col-6">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-user-circle"></i> {{ __('Tên') }}:</label> <span
                        class="text-danger">*</span>
                    <x-input name="customer_firstname" :value="$customer->customer_firstname" :required="true"
                        placeholder="{{ __('Ví dụ: Bảo') }}" />
                </div>
            </div>

            <!-- customer_address -->
            <div class="col-6">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-home-link"></i> {{ __('Địa chỉ') }}:</label>
                    <x-input name="customer_address" :value="$customer->customer_address"
                        placeholder="{{ __('Ví dụ: 998/42/15 Quang Trung, P.8, Q. Gò Vấp') }}" />
                </div>
            </div>

            <!-- customer_birthday -->
            <div class="col-6">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-cake"></i> {{ __('Ngày sinh') }}:</label>
                    <x-input class="flatpickr" name="customer_birthday" :value="$customer->customer_birthday"
                        placeholder="{{ __('Ví dụ: 1995-05-04') }}" />
                </div>
            </div>

            <!-- customer_gender -->
            <div class="col-6">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-gender-bigender"></i> {{ __('Giới tính') }}:</label>
                    <x-select name="customer_gender">
                        @foreach ($customer_gender as $key => $value)
                            <x-select-option :option="(int) $customer->customer_gender" :value="$key" :title="$value" />
                        @endforeach
                    </x-select>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="control-label" for=""><i class="ti ti-building"></i> {{ __('Báo giá') }} <span
                        class="text-danger">*</span></label>
                <x-input-price id="quotation_price" name="quotation_price" :value="$customer->quotation_price" :required="true"
                    placeholder="{{ __('Ví dụ: 1000000') }}" />
            </div>

            @php
                $approaches = [];
                if (!empty($customer->approaches)) {
                    $approaches = json_decode($customer->approaches, true);
                }
            @endphp

            <div class="mb-3">
                <label class="control-label">
                    <i class="ti ti-note"></i> {{ __('Ghi chú tiếp cận') }}
                </label>

                {{-- Danh sách approaches cũ --}}
                @if (!empty($approaches))
                    <ul class="list-group mb-2">
                        @foreach ($approaches as $index => $approach)
                            <li class="list-group-item list-group-item-info d-flex align-items-start">
                                <span
                                    class="fs-3 badge bg-primary rounded-circle me-2 mt-1 d-flex align-items-center justify-content-center"
                                    style="width: 30px; height: 30px;">{{ $index + 1 }}</span>
                                <div class="flex-grow-1">
                                    <strong class="text-danger">{{ format_datetime($approach['time']) }}</strong>
                                    <br>
                                    <span class="text-dark">{{ $approach['note'] ?? '' }}</span>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif

                {{-- Input để thêm note mới --}}
                <textarea name="new_approach_note" class="form-control" rows="3" placeholder="Nhập ghi chú tiếp cận mới..."></textarea>
            </div>

            <div class="mb-3">
                <label class="control-label" for=""><i class="ti ti-note"></i> {{ __('Ghi chú nội bộ') }}
                    <span class="text-danger">*</span></label>
                <textarea name="note" class="ckeditor">{{ $customer->note }}</textarea>
            </div>

        </div>
    </div>
</div>
