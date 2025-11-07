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
            <span><i class="ti ti-toggle-right me-2"></i>{{ __('Trạng thái') }}</span>
        </div>
        <div class="card-body p-2">
            <input type="hidden" name="is_public" value="0">
            <x-input-switch name="is_public" value="1" :label="__('Đã xuất bản?')" />
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">
            <i class="ti ti-photo"></i>
            <span class="ms-2">{{ __('Ảnh đại diện') }}</span>
        </div>
        <div class="card-body p-2">
            <x-input-image-ckfinder name="avatar" showImage="avatar" :value="old('avatar')" />
        </div>
    </div>
    @if (!auth('admin')->user()->hasRole('partner'))
        <div class="card mb-3 d-none">
            <div class="card-header">
                <span><i class="ti ti-toggle-right me-2"></i>{{ __('Thuộc Đặt gì') }}</span>
            </div>
            <div class="card-body p-2">
                <input type="hidden" name="is_admin" value="0">
                <x-input-switch id="is_admin_switch" name="is_admin" value="1" :label="__('Thuộc Đặt gì?')" />
            </div>
        </div>
    @endif
</div>
