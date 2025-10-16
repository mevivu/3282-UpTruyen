<div class="review_rating">
    @for ($i = 1; $i <= $rating; $i++)
        <span class="star">⭐</span>
    @endfor
    @for ($i = 5; $i > $rating; $i--)
        <span class="star">☆</span>
    @endfor
</div>
