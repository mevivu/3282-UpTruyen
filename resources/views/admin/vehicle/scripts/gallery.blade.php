<script>
    function showFullImageFromBackground(element) {
        const modal = document.getElementById('image-modal');
        const fullImage = modal.querySelector('img');

        // Lấy URL trong background-image: url("...") => chỉ lấy phần trong dấu ngoặc
        const bgImage = window.getComputedStyle(element).backgroundImage;
        const imageUrl = bgImage.slice(5, -2); // Loại bỏ 'url("...' và '")'

        fullImage.src = imageUrl;
        modal.style.display = 'flex';
    }

    function hideFullImage() {
        document.getElementById('image-modal').style.display = 'none';
    }

    document.addEventListener('DOMContentLoaded', () => {
        // Đóng modal khi click vào nền
        document.getElementById('image-modal').addEventListener('click', hideFullImage);

        // Gán sự kiện click cho từng slide
        document.querySelectorAll('.swiper-slide').forEach(slide => {
            slide.addEventListener('click', function() {
                showFullImageFromBackground(this);
            });
        });
    });
</script>
