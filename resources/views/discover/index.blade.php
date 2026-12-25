@php($heading = ucfirst(trim($genres->get($filters->genre).' '.($filters->type === 'tv' ? 'shows' : 'movies'))))

<x-layout title="Discover">
    <div class="px-5 pt-6 sm:px-8" data-discover>
        <h1 tabindex="-1" class="scroll-mt-4 text-5xl font-extrabold leading-none tracking-tighter sm:text-8xl" data-discover-heading>{{ $heading }}</h1>

        <details class="filters group mt-5 border-y border-ink" data-discover-panel>
            <summary class="flex min-h-11 cursor-pointer items-center justify-between font-bold">
                Filters and sorting
                <span class="font-normal underline underline-offset-4 group-open:hidden" aria-hidden="true">Change</span>
                <span class="hidden font-normal underline underline-offset-4 group-open:inline" aria-hidden="true">Close</span>
            </summary>
            <x-discover.filters :filters="$filters" :genres="$genres" />
        </details>

        <x-discover.results
            :filters="$filters"
            :genres="$genres"
            :parameters="$parameters"
            :titles="$titles"
            :has-next-page="$hasNextPage"
        />

        <p role="status" class="sr-only" data-discover-status></p>
    </div>
</x-layout>
