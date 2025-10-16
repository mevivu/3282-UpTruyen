@if (isset($customer))
    <div>
        <div class="fw-bold text-primary fs-4">
            {{ $customer['customer_lastname'] . ' ' . $customer['customer_firstname'] }}</div>
        @if (isset($customer['customer_phone']))
            <div class="text-info">
                <span id="phone-{{ $customer['id'] ?? '' }}"
                    class="fw-medium text-success">{{ $customer['customer_phone'] }}</span>
                <button type="button" class="btn btn-sm btn-outline-success ms-1"
                    onclick="copyToClipboard('phone-{{ $customer['id'] ?? '' }}')" title="Copy số điện thoại">
                    <i class="ti ti-copy"></i>
                </button>
            </div>
        @endif
        @if (isset($customer['customer_email']))
            <div class="text-info">
                <span id="email-{{ $customer['id'] ?? '' }}"
                    class="fw-medium text-warning">{{ $customer['customer_email'] }}</span>
                <button type="button" class="btn btn-sm btn-outline-warning ms-1"
                    onclick="copyToClipboard('email-{{ $customer['id'] ?? '' }}')" title="Copy email">
                    <i class="ti ti-copy"></i>
                </button>
            </div>
        @endif
    </div>
@endif
