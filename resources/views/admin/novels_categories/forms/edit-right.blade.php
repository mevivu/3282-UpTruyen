<div class="col-12 col-md-3">
    <div class="card mb-3">
        <div class="card-header">
            <i class="ti ti-playstation-circle"></i>
            <span class="ms-2">{{ __('Đăng') }}</span>
        </div>
        <div class="card-body d-flex flex-column align-items-start gap-2 p-2">
            <x-button.submit class="w-100" :title="__('Cập nhật')" />
            <x-button.modal-delete class="w-100" data-route="{{ route('admin.novel_category.delete', $category->id) }}"
                :title="__('Xóa')" />
            <a href="{{ route('admin.novel_category.create') }}" class="btn btn-success w-100">
                <i class="ti ti-plus me-1"></i>{{ __('Thêm') }}
            </a>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">
            <span><i class="ti ti-toggle-right me-2"></i>{{ __('Trạng thái') }}</span>
        </div>
        <div class="card-body p-2">
            <input type="hidden" name="is_public" value="0">
            <x-input-switch name="is_public" value="1" :label="__('Đã xuất bản?')" :checked="$category->is_public == 1" />
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">
            <i class="ti ti-photo"></i>
            <span class="ms-2">{{ __('Ảnh đại diện') }}</span>
        </div>
        <div class="card-body p-2">
            <x-input-image-ckfinder name="avatar" showImage="avatar" :value="$category->avatar ?? old('avatar')" />
        </div>
    </div>

    @if (!auth('admin')->user()->hasRole('partner'))
        <div class="card mb-3 d-none">
            <div class="card-header">
                <span><i class="ti ti-toggle-right me-2"></i>{{ __('Thuộc Đặt gì') }}</span>
            </div>
            <div class="card-body p-2">
                <input type="hidden" name="is_admin" value="0">
                <x-input-switch id="is_admin_switch" name="is_admin" value="1" :label="__('Thuộc Đặt gì?')"
                    :checked="$category->is_admin == 1" />
            </div>
        </div>
    @endif
</div>
