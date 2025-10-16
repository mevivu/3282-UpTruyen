<div class="col-12 col-md-3">
    <div class="card mb-3">
        <div class="card-header">
            <i class="ti ti-playstation-circle"></i>
            <span class="ms-2">{{ __('action') }}</span>
        </div>
        <div class="card-body d-flex flex-column align-items-start gap-2 p-2">
            <x-button.submit class="w-100" :title="__('Cập nhật')" />
            <x-button.modal-delete class="w-100"
                data-route="{{ route('admin.material_transaction.delete', $instance->id) }}" :title="__('Xóa')" />
            <a href="{{ route('admin.material_transaction.create') }}" class="btn btn-success w-100">
                🗃️ {{ __('add') }}
            </a>
        </div>
    </div>
    @if (isSuperAdmin())
        <div class="card mb-3">
            <div class="card-header">
                <i class="ti ti-list me-2"></i>{{ __('Trạng thái đơn hàng') }}
            </div>
            <div class="card-body p-2">
                <x-select name="status" id="status">
                    @foreach ($statuses as $key => $value)
                        <x-select-option :option="$instance->status" :value="$key" :title="$value" />
                    @endforeach
                </x-select>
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
                    @foreach ($statuses as $key => $value)
                        <x-select-option :option="$instance->status" :value="$key" :title="$value" />
                    @endforeach
                </x-select>
            @else
                <x-select name="status" id="status">
                    @foreach ($statuses as $key => $value)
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
            <x-select name="payment_method" id="payment_method" :required="true">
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
</div>
