<script>
    $(document).ready(function(e) {
        select2LoadData($('#province_id').data('url'), '#province_id');
        select2LoadData($('#ward_id').data('url'), '#ward_id');
    })

    $(document).on('change', 'select[name="province_id"]', function(e) {
        provinceId = $(this).val();
        let url = "{{ route('admin.search.select.ward') }}";
        select2LoadData(url + '?province_id=' + provinceId, '#ward_id');
        $('#ward_id').val(null).trigger('change');
    });
</script>
