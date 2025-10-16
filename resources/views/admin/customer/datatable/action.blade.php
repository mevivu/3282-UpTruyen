<div class="d-flex justify-content-center">
    @if (auth('admin')->user()->hasPermissionTo('deleteCustomer'))
        <x-button.modal-delete class="btn-icon me-2" data-route="{{ route('admin.customer.delete', $id) }}">
            <i class="ti ti-trash"></i>
        </x-button.modal-delete>
    @endif
    <a href="{{ route('admin.customer.edit', $id) }}"><x-button type="button" class="btn-info btn-icon">
            <i class="ti ti-pencil"></i>
        </x-button></a>
</div>
