<div class="col-12 col-md-9">
    <div class="card mb-3">
        <div class="card-header">
            <h2 class="mb-0">{{ __('Thông tin Loại xe') }}</h2>
        </div>
        <div class="row card-body">
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-truck"></i> {{ __('Tên Loại xe') }}: <span
                        class="text-danger">*</span></label>
                <x-input name="name" placeholder="{{ __('Tên Loại xe') }}" :required="true" :value="$instance->name" />
            </div>

            <div class="mb-3">
                <label class="control-label"><i class="ti ti-file-description"></i> {{ __('Mô tả') }}: <span
                        class="text-danger">*</span></label>
                <x-textarea rows="5" name="description" placeholder="{{ __('Mô tả') }}" :value="$instance->description">
                    {{ $instance->description }}
                </x-textarea>
            </div>
            <div class="mb-3 col-md-4">
                <label class="control-label"><i class="ti ti-gas-station"></i> {{ __('Loại nhiên liệu') }}: <span
                        class="text-danger">*</span></label>
                <x-select name="fuel_type" :required="true">
                    @foreach ($fuel_types as $key => $value)
                        <x-select-option :option="$instance->fuel_type" :value="$key" :title="$value" />
                    @endforeach
                </x-select>
            </div>
            <div class="mb-3 col-md-4">
                <label class="control-label"><i class="ti ti-adjustments"></i> {{ __('Hộp số') }}: <span
                        class="text-danger">*</span></label>
                <x-select name="transmission" :required="true">
                    @foreach ($transmissions as $key => $value)
                        <x-select-option :option="$instance->transmission" :value="$key" :title="$value" />
                    @endforeach
                </x-select>
            </div>
            <div class="mb-3 col-md-4">
                <label class="control-label"><i class="ti ti-armchair"></i> {{ __('Số ghế') }}: <span
                        class="text-danger">*</span></label>
                <x-input-number name="seats" :required="true" :value="$instance->seats" min="1" max="1000" />
            </div>
        </div>
    </div>
</div>
