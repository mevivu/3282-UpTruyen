<div class="col-12 col-md-9">
    <div class="card mb-3">
        <div class="card-header">
            <h2 class="mb-0">{{ __('Thông tin Danh mục Vật tư') }}</h2>
        </div>
        <div class="row card-body">
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-category"></i> {{ __('Tên Danh mục Vật tư') }}: <span
                        class="text-danger">*</span></label>
                <x-input name="name" placeholder="{{ __('Tên Danh mục Vật tư') }}" :required="true"
                    :value="old('name', $instance->name)" />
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
