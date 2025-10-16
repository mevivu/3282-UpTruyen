<div class="col-12 col-md-9">
    <div class="card mb-3">
        <div class="card-header">
            <h2 class="mb-0">{{ __('Thông tin Phiếu Vật tư') }}</h2>
        </div>
        <div class="row card-body">
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-file-dollar"></i> {{ __('Loại phiếu') }}:</label>
                <x-select name="type" :required="true" id="type">
                    @foreach ($types as $key => $value)
                        <x-select-option :value="$key" :title="$value" />
                    @endforeach
                </x-select>
            </div>
            <div class="mb-3" id="supplier-section" style="display: none;">
                <label class="control-label"><i class="ti ti-truck-delivery"></i> {{ __('Nhà cung cấp') }}:</label>
                <x-select name="supplier_id" id="supplier_id">
                    <x-select-option :value="null" :title="__('Chọn nhà cung cấp')" />
                    @foreach ($suppliers as $supplier)
                        <x-select-option :value="$supplier->id" :title="$supplier->name" />
                    @endforeach
                </x-select>
            </div>
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-file-note"></i> {{ __('Mô tả') }}:</label>
                <x-textarea rows="3" name="note" placeholder="{{ __('Mô tả') }}">
                    {{ old('note') }}
                </x-textarea>
            </div>
            <div class="col-12">
                @include('admin.material_transaction.partials.materials')
            </div>
        </div>
    </div>
</div>
