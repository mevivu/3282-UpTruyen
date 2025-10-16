<script>
    $(document).ready(function(e) {
        select2LoadData($('#brand_id').data('url'), '#brand_id');
        select2LoadData($('#vehicle_type_id').data('url'), '#vehicle_type_id');
        select2LoadData($('#customer_id').data('url'), '#customer_id');
    });
</script>
