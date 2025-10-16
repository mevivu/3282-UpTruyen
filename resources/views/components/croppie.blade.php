<input hidden type="text" id="base64-{{ $name }}" name="{{ $name }}" />

<div class="containerCroppieUpload text-center" id="croppie-result-{{ $name }}">
    @if (isset($src) && $src != null)
        <img src="{{ $src }}" class="imageCroppieUpload" />
    @else
        <img src="{{ asset('public/admin/assets/images/noimage.jpg') }}" class="imageCroppieUpload" />
    @endif
</div>

<div class="text-center mt-2"><button type="button" class="btn btn-default textCroppieUpload" data-bs-toggle="modal"
        data-bs-target="#croppie-{{ $name }}-modal">Upload Ảnh</button></div>

<div class="modal fade" id="croppie-{{ $name }}-modal" tabindex="-1" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cắt ảnh</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <center><label class="btn chooseCroppieFile mb-2" for="upload-croppie-{{ $name }}">Chọn
                        Ảnh</label>
                </center>

                <input type="file" class="croppieFile" id="upload-croppie-{{ $name }}" accept="image/*"
                    style="display: none;">


                <div id="croppie-container-{{ $name }}"></div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                <button id="crop-button-{{ $name }}" type="button" class="btn btn-default-cms">Cắt & Chọn
                    Ảnh</button>
            </div>
        </div>
    </div>
</div>

<script>
    // Khởi tạo Croppie
    var croppieInstance{{ $name }} = new Croppie(document.getElementById(
        'croppie-container-{{ $name }}'), {
        viewport: {
            width: {{ $width }},
            height: {{ $height }},
            type: 'square'
        }, // Khung cắt hình vuông
        boundary: {
            width: {{ $width + 100 }},
            height: {{ $height + 100 }}
        }, // Kích thước vùng chứa
        showZoomer: true, // Hiển thị thanh zoom
    });
    croppieInstance{{ $name }}.bind({
        url: '{{ asset('public/admin/assets/images/nopicture.jpg') }}',
    });

    // Xử lý khi người dùng tải ảnh lên
    document.getElementById('upload-croppie-{{ $name }}').addEventListener('change', function() {
        if (this.files && this.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                croppieInstance{{ $name }}.bind({
                    url: e.target.result
                }).then(function() {
                    console.log("Đã load ảnh vào Croppie.");
                });
            }
            reader.readAsDataURL(this.files[0]);
        }
    });


    // Xử lý khi nhấn nút "Cắt ảnh"
    document.getElementById('crop-button-{{ $name }}').addEventListener('click', function() {
        croppieInstance{{ $name }}.result({
            type: 'base64', // Xuất ảnh dưới dạng base64
            format: 'jpeg', // Định dạng ảnh là jpeg (JPG)
            quality: 1, // Chất lượng ảnh cao nhất (0.1 đến 1)
            size: {
                width: {{ $width * 2 }}, // Gấp đôi chiều rộng đầu ra
                height: {{ $height * 2 }} // Gấp đôi chiều cao đầu ra
            }
        }).then(function(base64) {
            // Hiển thị ảnh kết quả
            $('#croppie-{{ $name }}-modal').modal('toggle');
            document.getElementById('croppie-result-{{ $name }}').innerHTML =
                '<img class="imageCroppieUpload" src="' + base64 + '" />';
            $('#base64-{{ $name }}').val(base64);
        });
    });
</script>
