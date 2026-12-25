@props(['pick'])

<li class="people-row mood-pick">
    <x-poster :title="$pick->title" aria-hidden="true" class="people-row-poster" />
    <h3 class="people-row-name">
        <a href="{{ $pick->title->url() }}">{{ $pick->title->name }}</a>
    </h3>
    <p class="people-row-details">
        <span>{{ $pick->title->year }}</span>
        <span>{{ $pick->title->type === 'tv' ? 'Show' : $pick->title->length() }}</span>
        <span>{{ $pick->title->rating > 0 ? number_format($pick->title->rating, 1) : '' }}</span>
    </p>
    <p class="mood-pick-reason">{{ $pick->reason }}</p>
    <x-save-button :title="$pick->title" class="people-row-save" />
</li>
