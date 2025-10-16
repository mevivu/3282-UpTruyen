<div class="col-12 col-md-9">
    <div class="card mb-3">
        <div class="card-header">
            <h2 class="mb-0">{{ __('Thông tin Đơn bảo dưỡng') }}</h2>
        </div>
        <div class="row card-body">
            <x-input type="hidden" name="service_request_id" :value="$service_request_id ?? null" />
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-user-circle"></i> {{ __('Kế toán xử lý') }}: <span
                        class="text-danger">*</span></label>
                <x-select name="accountant_id" id="accountant_id" class="select2-bs5-ajax"
                    data-url="{{ route('admin.search.select.accountant') }}">
                </x-select>
            </div>
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-user-check"></i> {{ __('Kỹ thuật viên thực hiện') }}: <span
                        class="text-danger">*</span></label>
                <x-select name="production_id" id="production_id" class="select2-bs5-ajax"
                    data-url="{{ route('admin.search.select.production') }}">
                </x-select>
            </div>
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-user"></i> {{ __('Khách hàng') }}: <span
                        class="text-danger">*</span></label>
                <x-select name="customer_id" id="customer_id" class="select2-bs5-ajax"
                    data-url="{{ route('admin.search.select.customer') }}">
                </x-select>
            </div>
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-car"></i> {{ __('Xe') }}: <span
                        class="text-danger">*</span></label>
                <x-select name="vehicle_id" class="form-control">
                    <option value="">{{ __('Chọn khách hàng trước') }}</option>
                </x-select>
            </div>
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-currency-dollar"></i>
                    {{ __('Tổng tiền công') }}: <span class="text-danger">*</span></label>
                <x-input-price id="total_labor_amount" name="total_labor_amount" :required="true" />
            </div>
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-car"></i> {{ __('Dịch vụ') }}: <span
                        class="text-danger">*</span></label>
                <x-select name="service_id[]" class="select2-bs5" multiple>
                    <option value="">{{ __('Chọn xe trước') }}</option>
                </x-select>
            </div>
            <x-input type="hidden" id="total_material_amount" name="total_material_amount" />
            <div class="mb-3 maintenance-order-items-container">
            </div>
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-file-description"></i> {{ __('Mô tả công việc') }}: <span
                        class="text-danger">*</span></label>
                <textarea name="job_description" class="ckeditor visually-hidden">{{ old('job_description') }}</textarea>
            </div>
        </div>
    </div>
</div>
