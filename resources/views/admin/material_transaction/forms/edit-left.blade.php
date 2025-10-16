<div class="col-12 col-md-9">
    <div class="card mb-3">
        <div class="card-header">
            <h2 class="mb-0">{{ __('Thông tin Phiếu Vật tư') }}</h2>
        </div>
        <div class="row card-body">
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-file-note"></i> {{ __('Mô tả') }}:</label>
                <x-textarea rows="3" name="note" placeholder="{{ __('Mô tả') }}">
                    {{ $instance->note }}
                </x-textarea>
            </div>
            <div class="col-12 @if ($instance->status != 'pending') pe-none opacity-75 @endif">
                @include('admin.material_transaction.partials.materials')
            </div>
        </div>
    </div>
</div>
