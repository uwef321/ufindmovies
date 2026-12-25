@props(['person'])

<div {{ $attributes->class('relative aspect-4/5 overflow-hidden rounded-control bg-raised') }}>
    @if ($person->photo)
        <img src="{{ $person->photo }}" alt="{{ $person->name }}" loading="lazy" class="size-full object-cover">
    @else
        <x-portrait.artwork :person="$person" />
    @endif
</div>
