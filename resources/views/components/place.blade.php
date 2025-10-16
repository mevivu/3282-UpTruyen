<div class="input-group mb-2">
    <input value="{{ isset($value) ? $value : '' }}" id="text_{{ $name }}" name="{{ $name }}" readonly
        type="text" class="form-control" placeholder="Nhập địa điểm" {{ isset($required) ? 'required' : '' }}>
    <button class="btn" type="button" data-bs-toggle="modal" data-bs-target="#place_{{ $name }}_modal">Chọn địa
        điểm</button>
</div>

<input hidden type="text" value="{{ isset($lat) ? $lat : '' }}" id="{{ $name }}_latitude"
    name="{{ $name }}_latitude" />
<input hidden type="text" value="{{ isset($long) ? $long : '' }}" id="{{ $name }}_longitude"
    name="{{ $name }}_longitude" />

<!-- Modal Place Location -->
<div class="modal fade" id="place_{{ $name }}_modal" tabindex="-1" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Chọn địa điểm</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input class="form-control mb-3" id="autocomplete_{{ $name }}" type="text"
                    placeholder="Nhập địa điểm">
                <p id="result_{{ $name }}"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                <button id="place_button_{{ $name }}" type="button" class="btn btn-default-cms">Chọn địa
                    điểm</button>
            </div>
        </div>
    </div>
</div>

<script>
    let autocomplete_{{ $name }};
    let place_{{ $name }};

    autocomplete_{{ $name }} = new google.maps.places.Autocomplete(document.getElementById(
        'autocomplete_{{ $name }}'));
    // Reset place when user types something new
    document.getElementById('autocomplete_{{ $name }}').addEventListener('input', function() {
        place_{{ $name }} = null; // Reset place to null when the user types a new location
    });
    // Listen for the event fired when the user selects a prediction and retrieve
    // more details for that place.
    autocomplete_{{ $name }}.addListener('place_changed', function() {
        place_{{ $name }} = autocomplete_{{ $name }}.getPlace();
    });

    document.getElementById('place_button_{{ $name }}').addEventListener('click', function() {
        var diachi = document.getElementById('autocomplete_{{ $name }}').value;
        if (!diachi) { // Kiểm tra nếu giá trị rỗng
            document.getElementById('result_{{ $name }}').innerHTML =
                '<div class="alert alert-danger" role="alert">Vui lòng nhập một địa điểm.</div>';
            return; // Ngăn không cho tiếp tục xử lý
        }
        if (place_{{ $name }} && place_{{ $name }}.geometry) {
            const lat = place_{{ $name }}.geometry.location.lat();
            const lng = place_{{ $name }}.geometry.location.lng();
            //document.getElementById('result-{{ $name }}').innerHTML = `Latitude: ${lat}, Longitude: ${lng}`;

            document.getElementById('{{ $name }}_latitude').value = lat;
            document.getElementById('{{ $name }}_longitude').value = lng;
            document.getElementById('text_{{ $name }}').value = diachi;
            document.getElementById('autocomplete_{{ $name }}').value = "";
            $('#place_{{ $name }}_modal').modal('toggle');
        } else {
            document.getElementById('result_{{ $name }}').innerHTML =
                '<div class="alert alert-danger" role="alert">Địa điểm không hợp lệ. Vui lòng chọn từ các tùy chọn đề xuất.</div>';
        }
    });
</script>
