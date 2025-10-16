<div class="d-flex justify-content-center">
    <x-button.modal-delete class="btn-icon me-2" data-route="{{ route('admin.customer_category.delete', $id) }}">
        <i class="ti ti-trash"></i>
    </x-button.modal-delete>
    <a href="{{ route('admin.customer_category.edit', $id) }}"><x-button type="button" class="btn-info btn-icon">
            <i class="ti ti-pencil"></i>
        </x-button></a>
</div>
