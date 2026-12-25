@props(['title', 'person'])

@php
    $character = collect($title->cast)->firstWhere('id', $person->id)?->character;
@endphp

<li class="people-row people-credit">
    <x-poster :title="$title" aria-hidden="true" class="people-row-poster" />
    <h3 class="people-row-name">
        <a href="{{ $title->url() }}">{{ $title->name }}</a>
    </h3>
    <p class="people-row-details">
        <span>{{ $title->year ?? 'No date' }}</span>
        <span>{{ $title->type === 'tv' ? 'Show' : $title->length() }}</span>
        <span>{{ $character }}</span>
    </p>
    <x-save-button :title="$title" class="people-row-save" />
</li>
