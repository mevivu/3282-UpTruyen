<div class="col-12 col-md-3">
    <div class="card mb-3">
        <div class="card-header">
            <span><i class="ti ti-playstation-circle me-2"></i>{{ __('Đăng') }}</span>
        </div>
        <div class="card-body p-2">
            <div class="d-flex align-items-center h-100 gap-2">
                <x-button.submit :title="__('Lưu')" name="submitter" value="save" />
            </div>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">
            <span><i class="ti ti-device-mobile me-2"></i>{{ __('Gửi thông báo tới thiết bị') }}</span>
        </div>
        <div class="card-body p-2">
            <input type="hidden" name="is_push_notification" value="0">
            <x-input-switch name="is_push_notification" value="1" :label="__('Xác nhận gửi?')" />
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">
            <span><i class="ti ti-mail me-2"></i>{{ __('Gửi thông báo email') }}</span>
        </div>
        <div class="card-body p-2">
            <input type="hidden" name="is_email_notification" value="0">
            <x-input-switch name="is_email_notification" value="1" :label="__('Xác nhận gửi?')" />
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">
            <i class="ti ti-photo"></i>
            <span class="ms-2">{{ __('Ảnh đại diện') }}</span>
        </div>
        <div class="card-body p-2">
            <x-input-image-ckfinder name="avatar" showImage="image" :value="old('avatar')" />
        </div>
    </div>
</div>
