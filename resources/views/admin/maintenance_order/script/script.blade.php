<script>
    $(document).ready(function() {
        select2LoadData($('#accountant_id').data('url'), '#accountant_id');
        select2LoadData($('#production_id').data('url'), '#production_id');
        select2LoadData($('#customer_id').data('url'), '#customer_id');

        $('#payment_method').on('change', function() {
            if ($(this).val() === 'bank_transfer') {
                $('#payment_proof_wrapper').show();
            } else {
                $('#payment_proof_wrapper').hide();
            }
        });

        // Khi chọn khách hàng -> load danh sách xe
        $('#customer_id').on('change', function() {
            let customerId = $(this).val();

            if (customerId) {
                $.ajax({
                    url: "{{ route('admin.maintenance_order.get_vehicle_by_customer_id', ':id') }}"
                        .replace(':id', customerId),
                    type: 'GET',
                    success: function(vehicles) {
                        let $vehicleSelect = $('select[name="vehicle_id"]');
                        $vehicleSelect.empty();

                        if (vehicles.length > 0) {
                            $vehicleSelect.append(
                                '<option value="">{{ __('Chọn xe') }}</option>');
                            $.each(vehicles, function(key, vehicle) {
                                $vehicleSelect.append(
                                    `<option value="${vehicle.id}">${vehicle.id} - ${vehicle.name}</option>`
                                );
                            });
                        } else {
                            $vehicleSelect.append(
                                '<option value="">{{ __('Không có xe nào') }}</option>');
                        }

                        $vehicleSelect.trigger('change');
                    },
                    error: function() {
                        alert("Lỗi khi tải danh sách xe");
                    }
                });
            }
        });

        // Khi chọn xe -> load dịch vụ và khởi tạo Select2 cho multiple selection
        $('select[name="vehicle_id"]').on('change', function() {
            let vehicleId = $(this).val();
            let $serviceSelect = $('select[name="service_id[]"]');

            if (vehicleId) {
                $.ajax({
                    url: "{{ route('admin.maintenance_order.get_service_by_vehicle_id_and_type', [':id', 'maintenance']) }}"
                        .replace(':id', vehicleId),
                    type: 'GET',
                    success: function(services) {
                        // Destroy existing Select2 if exists
                        if ($serviceSelect.hasClass('select2-hidden-accessible')) {
                            $serviceSelect.select2('destroy');
                        }

                        $serviceSelect.empty();

                        if (services.length > 0) {
                            $serviceSelect.append(
                                '<option value="">{{ __('Chọn dịch vụ') }}</option>');
                            $.each(services, function(key, service) {
                                $serviceSelect.append(
                                    `<option value="${service.id}">
                                    ${service.name}
                                </option>`
                                );
                            });

                            // Initialize Select2 for multiple selection
                            $serviceSelect.select2({
                                placeholder: "{{ __('Chọn một hoặc nhiều dịch vụ') }}",
                                allowClear: true,
                                width: '100%',
                                closeOnSelect: false, // Không đóng dropdown khi chọn
                                tags: false,
                            });
                        } else {
                            $serviceSelect.append(
                                '<option value="">{{ __('Không có dịch vụ nào') }}</option>'
                            );
                        }
                    }
                });
            } else {
                // Clear service select and destroy Select2 if no vehicle selected
                if ($serviceSelect.hasClass('select2-hidden-accessible')) {
                    $serviceSelect.select2('destroy');
                }
                $serviceSelect.empty().append('<option value="">{{ __('Chọn xe trước') }}</option>');

                // Clear materials container
                $('.maintenance-order-items-container').empty();
                updateMaterialTotal();
            }
        });

        // Xử lý khi chọn/bỏ chọn dịch vụ - cập nhật danh sách materials
        $(document).on('change', 'select[name="service_id[]"]', function() {
            let selectedServiceIds = $(this).val();
            let $container = $('.maintenance-order-items-container');

            // Clear existing materials
            $container.empty();

            if (selectedServiceIds && selectedServiceIds.length > 0) {
                // Call API to get materials for selected services
                $.ajax({
                    url: "{{ route('admin.maintenance_order.get_material_by_service_id', ':serviceIds') }}"
                        .replace(':serviceIds', selectedServiceIds.join(',')),
                    type: 'GET',
                    success: function(materials) {
                        if (materials && materials.length > 0) {
                            // Remove duplicates based on material id
                            let uniqueMaterials = [];
                            let materialIds = new Set();

                            materials.forEach(material => {
                                if (!materialIds.has(material.id)) {
                                    materialIds.add(material.id);
                                    uniqueMaterials.push(material);
                                }
                            });

                            // Sort materials by name for better UX
                            uniqueMaterials.sort((a, b) => a.name.localeCompare(b.name));

                            uniqueMaterials.forEach(material => {
                                let html = createMaterialHTML(material);
                                $container.append(html);
                            });
                        } else {
                            $container.html(
                                '<div class="alert alert-info">{{ __('Các dịch vụ đã chọn không có vật tư') }}</div>'
                            );
                        }

                        // Update total calculation
                        updateMaterialTotal();
                    },
                    error: function() {
                        $container.html(
                            '<div class="alert alert-danger">{{ __('Lỗi khi tải danh sách vật tư') }}</div>'
                        );
                    }
                });
            } else {
                $container.html(
                    '<div class="alert alert-info">{{ __('Chưa chọn dịch vụ nào') }}</div>'
                );
                updateMaterialTotal();
            }
        });

        // Function to create material HTML
        function createMaterialHTML(material) {
            return `
            <div class="material-item mb-3 p-3 border rounded shadow-sm d-flex align-items-start bg-white hover-shadow" data-price="${material.unit_price}" data-material-id="${material.id}">
                <div class="form-check me-3">
                    <input type="checkbox" class="form-check-input material-checkbox mt-2" name="materials[id][]" value="${material.id}">
                </div>
                <img src="{{ asset('${material.avatar}') }}"
                     alt="${material.name}"
                     class="rounded-3 me-3 shadow-sm"
                     style="width:80px;height:80px;object-fit:cover;"
                     onerror="this.src='{{ asset('images/default-material.png') }}';">
                <div class="flex-grow-1">
                    <div class="mb-2">
                        <h5 class="mb-1">${material.name}</h5>
                        <div class="d-flex align-items-center gap-3 flex-wrap">
                            <span class="badge bg-secondary">${material.unit}</span>
                            <span class="unit-price fs-5 text-danger fw-bold">${formatCurrency(material.unit_price)}</span>
                            <span class="badge bg-info">Còn lại: ${material.stock}</span>
                        </div>
                    </div>
                    <div class="material-details mt-3 p-2 border rounded bg-light" style="display:none;">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <input type="number"
                                   class="form-control form-control-sm material-qty"
                                   style="width: 100px; min-width: 80px;"
                                   name="materials[quantity][${material.id}]"
                                   value="1"
                                   step="1">
                            <span class="text-muted">x</span>
                            <span class="unit-price fw-bold">${formatCurrency(material.unit_price)}</span>
                            <span class="text-muted">=</span>
                            <strong class="material-total text-success fs-5">${formatCurrency(material.unit_price)}</strong>
                            <input type="hidden" name="materials[unit_price][${material.id}]" value="${material.unit_price}">
                        </div>
                    </div>
                </div>
            </div>
        `;
        }

        // Format currency helper function
        function formatCurrency(amount) {
            return parseInt(amount).toLocaleString('vi-VN') + ' đ';
        }

        // Handle checkbox change to show/hide quantity input
        $(document).on('change', '.material-checkbox', function() {
            let $item = $(this).closest('.material-item');
            let $details = $item.find('.material-details');

            if ($(this).is(':checked')) {
                $details.slideDown(200);
            } else {
                $details.slideUp(200);
                // Reset quantity to 1 when unchecked
                $item.find('.material-qty').val(1);
                let price = parseFloat($item.data('price')) || 0;
                $item.find('.material-total').text(formatCurrency(price));
            }

            updateMaterialTotal();
        });

        // Handle quantity input changes with validation
        $(document).on('input change', '.material-qty', function() {
            let $item = $(this).closest('.material-item');
            let price = parseFloat($item.data('price')) || 0;
            let maxStock = parseInt($(this).attr('max')) || 999999;
            let qty = parseInt($(this).val()) || 1;

            // Validate quantity
            if (qty < 1) {
                qty = 1;
                $(this).val(1);
            } else if (qty > maxStock) {
                qty = maxStock;
                $(this).val(maxStock);
                alert(`Số lượng không thể vượt quá ${maxStock} (số lượng tồn kho)`);
            }

            let total = price * qty;
            $item.find('.material-total').text(formatCurrency(total));
            updateMaterialTotal();
        });

        // Prevent non-numeric input in quantity fields
        $(document).on('keypress', '.material-qty', function(e) {
            // Allow: backspace, delete, tab, escape, enter
            if ($.inArray(e.keyCode, [46, 8, 9, 27, 13]) !== -1 ||
                // Allow: Ctrl+A, Command+A
                (e.keyCode === 65 && (e.ctrlKey === true || e.metaKey === true)) ||
                // Allow: home, end, left, right, down, up
                (e.keyCode >= 35 && e.keyCode <= 40)) {
                return;
            }
            // Ensure that it is a number and stop the keypress
            if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode >
                    105)) {
                e.preventDefault();
            }
        });

        // Handle total_labor_amount input changes
        $(document).on('input change', '#total_labor_amount', function() {
            updateTotalAmount();
        });

        // Calculate and update total material amount
        function updateMaterialTotal() {
            let materialTotal = 0;

            $('.material-item').each(function() {
                let $checkbox = $(this).find('.material-checkbox');
                if ($checkbox.is(':checked')) {
                    let price = parseFloat($(this).data('price')) || 0;
                    let qty = parseInt($(this).find('.material-qty').val()) || 1;
                    materialTotal += (price * qty);
                }
            });

            // Update or create total display
            let $totalDisplay = $('#materials-total');
            if ($totalDisplay.length === 0) {
                $('.maintenance-order-items-container').append(
                    '<div id="materials-total" class="mt-3 p-3 bg-light rounded border"></div>'
                );
                $totalDisplay = $('#materials-total');
            }

            $totalDisplay.html(`
            <div class="d-flex justify-content-between align-items-center">
                <span class="fw-bold text-primary">Tổng tiền vật tư:</span>
                <span class="fw-bold fs-4 text-success">${formatCurrency(materialTotal)}</span>
            </div>
        `);

            // Update hidden input for form submission
            let $hiddenInput = $('#total_material_amount');
            if ($hiddenInput.length === 0) {
                $('form').append(
                    '<input type="hidden" id="total_material_amount" name="total_material_amount" value="0">'
                );
                $hiddenInput = $('#total_material_amount');
            }
            $hiddenInput.val(materialTotal);

            // Update total amount
            updateTotalAmount();

            // Trigger custom event for other parts of the application
            $(document).trigger('materialTotalUpdated', [materialTotal]);
        }

        // Calculate and update total amount (labor + material)
        function updateTotalAmount() {
            let laborAmount = parseFloat($('#total_labor_amount').val()) || 0;
            let materialAmount = parseFloat($('#total_material_amount').val()) || 0;
            let totalAmount = laborAmount + materialAmount;

            $('#total_amount').val(totalAmount);
        }

        // Initialize total display
        updateMaterialTotal();
    });
</script>
