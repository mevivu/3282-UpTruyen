<div class="col-md-3">
    <div class="card mb-3">
        <div class="card-header">
            <i class="ti ti-playstation-circle"></i>
            <span class="ms-2">{{ __('action') }}</span>
        </div>
        <div class="card-body d-flex flex-column align-items-start gap-2 p-2">
            <x-button.submit class="w-100" :title="__('Cập nhật')" />
            <x-button.modal-delete class="w-100" data-route="{{ route('admin.material.delete', $instance->id) }}"
                :title="__('Xóa')" />
            <a href="{{ route('admin.material.create') }}" class="btn btn-success w-100">
                🗃️ {{ __('add') }}
            </a>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">
            <i class="ti ti-playstation-circle"></i>
            <span class="ms-2">{{ __('Ảnh đại diện') }}</span>
        </div>
        <div class="card-body">
            <x-input-image-ckfinder name="avatar" showImage="avatar" :value="$instance->avatar ?? old('avatar')" />
        </div>
    </div>
</div>
