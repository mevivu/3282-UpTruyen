@props(['value' => 0])

@php
    $displayValue = is_numeric($value) ? max(0, min(100, $value)) : 0;
@endphp

<div class="input-group">
    <input type="number" {{ $attributes->class(['form-control'])->merge(['value' => $displayValue]) }} step="0.01"
        {{-- Allows for decimal percentages if needed --}} min="0" max="100">
    <span class="input-group-text">%</span>
</div>

@once
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('input[type="number"][min="0"][max="100"]').forEach(function(input) {
                input.addEventListener('change', function() {
                    let val = parseFloat(this.value);
                    if (isNaN(val) || val < 0) {
                        this.value = 0;
                    } else if (val > 100) {
                        this.value = 100;
                    }
                });
            });
        });
    </script>
@endonce
