<div class="col-12 col-md-9">
    <div class="card mb-3">
        <div class="card-header">
            <h2 class="mb-0">{{ __('Thông tin Vật tư') }}</h2>
        </div>
        <div class="row card-body">
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-package"></i> {{ __('Tên Vật tư') }}: <span
                        class="text-danger">*</span></label>
                <x-input name="name" placeholder="{{ __('Tên Vật tư') }}" :required="true" :value="old('name')" />
            </div>

            <div class="mb-3">
                <label class="control-label"><i class="ti ti-category"></i> {{ __('Danh mục') }}: <span
                        class="text-danger">*</span></label>
                <x-select name="category_id" :label="__('Danh mục')" :required="true">
                    @foreach ($categories as $category)
                        <x-select-option :value="$category->id" :title="$category->name" />
                    @endforeach
                </x-select>
            </div>

            <div class="mb-3">
                <label class="control-label"><i class="ti ti-box"></i> {{ __('Đơn vị') }}: <span
                        class="text-danger">*</span></label>
                <x-select name="unit" :label="__('Đơn vị')" :required="true">
                    @foreach ($units as $unit)
                        <x-select-option :value="$unit->name . ' (' . $unit->symbol . ')'" :title="$unit->name . ' (' . $unit->symbol . ')'" />
                    @endforeach
                </x-select>
            </div>

            <div class="mb-3">
                <label class="control-label"><i class="ti ti-currency-dollar"></i>
                    {{ __('Số lượng tối thiểu nhận cảnh báo') }}:</label>
                <x-input name="warning_level" :label="__('Số lượng tối thiểu nhận cảnh báo')" :required="true"
                    placeholder="{{ __('Số lượng tối thiểu nhận cảnh báo') }}" />
            </div>

            <div class="mb-3">
                <label class="control-label"><i class="ti ti-currency-dollar"></i> {{ __('Đơn giá') }}:</label>
                <x-input-price id="unit_price" name="unit_price" :label="__('Đơn giá')" :required="true"
                    :value="old('unit_price')" />
            </div>

            <div class="mb-3">
                <label class="control-label"><i class="ti ti-currency-dollar"></i> {{ __('Giá nhập') }}:</label>
                <x-input-price id="import_price" name="import_price" :label="__('Giá nhập')" :required="true"
                    :value="old('import_price')" />
            </div>

            <div class="mb-3">
                <label class="control-label"><i class="ti ti-file-description"></i> {{ __('Mô tả') }}:</label>
                <x-textarea rows="3" name="description" placeholder="{{ __('Mô tả') }}">
                    {{ old('description') }}
                </x-textarea>
            </div>

        </div>
    </div>
</div>
