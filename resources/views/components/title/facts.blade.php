@props(['title'])

<dl {{ $attributes->class('self-start') }}>
    <x-title.rating :rating="$title->rating" />

    @if ($title->year)
        <x-title.fact label="Year">{{ $title->year }}</x-title.fact>
    @endif

    @if ($title->length())
        <x-title.fact label="Length">{{ $title->length() }}</x-title.fact>
    @endif

    @if ($title->genres)
        <x-title.fact label="Genres">{{ implode(', ', $title->genres) }}</x-title.fact>
    @endif
</dl>
