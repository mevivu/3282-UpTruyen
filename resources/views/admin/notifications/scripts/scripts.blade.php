<script>
    $(document).ready(function() {
        function loadEmployeeSelect2() {
            //trigger null

            let role = $('.notification-role').val();
            let url = $('#employee_id').data('url');

            // Add query parameters
            let params = [];
            if (role) {
                params.push('role=' + role);
            }

            // Append parameters to URL
            if (params.length > 0) {
                url += '?' + params.join('&');
            }
            $('#employee_id').val(null).trigger('change');
            select2LoadData(url, '#employee_id');
        }

        function loadCustomerSelect2() {
            let role = $('.notification-role').val();
            let url = $('#customer_id').data('url');

            // Add query parameters
            let params = [];
            if (role) {
                params.push('role=' + role);
            }

            // Append parameters to URL
            if (params.length > 0) {
                url += '?' + params.join('&');
            }

            $('#customer_id').val(null).trigger('change');
            select2LoadData(url, '#customer_id');
        }

        function toggleTargetSelects() {
            const role = $('.notification-role').val();

            // Ẩn tất cả trước
            $('#notification-customer-select').hide();
            $('#notification-employee-select').hide();

            if (role == 'customer') {
                $('#notification-customer-select').show();
                loadCustomerSelect2();
            } else if (role) {
                $('#notification-employee-select').show();
                loadEmployeeSelect2();
            }
        }

        // Lắng nghe thay đổi
        $('.notification-role').change(function() {
            toggleTargetSelects();
        });

        // Gọi lần đầu khi trang vừa load
        toggleTargetSelects();
    });
</script>
