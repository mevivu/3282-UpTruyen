<div class="col-12 col-md-3">
    <div class="card mb-3">
        <div class="card-header">
            <i class="ti ti-playstation-circle"></i>
            <span class="ms-2">{{ __('Đăng') }}</span>
        </div>
        <div class="card-body d-flex justify-content-between p-2">
            <x-button.submit :title="__('Cập nhật')" />
            <x-button.modal-delete data-route="{{ route('admin.warranty_order.delete', $instance->id) }}"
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
</div>
