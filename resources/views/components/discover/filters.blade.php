@props(['filters', 'genres'])

@php
    $ratings = collect([6, 7, 8, 9])
        ->push($filters->minRating)
        ->filter()
        ->unique()
        ->sort()
        ->mapWithKeys(fn (float $rating): array => [(string) $rating => "{$rating} and up"]);
    $lengths = collect([90, 120, 150, 180])
        ->push($filters->maxRuntime)
        ->filter()
        ->unique()
        ->sort()
        ->mapWithKeys(fn (int $minutes): array => [$minutes => "{$minutes} minutes"]);
@endphp

<form action="{{ route('discover') }}" class="filter-strip" data-discover-form>
    <fieldset class="filter-type">
        <legend class="sr-only">Show</legend>
        @foreach (['movie' => 'Movies', 'tv' => 'Shows'] as $value => $label)
            <label class="flex min-h-11 flex-1 cursor-pointer items-center justify-center px-4 font-bold hover:underline has-checked:bg-field has-focus-visible:outline-2 has-focus-visible:-outline-offset-2 has-focus-visible:outline-accent">
                <input type="radio" name="type" value="{{ $value }}" class="sr-only" @checked($filters->type === $value)>
                {{ $label }}
            </label>
        @endforeach
    </fieldset>

    <x-discover.select name="genre" label="Genre" :options="$genres" :selected="$filters->genre" placeholder="Any" />
    <x-discover.year name="year_from" label="From year" :value="$filters->yearFrom" />
    <x-discover.year name="year_to" label="To year" :value="$filters->yearTo" />
    <x-discover.select name="min_rating" label="Minimum rating" :options="$ratings" :selected="$filters->minRating" placeholder="Any" />
    <x-discover.select name="max_runtime" label="Maximum length" :options="$lengths" :selected="$filters->maxRuntime" placeholder="Any" />
    <x-discover.select name="sort" label="Sort by" :options="['popular' => 'Popularity', 'rating' => 'Rating', 'newest' => 'Newest']" :selected="$filters->sort" />

    <x-button class="filter-submit">Show titles</x-button>
</form>
