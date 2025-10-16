<div class="col-12 col-md-9">
    <div class="card mb-3">
        <div class="card-header">
            <h2>{{ __('general_information') }}</h2>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="control-label"><i class="ti ti-box"></i> {{ __('name') }}: <span
                            class="text-danger">*</span></label>
                    <x-input name="name" :required="true" placeholder="{{ __('name') }}" />
                </div>
                <div class="col-md-6 mb-3">
                    <label class="control-label"><i class="ti ti-cash-banknote"></i> {{ __('fee') }}: <span
                            class="text-danger">*</span></label>
                    <x-input-price id="price" name="price" type="number" :required="true"
                        placeholder="{{ __('fee') }}" />
                </div>
                <div class="col-12">
                    <label class="control-label"><i class="ti ti-file-description"></i> {{ __('description') }}: <span
                            class="text-danger">*</span></label>
                    <x-textarea name="description" :label="__('description')" placeholder="{{ __('description') }}" />
                </div>
            </div>
        </div>
    </div>
</div>
