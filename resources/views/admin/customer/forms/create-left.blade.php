<div class="col-12 col-md-9">

    <div class="card mb-3">
        <div class="card-header justify-content-center">
            <h2 class="mb-0"><i class="ti ti-key"></i> {{ __('Thông tin đăng nhập') }}</h2>
        </div>
        <div class="row card-body">
            <div class="mb-3">
                <label class="control-label" for=""><i class="ti ti-building"></i> {{ __('Nhân viên quản lý') }}
                    <span class="text-danger">*</span></label>
                <x-select name="admin_id" id="admin_id" class="select2-bs5-ajax"
                    data-url="{{ route('admin.search.select.business') }}">
                </x-select>
            </div>
            <!-- customer_phone -->
            <div class="col-6">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-phone"></i> {{ __('Số điện thoại') }}:</label> <span
                        class="text-danger">*</span>
                    <x-input name="customer_phone" :value="old('customer_phone')" :required="true"
                        placeholder="{{ __('Ví dụ: 0707070444') }}" />
                </div>
            </div>

            <!-- customer_email -->
            <div class="col-6">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-mail"></i> {{ __('Email') }}:</label>
                    <x-input type="email" name="customer_email" :value="old('customer_email')"
                        placeholder="{{ __('Ví dụ: contact@mevivu.com') }}" />
                </div>
            </div>

            <!-- password -->
            <div class="col-6">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-lock-open"></i> {{ __('Mật khẩu') }}:</label> <span
                        class="text-danger">*</span>
                    <x-input type="password" name="password" :value="old('password')" :required="true" />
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
        <div class="card-header justify-content-center">
            <h2 class="mb-0">{{ __('Thông tin Khách hàng') }}</h2>
        </div>
        <div class="row card-body">
            <div class="col-md-6 mb-3">
                <label class="control-label" for=""><i class="ti ti-building"></i> {{ __('Tỉnh/Thành phố') }}
                    <span class="text-danger">*</span></label>
                <x-select name="province_id" id="province_id" class="select2-bs5-ajax"
                    data-url="{{ route('admin.search.select.province') }}" :required="true">
                </x-select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="control-label" for=""><i class="ti ti-building"></i> {{ __('Phường/Xã') }} <span
                        class="text-danger">*</span></label>
                <x-select name="ward_id" id="ward_id" class="select2-bs5-ajax" data-url="" :required="true">
                </x-select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="control-label" for=""><i class="ti ti-car"></i> {{ __('Loại xe') }} <span
                        class="text-danger">*</span></label>
                <x-select name="vehicle_type_id" id="vehicle_type_id" class="select2-bs5-ajax"
                    data-url="{{ route('admin.search.select.vehicleType') }}" :required="true">
                </x-select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="control-label"><i class="ti ti-user-circle"></i>
                    {{ __('Loại khách hàng') }}:</label>
                <x-select style="width: 100%" name="customer_category_id" id="customer_category_id"
                    class="select2-bs5-ajax" :required="true"
                    data-url="{{ route('admin.search.select.customer_category') }}">
                </x-select>
            </div>
            <div class="col-6">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-user"></i> {{ __('Họ và Tên lót') }}:</label> <span
                        class="text-danger">*</span>
                    <x-input name="customer_lastname" :value="old('customer_lastname')" :required="true"
                        placeholder="{{ __('Ví dụ: Nguyễn Văn') }}" />
                </div>
            </div>
            <!-- customer_firstname -->
            <div class="col-6">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-user-circle"></i> {{ __('Tên') }}:</label> <span
                        class="text-danger">*</span>
                    <x-input name="customer_firstname" :value="old('customer_firstname')" :required="true"
                        placeholder="{{ __('Ví dụ: Bảo') }}" />
                </div>
            </div>

            <!-- customer_address -->
            <div class="col-6">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-home-link"></i> {{ __('Địa chỉ') }}:</label>
                    <x-input name="customer_address" :value="old('customer_address')"
                        placeholder="{{ __('Ví dụ: 998/42/15 Quang Trung, P.8, Q. Gò Vấp') }}" />
                </div>
            </div>

            <!-- customer_birthday -->
            <div class="col-6">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-cake"></i> {{ __('Ngày sinh') }}:</label>
                    <x-input class="flatpickr" name="customer_birthday"
                        placeholder="{{ __('Ví dụ: 1995-05-04') }}" />
                </div>
            </div>

            <!-- customer_gender -->
            <div class="col-6">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-gender-bigender"></i> {{ __('Giới tính') }}:</label>
                    <x-select name="customer_gender">
                        @foreach ($customer_gender as $key => $value)
                            <x-select-option :value="$key" :title="$value" />
                        @endforeach
                    </x-select>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="control-label" for=""><i class="ti ti-building"></i> {{ __('Báo giá') }} <span
                        class="text-danger">*</span></label>
                <x-input-price id="quotation_price" name="quotation_price" :value="old('quotation_price')" :required="true"
                    placeholder="{{ __('Ví dụ: 1000000') }}" />
            </div>
            <div class="mb-3">
                <label class="control-label" for=""><i class="ti ti-note"></i> {{ __('Ghi chú nội bộ') }}
                    <span class="text-danger">*</span></label>
                <textarea name="note" class="ckeditor">{{ old('note') }}</textarea>
            </div>
        </div>
    </div>
</div>
