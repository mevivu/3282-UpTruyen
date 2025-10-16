<div class="col-12 col-md-9">
    <div class="card mb-3">
        <div class="card-header">
            <h2 class="mb-0">{{ __('Thông tin Đơn hàng') }}</h2>
        </div>
        <div class="row card-body">
            @if (!isEmployee())
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-user-circle"></i> {{ __('Nhân viên tạo đơn') }}: <span
                            class="text-danger">*</span></label>
                    <x-select name="admin_id" id="admin_id" class="select2-bs5-ajax"
                        data-url="{{ route('admin.search.select.business') }}">
                    </x-select>
                </div>
            @endif
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-user"></i> {{ __('Khách hàng') }}: <span
                        class="text-danger">*</span></label>
                <x-select name="customer_id" id="customer_id" class="select2-bs5-ajax"
                    data-url="{{ route('admin.search.select.customer') }}">
                </x-select>
            </div>
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-car"></i> {{ __('Xe') }}:</label>
                <x-select name="vehicle_id" id="vehicle_id" class="select2-bs5">
                    <x-select-option :title="__('Chọn xe')" />
                    @foreach ($vehicles as $vehicle)
                        <x-select-option :value="$vehicle->id" :title="$vehicle->name . ' - ' . $vehicle->manufacture_year . ' - ' . $vehicle->color" />
                    @endforeach
                </x-select>
            </div>
            <div class="mb-3" id="design_requirements" style="display: none">
                <label class="control-label"><i class="ti ti-file-description"></i>
                    {{ __('Yêu cầu thiết kế') }}:</label>
                <textarea name="design_requirements" class="ckeditor visually-hidden">{{ old('design_requirements') }}</textarea>
            </div>
            <div class="mb-3" id="vehicle_boxes_wrapper" style="display:none;">
                <label class="control-label"><i class="ti ti-box"></i> {{ __('Thùng xe khả dụng') }}:</label>
                <div id="vehicle_boxes_container" class="row g-2"></div>
            </div>
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-currency-dollar"></i> {{ __('Hoa hồng') }}:</label>
                <x-input-price id="commission" name="commission" />
            </div>
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-clock"></i> {{ __('Thời gian giao xe') }}:</label>
                <input type="datetime-local" name="delivery_time" class="form-control"
                    value="{{ old('delivery_time') }}">
            </div>
        </div>
    </div>
</div>
