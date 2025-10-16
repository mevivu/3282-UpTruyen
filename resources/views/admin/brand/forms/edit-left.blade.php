<div class="col-12 col-md-9">
    <div class="card mb-3">
        <div class="card-header">
            <h2 class="mb-0">{{ __('Thông tin Thương hiệu') }}</h2>
        </div>
        <div class="row card-body">
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-map-pin"></i> {{ __('Tên Thương hiệu') }}: <span
                        class="text-danger">*</span></label>
                <x-input name="name" placeholder="{{ __('Tên Thương hiệu') }}" :required="true" :value="$instance->name" />
            </div>

            <div class="mb-3">
                <label class="control-label"><i class="ti ti-map-pin"></i> {{ __('Quốc gia') }}: <span
                        class="text-danger">*</span></label>
                <x-input name="country" placeholder="{{ __('Quốc gia') }}" :required="true" :value="$instance->country" />
            </div>

            <div class="mb-3">
                <label class="control-label"><i class="ti ti-file-description"></i> {{ __('Mô tả') }}: <span
                        class="text-danger">*</span></label>
                <x-textarea rows="5" name="description" placeholder="{{ __('Mô tả') }}" :value="$instance->description">
                    {{ $instance->description }}
                </x-textarea>
            </div>
        </div>
    </div>
</div>
