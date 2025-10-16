<script type="text/javascript" src="{{ asset('public/libs/ckfinder/ckfinder.js') }}"></script>
<script>
    CKFinder.config({
        connectorPath: @json(route('admin.ckfinder.connector'))
    });
</script>

<script>
    function openCKFinder() {
        CKFinder.popup({
            basePath: '{{ url('/ckfinder-custom') }}',
        });
    }
</script>
