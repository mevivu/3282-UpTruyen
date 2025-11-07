<div class="col-12 col-md-3">
    <div class="card mb-3">
        <div class="card-header">
            <i class="ti ti-playstation-circle"></i>
            <span class="ms-2">{{ __('Đăng') }}</span>
        </div>
        <div class="card-body d-flex flex-column align-items-start gap-2 p-2">
            <x-button.submit class="w-100" :title="__('Cập nhật')" />
            <x-button.modal-delete class="w-100" data-route="{{ route('admin.novel_chapter.delete', [$id, $novel->id]) }}"
                :title="__('Xóa')" />
            <a href="{{ route('admin.novel_chapter.create', $id) }}" class="btn btn-success w-100">
                <i class="ti ti-plus me-1"></i>{{ __('Thêm') }}
            </a>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">
            <span><i class="ti ti-star me-2"></i>{{ __('Nổi bật') }}</span>
        </div>
        <div class="card-body p-2">
            <input type="hidden" name="is_featured" value="0">
            <x-input-switch name="is_featured" value="1" :label="__('Nổi bật?')" :checked="$novel->is_featured == 1" />
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">
            <span><i class="ti ti-file me-2"></i>{{ __('Trạng thái') }}</span>
        </div>
        <div class="card-body p-2">
            <input type="hidden" name="is_public" value="0">
            <x-input-switch name="is_public" value="1" :label="__('Xuất bản?')" :checked="$novel->is_public == 1" />
        </div>
    </div>

    {{--
    <div class="card mb-3">
        <div class="card-header">
            <i class="ti ti-photo"></i>
            <span class="ms-2">{{ __('Ảnh đại diện') }}</span>
        </div>
        <div class="card-body p-2">
            <x-input-image-ckfinder name="image" showImage="image" :value="$novel->image ?? old('image')" />
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">
            <i class="ti ti-category"></i>
            <span class="ms-2">{{ __('Danh mục của Đặt gì') }}</span>
        </div>
        <div class="card-body wrap-list-checkbox p-2">
            @foreach ($categories as $category)
                <x-input-checkbox :checked="$novel->categories->pluck('id')->toArray()" :depth="$category->depth" name="categories_id[]" :label="$category->name"
                    :value="$category->id" />
            @endforeach
        </div>
    </div>
    --}}
</div>
