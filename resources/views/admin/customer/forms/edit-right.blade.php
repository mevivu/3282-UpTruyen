<div class="col-12 col-md-3">
    <div class="card mb-3">
        <div class="card-header">
            {{ __('Đăng') }}
        </div>
        <div class="card-body p-2 d-flex justify-content-between">
            <x-button.submit :title="__('Cập nhật')" />
            @if (auth('admin')->user()->hasPermissionTo('deleteCustomer'))
                <x-button.modal-delete data-route="{{ route('admin.customer.delete', $customer->id) }}"
                    :title="__('Xóa')" />
            @endif
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">
            <i class="ti ti-photo"></i>
            <span class="ms-2">{{ __('Ảnh đại diện') }}</span>
        </div>
        <div class="card-body p-2">
            <x-input-image-ckfinder name="customer_avatar" showImage="customer_avatar" :value="$customer->customer_avatar ?? old('customer_avatar')" />
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">
            <i class="ti ti-star"></i>
            <span class="ms-2">{{ __('Trạng thái') }}</span>
        </div>
        <div class="card-body p-2">
            <input type="hidden" name="is_first_approach" value="0">
            <x-input-switch name="is_first_approach" value="1" :label="__('Tiếp cận lần đầu?')" :checked="$customer->is_first_approach == 1" />
            <input type="hidden" name="is_quotation_sent" value="0">
            <x-input-switch name="is_quotation_sent" value="1" :label="__('Gửi báo giá?')" :checked="$customer->is_quotation_sent == 1" />
            <input type="hidden" name="is_car_viewed" value="0">
            <x-input-switch name="is_car_viewed" value="1" :label="__('Xem xe?')" :checked="$customer->is_car_viewed == 1" />
        </div>
    </div>
</div>
