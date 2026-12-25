@props(['title'])

<div data-shared="{{ $title->url() }}" {{ $attributes->class('relative aspect-2/3 overflow-hidden rounded-control bg-raised') }}>
    @if ($title->poster)
        <img src="{{ $title->poster }}" alt="{{ $title->name }}" loading="lazy" class="size-full object-cover">
    @else
        <x-poster.artwork :title="$title" />
    @endif
</div>
