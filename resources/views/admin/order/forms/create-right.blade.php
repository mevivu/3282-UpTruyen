<div class="col-12 col-md-3">
    <div class="card mb-3">
        <div class="card-header">
            {{ __('Đăng') }}
        </div>
        <div class="card-body p-2">
            <x-button.submit :title="__('Thêm')" />
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">
            <i class="ti ti-list me-2"></i>{{ __('Loại đơn hàng') }}
        </div>
        <div class="card-body p-2">
            <x-select name="type" id="type" :required="true" onchange="handleOrderTypeChange()">
                @foreach ($order_types as $key => $value)
                    <x-select-option :value="$key" :title="$value" />
                @endforeach
            </x-select>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">
            <i class="ti ti-currency-dollar me-2"></i>{{ __('Phương thức thanh toán') }}
        </div>
        <div class="card-body p-2">
            <x-select name="payment_method" id="payment_method" :required="true">
                @foreach ($payment_methods as $key => $value)
                    <x-select-option :value="$key" :title="$value" />
                @endforeach
            </x-select>

            <div id="payment_proof_wrapper" class="mt-3" style="display: none;">
                <label class="control-label">{{ __('Chứng từ thanh toán') }}</label>
                <x-input-image-ckfinder name="payment_proof" showImage="payment_proof" />
            </div>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">
            <i class="ti ti-list me-2"></i>{{ __('Trạng thái thanh toán') }}
        </div>
        <div class="card-body p-2">
            <x-select name="payment_status" id="payment_status">
                @foreach ($payment_status as $key => $value)
                    <x-select-option :value="$key" :title="$value" />
                @endforeach
            </x-select>
        </div>
    </div>
</div>

<script>
    function handleOrderTypeChange() {
        const type = document.getElementById('type').value;
        const designDiv = document.getElementById('design_requirements');
        if (type === 'book_vehicle') {
            if (designDiv) designDiv.style.display = 'none';
        } else {
            if (designDiv) designDiv.style.display = '';
        }
    }
    // Gọi khi trang load để set đúng trạng thái ban đầu
    document.addEventListener('DOMContentLoaded', function() {
        handleOrderTypeChange();
    });
</script>
