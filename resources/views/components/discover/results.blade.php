@props(['filters', 'genres', 'parameters', 'titles', 'hasNextPage'])

@php($kind = $filters->type === 'tv' ? 'shows' : 'movies')

<div data-discover-results>
    @if ($errors->any())
        <ul role="alert" class="py-3 font-bold">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <x-discover.active-filters :filters="$filters" :genres="$genres" :parameters="$parameters" />

    @if ($titles->isNotEmpty())
        <x-discover.listing :titles="$titles" />
        <x-discover.pages :page="$filters->page" :has-next-page="$hasNextPage" :parameters="$parameters" class="mt-4" />
    @elseif ($filters->page > 1)
        <x-discover.empty heading="There is nothing on page {{ $filters->page }}" class="pt-8">
            The listing ends before this page.
            <x-slot:action>
                <x-button :href="route('discover', $parameters)" data-discover-link>Go to page 1</x-button>
            </x-slot:action>
        </x-discover.empty>
    @else
        <x-discover.empty heading="No {{ $kind }} match these filters" class="pt-8">
            Remove a filter, widen the years or lower the rating.
            <x-slot:action>
                <x-button :href="route('discover', Arr::only($parameters, 'type'))" data-discover-link>Reset filters</x-button>
            </x-slot:action>
        </x-discover.empty>
    @endif
</div>
