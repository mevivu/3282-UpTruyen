<div class="d-flex justify-content-center">
    <x-button.modal-delete class="btn-icon me-2" data-route="{{ route('admin.employee.delete', $id) }}">
        <i class="ti ti-trash"></i>
    </x-button.modal-delete>
    <a class="me-2" href="{{ route('admin.employee.edit', $id) }}"><x-button type="button" class="btn-info btn-icon">
            <i class="ti ti-pencil"></i>
        </x-button></a>
    <a class="btn btn-info btn-icon" target="_blank" href="{{ route('admin.employee.appraisal', $id) }}">
        <i class="ti ti-clipboard-list"></i>
    </a>
</div>
