<div class="col-12 col-md-9">
    <div class="card mb-3">
        <div class="card-header">
            <h2 class="mb-0">{{ __('Thông tin Tiêu chí Đánh giá') }}</h2>
        </div>
        <div class="row card-body">
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-ruler"></i> {{ __('Tên tiêu chí đánh giá') }}: <span
                        class="text-danger">*</span></label>
                <x-input name="name" placeholder="{{ __('Tên tiêu chí đánh giá') }}" :required="true"
                    :value="old('name')" />
            </div>

            <div class="mb-3">
                <label class="control-label"><i class="ti ti-star"></i> {{ __('Điểm chuẩn') }}: <span
                        class="text-danger">*</span></label>
                <x-input type="number" name="score" placeholder="{{ __('Điểm chuẩn') }}" :required="true"
                    :value="old('score')" min="0" max="100" />
            </div>
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-star"></i> {{ __('Phòng ban') }}: <span
                        class="text-danger">*</span></label>
                <x-select name="department" id="department" :required="true">
                    <x-select-option value="businessStaff" :title="__('Nhân viên Kinh doanh')" />
                    <x-select-option value="productionStaff" :title="__('Nhân viên Sản xuất')" />
                    <x-select-option value="procurementStaff" :title="__('Nhân viên Thu mua')" />
                    <x-select-option value="accountingStaff" :title="__('Nhân viên Kế toán')" />
                    <x-select-option value="rdStaff" :title="__('Nhân viên R&D')" />
                    <x-select-option value="hrStaff" :title="__('Nhân viên Nhân sự')" />
                    <x-select-option value="businessManager" :title="__('Trưởng phòng Kinh doanh')" />
                    <x-select-option value="productionManager" :title="__('Trưởng phòng Sản xuất')" />
                    <x-select-option value="procurementManager" :title="__('Trưởng phòng Thu mua')" />
                    <x-select-option value="accountingManager" :title="__('Trưởng phòng Kế toán')" />
                    <x-select-option value="rdManager" :title="__('Trưởng phòng R&D')" />
                    <x-select-option value="hrManager" :title="__('Trưởng phòng Nhân sự')" />
                </x-select>
            </div>
        </div>
    </div>
</div>
