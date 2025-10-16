<script>
    $(document).ready(function() {
        $('#payment_method').on('change', function() {
            if ($(this).val() === 'bank_transfer') {
                $('#payment_proof_wrapper').show();
            } else {
                $('#payment_proof_wrapper').hide();
            }
        });
        select2LoadData($('#admin_id').data('url'), '#admin_id');
        select2LoadData($('#customer_id').data('url'), '#customer_id');
        $('#vehicle_id').select2({
            theme: 'bootstrap-5'
        });

        // Load vehicle boxes when vehicle changes
        $('#vehicle_id').on('change', function() {
            const vehicleId = $(this).val();
            const $wrapper = $('#vehicle_boxes_wrapper');
            const $container = $('#vehicle_boxes_container');
            $container.empty();

            if (!vehicleId) {
                $wrapper.hide();
                return;
            }

            $.ajax({
                url: "{{ route('admin.order.get_vehicle_boxes_by_vehicle_id', ':id') }}"
                    .replace(':id', vehicleId),
                type: 'GET',
                success: function(boxes) {
                    if (boxes && boxes.length) {
                        boxes.forEach(function(box) {
                            const html = `
                                <div class="col-md-6">
                                    <div class="form-check border rounded p-2 h-100">
                                        <input class="form-check-input" type="checkbox" name="vehicle_box_id[]" value="${box.id}" id="vehicle_box_${box.id}">
                                        <label class="form-check-label" for="vehicle_box_${box.id}">
                                            <strong class="text-primary">${box.name}</strong>
                                            ${box.price ? `<span class="text-success"> - ${new Intl.NumberFormat('vi-VN').format(box.price)}₫</span>` : ''}
                                            ${box.description ? `<div class="small text-muted">- ${box.description}</div>` : ''}
                                        </label>
                                    </div>
                                </div>
                            `;
                            $container.append(html);
                        });
                        $wrapper.show();
                    } else {
                        $wrapper.hide();
                    }
                },
                error: function() {
                    $wrapper.hide();
                }
            });
        });
    });
</script>
