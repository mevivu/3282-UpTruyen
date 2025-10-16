<div class="col-12 col-md-3">
    <div class="card mb-3">
        <div class="card-header">
            <i class="ti ti-playstation-circle"></i>
            <span class="ms-2">{{ __('action') }}</span>
        </div>
        <div class="card-body d-flex flex-column align-items-start gap-2 p-2">
            <x-button.submit class="w-100" :title="__('Cập nhật')" />
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">
            <i class="ti ti-list me-2"></i>{{ __('Trạng thái công việc') }}
        </div>
        <div class="card-body p-2">
            @if ($instance->status == 'completed')
                <x-select name="status" id="status" disabled>
                    @foreach ($status as $key => $value)
                        <x-select-option :option="$instance->status" :value="$key" :title="$value" />
                    @endforeach
                </x-select>
            @else
                <x-select name="status" id="status">
                    @foreach ($status as $key => $value)
                        <x-select-option :option="$instance->status" :value="$key" :title="$value" />
                    @endforeach
                </x-select>
            @endif
        </div>
    </div>
</div>
