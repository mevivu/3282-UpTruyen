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
                    :value="old('name', $instance->name)" />
            </div>

            <div class="mb-3">
                <label class="control-label"><i class="ti ti-star"></i> {{ __('Điểm chuẩn') }}: <span
                        class="text-danger">*</span></label>
                <x-input type="number" name="score" placeholder="{{ __('Điểm chuẩn') }}" :required="true"
                    :value="old('score', $instance->score)" min="0" max="100" />
            </div>

            <div class="mb-3">
                <label class="control-label"><i class="ti ti-star"></i> {{ __('Phòng ban') }}: <span
                        class="text-danger">*</span></label>
                <x-select name="department" id="department" :required="true">
                    <x-select-option :option="$instance->department" value="business" :title="__('Kinh doanh')" />
                    <x-select-option :option="$instance->department" value="production" :title="__('Sản xuất')" />
                    <x-select-option :option="$instance->department" value="procurement" :title="__('Thu mua')" />
                    <x-select-option :option="$instance->department" value="accounting" :title="__('Kế toán')" />
                    <x-select-option :option="$instance->department" value="rd" :title="__('R&D')" />
                    <x-select-option :option="$instance->department" value="hr" :title="__('Nhân sự')" />
                </x-select>
            </div>
        </div>
    </div>
</div>
