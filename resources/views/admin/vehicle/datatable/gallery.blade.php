<div class="container">
    <div class="swiper mySwiper">
        <div class="swiper-wrapper">
            @foreach ($gallery as $image)
                <div class="swiper-slide" style="background-image:url({{ asset($image) }})" onclick="showFullImageFromBackground(this)" ></div>
            @endforeach
        </div>
    </div>
</div>

<script>
    var swiper = new Swiper(".mySwiper", {
        effect: "cards",
        grabCursor: true,
    });
</script>
