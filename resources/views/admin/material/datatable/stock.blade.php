{{ number_format($stock) }}
<br>

@if (isset($stock) && $stock == 0)
    <span class="badge bg-danger blink-badge" style="z-index:2; max-width: 90%; white-space: nowrap;">
        <i class="ti ti-alert-triangle"></i> {{ __('Hết hàng') }}
    </span>
@elseif (isset($stock) && isset($warning_level) && $stock < $warning_level)
    <span class="badge bg-warning blink-badge" style="z-index:2; max-width: 90%; white-space: nowrap;">
        <i class="ti ti-alert-triangle"></i> {{ __('Dưới mức tối thiểu') }}
    </span>
@endif
