@props(['title'])

@if ($title->rating > 0)
    <span {{ $attributes }}><span class="sr-only">Rated </span>{{ number_format($title->rating, 1) }}<span class="rating-scale">/10</span></span>
@endif
