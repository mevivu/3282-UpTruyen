@if ($is_production_done)
    <span class="badge bg-success">{{ __('Đã xử lý') }}</span>
@else
    <span class="badge bg-danger">{{ __('Chưa xử lý') }}</span>
@endif
