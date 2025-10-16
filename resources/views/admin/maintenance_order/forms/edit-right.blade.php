<div class="col-12 col-md-3">
    <div class="card mb-3">
        <div class="card-header">
            <i class="ti ti-playstation-circle"></i>
            <span class="ms-2">{{ __('Đăng') }}</span>
        </div>
        <div class="card-body d-flex justify-content-between p-2">
            <x-button.submit :title="__('Cập nhật')" />
            <x-button.modal-delete data-route="{{ route('admin.maintenance_order.delete', $instance->id) }}"
                :title="__('Xóa')" />
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">
            <span><i class="ti ti-star me-2"></i>{{ __('Kế toán đã xử lý') }}</span>
        </div>
        <div class="card-body p-2">
            <input type="hidden" name="is_accounting_done" value="0">
            <x-input-switch name="is_accounting_done" value="1" :label="__('Kế toán đã xử lý?')" :checked="$instance->is_accounting_done == 1" />
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">
            <span><i class="ti ti-star me-2"></i>{{ __('Kỹ thuật viên đã xử lý') }}</span>
        </div>
        <div class="card-body p-2">
            <input type="hidden" name="is_production_done" value="0">
            <x-input-switch name="is_production_done" value="1" :label="__('Kỹ thuật viên đã xử lý?')" :checked="$instance->is_production_done == 1" />
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">
            <i class="ti ti-currency-dollar me-2"></i>{{ __('Phương thức thanh toán') }}
        </div>
        <div class="card-body p-2">
            <x-select disabled name="payment_method" id="payment_method" :required="true">
                @foreach ($payment_methods as $key => $value)
                    <x-select-option :option="$instance->payment_method" :value="$key" :title="$value" />
                @endforeach
            </x-select>

            <div id="payment_proof_wrapper" class="mt-3"
                style="{{ $instance->payment_method === 'bank_transfer' ? '' : 'display: none' }}">
                <label class="control-label">{{ __('Chứng từ thanh toán') }}</label>
                <x-input-image-ckfinder name="payment_proof" showImage="payment_proof" :value="$instance->payment_proof" />
            </div>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">
            <i class="ti ti-list me-2"></i>{{ __('Trạng thái thanh toán') }}
        </div>
        <div class="card-body p-2">
            <x-select name="payment_status" id="payment_status">
                @foreach ($payment_status as $key => $value)
                    <x-select-option :option="$instance->payment_status" :value="$key" :title="$value" />
                @endforeach
            </x-select>
        </div>
    </div>
</div>
