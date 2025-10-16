<script>
    function searchMaterial(keyword, elmRender) {
        $.ajax({
            type: "GET",
            url: "{{ route('admin.search.render_material') }}",
            data: {
                key: keyword
            },
            success: function(response) {
                $(elmRender).html(response);
            },
            error: function(response) {
                handleAjaxError(response);
            }
        })
    }

    function addMaterial(payload) {
        var url = "{{ route('admin.material_transaction.add_material') }}";
        closeModal('#modalAddMaterial');
        $.ajax({
            type: "GET",
            url: url,
            data: payload,
            success: function(response) {
                $('#tableMaterial tbody').prepend(response.data);
                $('#tableMaterial tbody tr.no-material').hide();
                reloadTotal();
            },
            error: function(response) {
                handleAjaxError(response);
            }
        })
    }

    function closeModal(modal) {
        $(modal).find('.btn-close').trigger('click');
    }

    function checkAddMaterial(materialId, materialVariationId = null) {
        var elm = '#tableMaterial tbody tr.item-material' + '.material-' + materialId;
        if (materialVariationId) {
            elm += '.material-variation-' + materialVariationId;
        }
        if ($(elm).length > 0) {
            return true;
        }
        return false;
    }

    function reloadTotal() {
        var url = "{{ route('admin.material_transaction.calculate_total_before_save') }}";
        $.ajax({
            type: "GET",
            url: url,
            data: $('#formMaterialTransaction').serialize(),
            success: function(response) {
                $("#tableTotalMaterial").replaceWith(response.data);
            },
            error: function(response) {
                handleAjaxError(response);
            }
        })
    }

    function deleteItem(id, elm) {
        var url = "{{ route('admin.material_transaction.delete_item_material') }}";
        $.ajax({
            type: "DELETE",
            url: url + '/' + id,
            data: {
                _token: token
            },
            success: function(response) {
                removeElmItem(elm);
            },
            error: function(response) {
                handleAjaxError(response);
            }
        })
    }

    function removeElmItem(elm) {
        $(elm).parents('.item-material').remove();
        if ($('#tableMaterial tbody tr.item-material').length == 0) {
            $('#tableMaterial tbody tr.no-material').show();
        }
    }
    $(document).on('click', '.remove-item-material', function(e) {
        var id = $(this).data('id'),
            that = this;
        Swal.fire({
            title: "Bạn có chắc chắn muốn thực hiện?",
            icon: "info",
            showCancelButton: true,
            confirmButtonColor: "#1c5639",
            cancelButtonColor: "#d33",
            confirmButtonText: '<i class="ti ti-check"></i> Xác nhận',
            cancelButtonText: '<i class="ti ti-x"></i> Quay lại',
        }).then((result) => {
            if (result.isConfirmed) {
                if (id) {
                    deleteItem(id, that);
                } else {
                    removeElmItem(that)
                }
                reloadTotal();
            }
        });
    })
    $(document).ready(function(e) {
        $('#payment_method').on('change', function() {
            if ($(this).val() === 'bank_transfer') {
                $('#payment_proof_wrapper').show();
            } else {
                $('#payment_proof_wrapper').hide();
            }
        });
        searchMaterial('', '#showSearchResultMaterial');
        $("#inputSearchMaterial").keyup($.debounce(500, function(e) {
            searchMaterial($(this).val(), '#showSearchResultMaterial');
        }));
    });
    $(document).on('click', '.add-material', function(e) {
        var that = $(this),
            materialId = that.data('material-id');
        if (checkAddMaterial(materialId)) {
            showToastify('warning', 'Cảnh báo',
                'Vật tư này đã được thêm',
                2000
            );
            return;
        }
        addMaterial({
            material_id: materialId
        });
    })

    $(document).on('change', 'input[name="material_transaction_detail[quantity][]"]', $.debounce(300, function(e) {
        var unitPrice = $(this).parents('.item-material').find('td.unit-price').text();
        unitPrice = unitPrice.replace(/[$,]/g, '');
        unitPrice = parseFloat(unitPrice);
        unitPrice = unitPrice * $(this).val();
        $(this).parents('.item-material').find('td.total-price').text(formatPrice(unitPrice));
        reloadTotal();
    }))

    $(document).on('change', '#type', function(e) {
        var type = $(this).val();

        if (type == 'import') {
            $('#supplier-section').show();

            // bật required cho parsley
            $('#supplier_id').attr('required', true)
                .attr('data-parsley-required-message', 'Vui lòng chọn nhà cung cấp')
                .parsley().reset();

        } else {
            $('#supplier-section').hide();

            // bỏ required khi không phải import
            $('#supplier_id').removeAttr('required')
                .removeAttr('data-parsley-required-message')
                .val(null)
                .parsley().reset();
        }
    });

    $(document).ready(function(e) {
        $('#type').change();
    })
</script>
