<div class="list-group-item">
    <div class="row align-items-center">
        <div class="col-auto">
            <img class="avatar" src="{{ asset($material->avatar) }}" alt="">
        </div>
        <div class="col text-truncate d-flex justify-content-between">
            <div class="">
                <span class="material-name">{{ $material->name }}</span>
                <small>
                    ({{ format_price($material->unit_price) }})
                </small>
            </div>
            <x-button type="button" class="add-material btn-sm btn-outline-primary" :data-material-id="$material->id">
                <i class="ti ti-plus"></i>
                {{ __('Thêm') }}
            </x-button>
        </div>
    </div>
</div>
