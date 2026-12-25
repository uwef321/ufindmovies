@props(['title'])

<li {{ $attributes->class('listing-row group relative border-b border-ink py-2 hover:bg-raised') }}>
    <x-poster :title="$title" aria-hidden="true" class="listing-poster" />
    <h3 class="listing-name text-lg font-bold leading-tight sm:text-[1.375rem]">
        <a href="{{ $title->url() }}" class="wrap-break-word after:absolute after:inset-0 group-hover:underline focus-visible:outline-none focus-visible:after:outline-2 focus-visible:after:-outline-offset-2 focus-visible:after:outline-accent">{{ $title->name }}</a>
    </h3>
    <div class="listing-facts">
        <span class="listing-year">{{ $title->year }}</span>
        <span class="listing-length">{{ $title->length() }}</span>
        <span class="listing-genre">
            @foreach (array_slice($title->genres, 0, 2) as $genre)
                <span>{{ $genre }}</span>
            @endforeach
        </span>
        <span class="listing-rating"><x-discover.rating :title="$title" /></span>
    </div>
    <div class="listing-save relative z-10">
        <x-save-button :title="$title" />
    </div>
</li>
