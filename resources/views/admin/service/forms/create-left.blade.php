<div class="col-12 col-md-9">
    <div class="card mb-3">
        <div class="card-header justify-content-center">
            <h2 class="mb-0"><i class="ti ti-key"></i> {{ __('Thông tin') }}</h2>
        </div>
        <div class="row card-body">
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-tag"></i> {{ __('Tên') }}:</label> <span
                    class="text-danger">*</span>
                <x-input name="name" :value="old('name')" :required="true"
                    placeholder="{{ __('Ví dụ: Bảo dưỡng động cơ') }}" />
            </div>

            <div class="mb-3 col-md-6">
                <label class="control-label"><i class="ti ti-currency-dollar"></i> {{ __('Giá từ') }}:</label> <span
                    class="text-danger">*</span>
                <x-input-price id="from_price" name="from_price" :value="old('from_price')" :required="true" />
            </div>

            <div class="mb-3 col-md-6">
                <label class="control-label"><i class="ti ti-currency-dollar"></i> {{ __('Giá đến') }}:</label> <span
                    class="text-danger">*</span>
                <x-input-price id="to_price" name="to_price" :value="old('to_price')" :required="true" />
            </div>

            <div class="mb-3">
                <label class="control-label"><i class="ti ti-category"></i>
                    {{ __('Loại xe') }}:</label>
                <x-select name="vehicle_type_id" id="vehicle_type_id" class="select2-bs5-ajax" :required="true"
                    data-url="{{ route('admin.search.select.vehicleType') }}">
                </x-select>
            </div>

            <div class="mb-3">
                <label class="control-label"><i class="ti ti-key"></i> {{ __('Danh mục') }}:</label> <span
                    class="text-danger">*</span>
                <x-select name="type" :required="true">
                    @foreach ($types as $key => $value)
                        <x-select-option :value="$key" :title="$value" />
                    @endforeach
                </x-select>
            </div>
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-key"></i> {{ __('Vật tư sử dụng') }}:</label> <span
                    class="text-danger">*</span>
                <x-select name="material_id[]" id="material_id" class="select2-bs5-ajax" multiple
                    data-url="{{ route('admin.search.select.material') }}" :required="true">
                </x-select>
            </div>
        </div>
    </div>
</div>
