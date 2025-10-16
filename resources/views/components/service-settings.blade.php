@if (in_array($serviceId, $business->services->pluck('service_id')->toArray()))
    <div class="card mb-3 shadow-lg">
        <div class="card-header justify-content-between">
            <h2 class="mb-0"><i class="ti {{ $serviceIcon }}"></i> {{ __('Cài đặt Dịch vụ ') . $serviceName }}</h2>
        </div>
        <div class="row card-body">
            <!-- Commission Setting -->
            <div class="col-12">
                <div class="mb-3">
                    <label class="control-label text-danger"><i class="ti ti-moneybag"></i>
                        {{ __('Phần trăm chia cho nhân viên từng đơn ( % ) ') }}:</label> <span
                        class="text-danger">*</span>
                    <p class="fst-italic">Phần trăm giá trị đơn hàng chia cho nhân viên ví dụ 70 nghĩa là chia 70%
                        cho nhân viên cho <b>từng đơn hàng</b>. Còn lại 30% doanh nghiệp sẽ lấy.</p>
                    <x-input-percent :value="$settings['commission']" name="{{ $settingPrefix }}_commission"
                        placeholder="{{ __('Ví dụ: 70') }}" />
                </div>
            </div>

            <!-- Rate Setting -->
            <div class="col-12">
                <div class="mb-3">
                    <label class="control-label text-success"><i class="ti ti-coin"></i>
                        {{ __('Giá') }}:</label>
                    <p class="fst-italic">Dùng để tính giá. Nếu để trống hoặc bằng 0 nghĩa là không có giá trước.</p>
                    <x-input-price id="{{ $settingPrefix }}_rate" :value="$settings['rate']" type="number"
                        name="{{ $settingPrefix }}_rate" placeholder="{{ __('Ví dụ: 150000') }}" />
                </div>
            </div>

            <!-- Expiration Setting -->
            @if (in_array($serviceId, [3, 4, 5, 6, 7]) && $business->is_bidding)
                <div class="col-12">
                    <div class="mb-3">
                        <label class="control-label text-warning"><i class="ti ti-clock-x"></i>
                            {{ __('Thời gian hết hạn báo giá ( Giờ )') }}:</label>
                        <p class="fst-italic">Dùng để điền tự động cho khách hàng khi đơn hàng thuộc dạng nhận báo giá.
                        </p>
                        <x-input :value="$settings['expiration']" type="number" min=0 name="{{ $settingPrefix }}_expiration"
                            placeholder="{{ __('Ví dụ: 6') }}" />
                    </div>
                </div>
            @endif

            <!-- Delivery-specific settings (only show for delivery services) -->
            @if (in_array($serviceId, [1, 2, 7]))
                <!-- Thêm các serviceId của dịch vụ giao hàng vào đây -->
                <div class="setRatePerKmDiv">
                    <div class="col-12">
                        <div class="mb-3">
                            <label class="control-label text-danger"><i class="ti ti-coin"></i>
                                {{ __('Quảng đường tính giá mở cửa') }}:</label>
                            <p class="fst-italic">Nếu khoảng cách quảng đường <strong>dưới</strong></p>
                            <x-input :value="$settings['base_distance']" type="number" min=0 id="{{ $settingPrefix }}_basedistance"
                                name="{{ $settingPrefix }}_basedistance" placeholder="{{ __('Đơn vị Km') }}" />
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="mb-3">
                            <label class="control-label text-success">{{ __('... thì sẽ có giá mở cửa là') }}:</label>
                            <p class="fst-italic">Dùng để tính giá tài xế xử lý đơn. Nếu để trống nghĩa là 0 đồng.</p>
                            <x-input-price id="{{ $settingPrefix }}_basefare" :value="$settings['base_fare']" type="number"
                                name="{{ $settingPrefix }}_basefare" placeholder="{{ __('Ví dụ: 20000') }}" />
                        </div>
                    </div>
                </div>

                <div class="setRatePerKmDiv">
                    <div class="col-12">
                        <div class="mb-3">
                            <label class="control-label text-danger"><i class="ti ti-coin"></i>
                                {{ __('Quảng đường tính giá sau giá mở cửa') }}:</label>
                            <p class="fst-italic">Quảng đường sau km thứ <span class="fw-bold"
                                    id="{{ $settingPrefix }}_basedistance_text">{{ $settings['base_distance'] }}</span>
                                đến hết km thứ</p>
                            <x-input :value="$settings['distance_to_discount']" type="number" min=0
                                id="{{ $settingPrefix }}_distance_todiscount"
                                name="{{ $settingPrefix }}_distance_todiscount" placeholder="{{ __('Đơn vị Km') }}" />
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="mb-3">
                            <label class="control-label text-success">{{ __('... thì sẽ có giá / 1 km là') }}:</label>
                            <p class="fst-italic">Dùng để tính giá tài xế xử lý đơn. Nếu để trống nghĩa là 0 đồng.</p>
                            <x-input-price id="{{ $settingPrefix }}_rateperkm" :value="$settings['rate_per_km']" type="number"
                                name="{{ $settingPrefix }}_rateperkm" placeholder="{{ __('Ví dụ: 20000') }}" />
                        </div>
                    </div>
                </div>

                <div class="setRatePerKmDiv">
                    <div class="col-12">
                        <div class="mb-3">
                            <p class="fst-italic">Quảng đường sau km thứ <span class="fw-bold"
                                    id="{{ $settingPrefix }}_distance_todiscount_text">{{ $settings['distance_to_discount'] }}</span>
                            </p>
                            <label class="control-label text-success">{{ __('... thì sẽ có giá / 1 km là') }}:</label>
                            <x-input-price id="{{ $settingPrefix }}_rateperkm_discount" :value="$settings['rate_per_km_discount']"
                                type="number" name="{{ $settingPrefix }}_rateperkm_discount"
                                placeholder="{{ __('Ví dụ: 20000') }}" />
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endif
