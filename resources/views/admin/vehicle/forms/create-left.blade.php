<div class="col-12 col-md-9">
    <div class="card mb-3">
        <div class="card-header">
            <h2 class="mb-0">{{ __('Thông tin Xe') }}</h2>
        </div>
        <div class="row card-body">
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-truck"></i> {{ __('Tên Xe') }}: <span
                        class="text-danger">*</span></label>
                <x-input name="name" placeholder="{{ __('Tên Xe') }}" :required="true" :value="old('name')" />
            </div>

            <div class="mb-3">
                <label class="control-label"><i class="ti ti-user"></i> {{ __('Khách hàng') }}: <span
                        class="text-danger">*</span></label>
                <x-select name="customer_id" id="customer_id" class="select2-bs5-ajax"
                    data-url="{{ route('admin.search.select.customer') }}">
                </x-select>
            </div>

            <!-- vehicle type -->
            <div class="col-6">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-category"></i>
                        {{ __('Loại xe') }}:</label>
                    <x-select name="vehicle_type_id" id="vehicle_type_id" class="select2-bs5-ajax" :required="true"
                        data-url="{{ route('admin.search.select.vehicleType') }}">
                    </x-select>
                </div>
            </div>

            <!-- vehicle type -->
            <div class="col-6">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-brand-toyota"></i>
                        {{ __('Thương hiệu') }}:</label>
                    <x-select name="brand_id" id="brand_id" class="select2-bs5-ajax" :required="true"
                        data-url="{{ route('admin.search.select.brand') }}">
                    </x-select>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-palette"></i> {{ __('Màu sắc') }}: <span
                            class="text-danger">*</span></label>
                    <x-input name="color" placeholder="{{ __('Màu sắc') }}" :required="true" :value="old('color')" />
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <label class="control-label"><i class="ti ti-calendar"></i> {{ __('Năm sản xuất') }}: <span
                        class="text-danger">*</span></label>
                <x-input class="year-input" name="manufacture_year" placeholder="{{ __('Năm sản xuất') }}"
                    :required="true" :value="old('manufacture_year')" />
            </div>

            <div class="col-md-4 mb-3">
                <label class="control-label"><i class="ti ti-cash-banknote"></i> {{ __('Giá bán') }}: <span
                        class="text-danger">*</span></label>
                <x-input-price id="price" name="price" placeholder="{{ __('Giá bán') }}" :required="true"
                    :value="old('price')" />
            </div>

            <div class="col-md-6 mb-3">
                <label class="control-label"><i class="ti ti-id-badge"></i> {{ __('Số khung') }}: <span
                        class="text-danger">*</span></label>
                <x-input name="vin" placeholder="{{ __('Số khung') }}" :required="true" :value="old('vin')" />
            </div>

            <div class="col-md-6 mb-3">
                <label class="control-label"><i class="ti ti-license"></i> {{ __('Biển số') }}: <span
                        class="text-danger">*</span></label>
                <x-input name="license_plate" placeholder="{{ __('Biển số') }}" :required="true"
                    :value="old('license_plate')" />
            </div>

            <div class="col-12">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-file-description"></i> {{ __('Mô tả') }}: <span
                            class="text-danger">*</span></label>
                    <textarea name="description" class="ckeditor visually-hidden">{{ old('description') }}</textarea>
                </div>
            </div>

            <div class="col-12">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-list"></i> {{ __('Thông số kỹ thuật') }}:
                        <span class="text-danger">*</span></label>
                    <textarea name="specifications" class="ckeditor visually-hidden">{{ old('specifications') }}</textarea>
                </div>
            </div>

        </div>
    </div>
</div>
