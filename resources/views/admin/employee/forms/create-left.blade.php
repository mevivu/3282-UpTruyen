<div class="col-12 col-md-9">
    <div class="card">
        <div class="card-header justify-content-center">
            <h2 class="mb-0">{{ __('Thông tin Nhân viên') }}</h2>
        </div>
        <div class="row card-body">
            <!-- Email Address -->
            <div class="col-md-6 col-sm-12">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-mail"></i> {{ __('Email') }}: <span
                            class="text-danger">*</span></label>
                    <x-input-email name="email" :value="old('email')" :required="true" />
                </div>
            </div>
            <!-- Fullname -->
            <div class="col-md-3">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-user-edit"></i> {{ __('Họ và tên đệm') }}: <span
                            class="text-danger">*</span></label>
                    <x-input name="lastname" :value="old('lastname')" :required="true"
                        placeholder="{{ __('Họ và tên đệm') }}" />
                </div>
            </div>
            <div class="col-md-3">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-user-edit"></i> {{ __('Tên') }}: <span
                            class="text-danger">*</span></label>
                    <x-input name="firstname" :value="old('firstname')" :required="true" placeholder="{{ __('Tên') }}" />
                </div>
            </div>
            <!-- new password -->
            <div class="col-md-6 col-sm-12">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-square-key"></i> {{ __('Mật khẩu') }}: <span
                            class="text-danger">*</span></label>
                    <x-input-password name="password" :required="true" />
                </div>
            </div>
            <!-- new password confirmation-->
            <div class="col-md-6 col-sm-12">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-square-key"></i> {{ __('Xác nhận mật khẩu') }}: <span
                            class="text-danger">*</span></label>
                    <x-input-password name="password_confirmation" :required="true"
                        data-parsley-equalto="input[name='password']"
                        data-parsley-equalto-message="{{ __('Mật khẩu không khớp.') }}" />
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-phone"></i> {{ __('Số điện thoại') }}: <span
                            class="text-danger">*</span></label>
                    <x-input-phone name="phone" :value="old('phone')" :required="true" />
                </div>
            </div>
            <div class="col-md-3">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-gender-bigender"></i> {{ __('Giới tính') }}:</label>
                    <x-select name="gender">
                        @foreach ($gender as $key => $value)
                            <x-select-option :value="$key" :title="$value" />
                        @endforeach
                    </x-select>
                </div>
            </div>
            <div class="col-md-3">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-cake"></i> {{ __('Ngày sinh') }}:</label>
                    <x-input class="flatpickr" name="birthday" :required="true"
                        placeholder="{{ __('Ngày sinh') }}" />
                </div>
            </div>
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-map-pin"></i> {{ __('Địa chỉ') }}:</label>
                <x-input name="address" :value="old('address')" :required="true" placeholder="{{ __('Địa chỉ') }}" />
            </div>
            <div class="col-md-6 mb-3">
                <label for=""><i class="ti ti-building"></i> {{ __('Tỉnh/Thành phố') }} <span
                        class="text-danger">*</span></label>
                <x-select name="province_id" id="province_id" class="select2-bs5-ajax"
                    data-url="{{ route('admin.search.select.province') }}" :required="true">
                </x-select>
            </div>
            <div class="col-md-6 mb-3">
                <label for=""><i class="ti ti-building"></i> {{ __('Phường/Xã') }} <span
                        class="text-danger">*</span></label>
                <x-select name="ward_id" id="ward_id" class="select2-bs5-ajax" data-url="" :required="true">
                </x-select>
            </div>
        </div>

        <!-- Role -->
        <div class="row card-body">
            <div class="col-md-12 col-sm-12">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-user-check"></i> {{ __('Vai trò') }}:</label>
                    <div class="row">
                        @foreach ($roles as $role)
                            <div class="col-4">
                                <label>
                                    <input name="roles" value="{{ $role->name }}" type="radio" />
                                    {{ $role->title }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
