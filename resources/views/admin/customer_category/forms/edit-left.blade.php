<div class="col-12 col-md-9">
    <div class="card mb-3">
        <div class="card-header">
            <h2 class="mb-0">{{ __('Thông tin loại địa chỉ') }}</h2>
        </div>
        <div class="row card-body">
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-map-pin"></i> {{ __('Tên loại') }}: <span
                        class="text-danger">*</span></label>
                <x-input name="name" placeholder="{{ __('Tên loại') }}" :required="true" :value="$instance->name" />
            </div>
        </div>
    </div>
</div>
