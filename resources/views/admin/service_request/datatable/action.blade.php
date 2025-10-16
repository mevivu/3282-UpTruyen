<div class="d-flex justify-content-center">
    <x-button.modal-delete class="btn-icon me-2" data-route="{{ route('admin.service_request.delete', $id) }}">
        <i class="ti ti-trash"></i>
    </x-button.modal-delete>
    <a href="{{ route('admin.service_request.edit', $id) }}"><x-button type="button" class="btn-info btn-icon me-2">
            <i class="ti ti-pencil"></i>
        </x-button></a>
    @if ($status === 'pending')
        @if ($type === 'repair')
            <a href="{{ route('admin.repair_order.createByServiceRequest', $id) }}"><x-button type="button"
                    class="btn-info">
                    Lên đơn
                </x-button></a>
        @elseif ($type === 'warranty')
            <a href="{{ route('admin.warranty_order.createByServiceRequest', $id) }}"><x-button type="button"
                    class="btn-info">
                    Lên đơn
                </x-button></a>
        @else
            <a href="{{ route('admin.maintenance_order.createByServiceRequest', $id) }}"><x-button type="button"
                    class="btn-info">
                    Lên đơn
                </x-button></a>
        @endif
    @endif
</div>
