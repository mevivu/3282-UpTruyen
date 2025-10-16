<div class="col-12 col-md-9">
    <div class="card mb-3">
        <div class="card-header">
            <h2 class="mb-0">{{ __('Thông tin Nhà cung cấp') }}</h2>
        </div>
        <div class="row card-body">
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-truck-delivery"></i> {{ __('Tên Nhà cung cấp') }}: <span
                        class="text-danger">*</span></label>
                <x-input name="name" placeholder="{{ __('Tên Nhà cung cấp') }}" :required="true" :value="old('name', $instance->name)" />
            </div>

            <div class="mb-3">
                <label class="control-label"><i class="ti ti-phone"></i> {{ __('Số điện thoại') }}:</label>
                <x-input-phone name="phone" placeholder="{{ __('Số điện thoại') }}" :value="old('phone', $instance->phone)" />
            </div>

            <div class="mb-3">
                <label class="control-label"><i class="ti ti-map-pin"></i> {{ __('Địa chỉ') }}:</label>
                <x-textarea rows="3" name="address" placeholder="{{ __('Địa chỉ') }}" :value="old('address', $instance->address)">
                    {{ old('address', $instance->address) }}
                </x-textarea>
            </div>

        </div>
    </div>
</div>
