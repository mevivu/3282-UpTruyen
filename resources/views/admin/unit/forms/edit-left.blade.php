<div class="col-12 col-md-9">
    <div class="card mb-3">
        <div class="card-header">
            <h2 class="mb-0">{{ __('Thông tin Đơn vị') }}</h2>
        </div>
        <div class="row card-body">
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-ruler"></i> {{ __('Tên Đơn vị') }}: <span
                        class="text-danger">*</span></label>
                <x-input name="name" placeholder="{{ __('Tên Đơn vị') }}" :required="true" :value="old('name', $instance->name)" />
            </div>

            <div class="mb-3">
                <label class="control-label"><i class="ti ti-tag"></i> {{ __('Ký hiệu') }}:</label>
                <x-input name="symbol" placeholder="{{ __('Ký hiệu') }}" :value="old('symbol', $instance->symbol)" />
            </div>

            <div class="mb-3">
                <label class="control-label"><i class="ti ti-file-description"></i> {{ __('Mô tả') }}:</label>
                <x-textarea rows="3" name="description" placeholder="{{ __('Mô tả') }}" :value="old('description', $instance->description)">
                    {{ old('description', $instance->description) }}
                </x-textarea>
            </div>

        </div>
    </div>
</div>
