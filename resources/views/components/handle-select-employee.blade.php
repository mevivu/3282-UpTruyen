<x-select class="select2-bs5-ajax" :data-url="route('admin.search.select.employeeOrder')" id="employee_select">
    @isset($instance)
        <x-select-option :value="$instance->{$fieldName} ?? ''" :title="$instance->employee->full_name ?? ''" />
    @endisset
</x-select>
<div class="mt-3 info-person-box card shadow-sm">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-4 text-center mb-3 mb-md-0">
                <img id="employee_avatar"
                    src="{{ $instance->employee->employee_avatar ?? asset('admin/assets/images/noavatar.jpg') }}"
                    class="img-thumbnail rounded-circle w-75" alt="employee Avatar" />
            </div>
            <div class="col-md-8">
                <div class="mb-2">
                    <strong class="text-primary"><i class="ti ti-user me-2"></i>Họ tên:
                    </strong>
                    <span id="employee_name_span" class="text-dark">{{ $instance->employee->full_name ?? '' }}</span>
                </div>
                <div class="mb-2">
                    <strong class="text-primary"><i class="ti ti-phone me-2"></i>Số điện
                        thoại: </strong>
                    <span id="employee_phone_span"
                        class="text-dark">{{ $instance->employee->employee_phone ?? '' }}</span>
                </div>
                <div class="mb-2">
                    <strong class="text-primary"><i class="ti ti-mail me-2"></i>Email:
                    </strong>
                    <span id="employee_email_span"
                        class="text-dark text-break">{{ $instance->employee->employee_email ?? '' }}</span>
                </div>
                <div>
                    <strong class="text-primary"><i class="ti ti-map-pin me-2"></i>Địa chỉ:
                    </strong>
                    <span id="employee_address_span"
                        class="text-dark">{{ $instance->employee->employee_address ?? '' }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

@push('custom-js')
    <script>
        $("#employee_select").change(function() {
            const selectedValue = this.value;

            if (!selectedValue) {
                return;
            }

            const employeeData = JSON.parse(selectedValue);

            $('#employee_name_span').text(employeeData.order_employee_name || '');
            $('#employee_phone_span').text(employeeData.order_employee_phone || '');
            $('#employee_email_span').text(employeeData.order_employee_email || '');
            $('#employee_address_span').text(employeeData.order_employee_address || '');
            $('#employee_avatar').attr('src',
                employeeData.order_employee_avatar || '');

            $('#to_employee').val(employeeData.order_employee || '');
        });
    </script>
@endpush
