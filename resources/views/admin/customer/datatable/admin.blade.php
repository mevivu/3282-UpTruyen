@if (isset($admin))
    <div>
        <div class="fw-bold text-primary fs-4">
            {{ $admin['lastname'] . ' ' . $admin['firstname'] }}</div>
        @if (isset($admin['phone']))
            <div class="text-info">
                <span id="phone-{{ $admin['id'] ?? '' }}" class="fw-medium text-info">{{ $admin['phone'] }}</span>
                <button type="button" class="btn btn-sm btn-outline-info ms-1"
                    onclick="copyToClipboard('phone-{{ $admin['id'] ?? '' }}')" title="Copy số điện thoại">
                    <i class="ti ti-copy"></i>
                </button>
            </div>
        @endif
        @if (isset($admin['email']))
            <div class="text-info">
                <span id="email-{{ $admin['id'] ?? '' }}" class="fw-medium text-secondary">{{ $admin['email'] }}</span>
                <button type="button" class="btn btn-sm btn-outline-secondary ms-1"
                    onclick="copyToClipboard('email-{{ $admin['id'] ?? '' }}')" title="Copy email">
                    <i class="ti ti-copy"></i>
                </button>
            </div>
        @endif
    </div>
@else
    <strong class="text-danger">{{ __('Chưa phân bổ') }}</strong>
@endif
