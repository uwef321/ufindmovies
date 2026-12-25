@props(['filters', 'genres', 'parameters'])

@php
    $active = collect([
        'genre' => $genres->get($filters->genre),
        'year_from' => $filters->yearFrom ? "From {$filters->yearFrom}" : null,
        'year_to' => $filters->yearTo ? "Up to {$filters->yearTo}" : null,
        'min_rating' => $filters->minRating ? "Rated {$filters->minRating} and up" : null,
        'max_runtime' => $filters->maxRuntime ? "Up to {$filters->maxRuntime} minutes" : null,
    ])->filter();
@endphp

@if ($active->isNotEmpty())
    <ul {{ $attributes->class('flex flex-wrap gap-x-6') }} aria-label="Active filters">
        @foreach ($active as $name => $label)
            <li class="flex min-h-11 items-center gap-2">
                <span class="font-bold">{{ $label }}</span>
                <a href="{{ route('discover', Arr::except($parameters, $name)) }}" aria-label="Remove {{ $label }}" class="inline-flex min-h-11 items-center underline underline-offset-4 hover:decoration-2" data-discover-link>remove</a>
            </li>
        @endforeach
        @if ($active->count() > 1)
            <li>
                <a href="{{ route('discover', Arr::only($parameters, ['type', 'sort'])) }}" class="inline-flex min-h-11 items-center underline underline-offset-4 hover:decoration-2" data-discover-link>Remove all</a>
            </li>
        @endif
    </ul>
@endif
