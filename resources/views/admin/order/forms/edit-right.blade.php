<div class="col-12 col-md-3">
    <div class="card mb-3">
        <div class="card-header">
            <i class="ti ti-playstation-circle"></i>
            <span class="ms-2">{{ __('Đăng') }}</span>
        </div>
        <div class="card-body d-flex flex-column align-items-start gap-2 p-2">
            <x-button.submit class="w-100" :title="__('Cập nhật')" />
            <x-button.modal-delete class="w-100" data-route="{{ route('admin.order.delete', $instance->id) }}"
                :title="__('Xóa')" />
            @if (auth('admin')->user()->hasPermissionTo('createOrderTask'))
                <button type="button" class="btn btn-success w-100" data-bs-toggle="modal"
                    data-bs-target="#assignOrderModal">
                    🗃️ {{ __('Phân công') }}
                </button>
            @endif
        </div>
    </div>
    @if (isEmployee() && in_array($instance->status, ['pending', 'rejected']))
        <div class="card mb-3">
            <div class="card-header">
                <i class="ti ti-refresh me-2"></i>{{ __('Gửi yêu cầu') }}
            </div>
            <div class="card-body p-2">
                <a href="{{ route('admin.order.sendRequest', $instance->id) }}" class="btn btn-primary w-100">
                    <i class="ti ti-send me-2"></i>{{ __('Gửi yêu cầu') }}
                </a>
            </div>
        </div>
    @endif
    <div class="card mb-3">
        <div class="card-header">
            <i class="ti ti-list me-2"></i>{{ __('Trạng thái đơn hàng') }}
        </div>
        <div class="card-body p-2">
            @if (isEmployee())
                <x-select name="status" id="status" disabled>
                    @foreach ($order_statuses as $key => $value)
                        <x-select-option :option="$instance->status" :value="$key" :title="$value" />
                    @endforeach
                </x-select>
            @else
                <x-select name="status" id="status">
                    @foreach ($order_statuses as $key => $value)
                        <x-select-option :option="$instance->status" :value="$key" :title="$value" />
                    @endforeach
                </x-select>
            @endif
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">
            <i class="ti ti-currency-dollar me-2"></i>{{ __('Phương thức thanh toán') }}
        </div>
        <div class="card-body p-2">
            <x-select disabled name="payment_method" id="payment_method" :required="true">
                @foreach ($payment_methods as $key => $value)
                    <x-select-option :option="$instance->payment_method" :value="$key" :title="$value" />
                @endforeach
            </x-select>

            <div id="payment_proof_wrapper" class="mt-3"
                style="{{ $instance->payment_method === 'bank_transfer' ? '' : 'display: none' }}">
                <label class="control-label">{{ __('Chứng từ thanh toán') }}</label>
                <x-input-image-ckfinder name="payment_proof" showImage="payment_proof" :value="$instance->payment_proof" />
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
                    <x-select-option :option="$instance->payment_status" :value="$key" :title="$value" />
                @endforeach
            </x-select>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">
            <i class="ti ti-file-text me-2"></i>{{ __('Lý do từ chối') }}
        </div>
        <div class="card-body p-2">
            <textarea {{ isEmployee() ? 'disabled' : '' }} name="rejection_reason" class="form-control" rows="3"
                placeholder="{{ __('Nhập lý do từ chối...') }}">{{ $instance->rejection_reason }}</textarea>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">
            <i class="ti ti-currency me-2"></i>{{ __('Tổng đơn') }}
        </div>
        <div class="card-body p-2">
            <x-input readonly :value="format_price($instance->total_amount)" />
        </div>
    </div>
</div>
