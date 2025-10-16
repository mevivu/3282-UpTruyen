<div class="col-12 col-md-9">
    <div class="card mb-3">
        <div class="card-header">
            <h2 class="mb-0">{{ __('Thông tin phòng ban') }}</h2>
        </div>
        <div class="row card-body">
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-map-building"></i> {{ __('Tên phòng ban') }}: <span
                        class="text-danger">*</span></label>
                <x-input disabled name="name" placeholder="{{ __('Tên phòng ban') }}" :value="$instance->name" />
            </div>
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-code"></i> {{ __('Mã phòng ban') }}: <span
                        class="text-danger">*</span></label>
                <x-input disabled name="code" placeholder="{{ __('Mã phòng ban') }}" :value="$instance->code" />
            </div>
        </div>
    </div>
</div>
