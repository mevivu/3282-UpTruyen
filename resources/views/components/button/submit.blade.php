<button type="submit" {{ $attributes->merge([ 'class' => 'btn btn-default-cms']) }}>
    {{ $title }}
    {{ $slot }}
</button>
