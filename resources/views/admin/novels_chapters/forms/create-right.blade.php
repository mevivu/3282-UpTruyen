<div class="col-12 col-md-3">
    <div class="card mb-3">
        <div class="card-header">
            <i class="ti ti-playstation-circle"></i>
            <span class="ms-2">{{ __('Đăng') }}</span>
        </div>
        <div class="card-body p-2">
            <x-button.submit :title="__('Thêm')" />
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">
            <span><i class="ti ti-star me-2"></i>{{ __('Nổi bật') }}</span>
        </div>
        <div class="card-body p-2">
            <input type="hidden" name="is_featured" value="0">
            <x-input-switch name="is_featured" value="1" :label="__('Nổi bật?')" />
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">
            <span><i class="ti ti-file me-2"></i>{{ __('Trạng thái') }}</span>
        </div>
        <div class="card-body p-2">
            <input type="hidden" name="is_public" value="0">
            <x-input-switch name="is_public" value="1" :label="__('Xuất bản?')" />
        </div>
    </div>
</div>
