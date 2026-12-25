@props(['page', 'hasNextPage', 'parameters'])

@if ($page > 1 || $hasNextPage)
    <nav aria-label="Pages" {{ $attributes->class('flex min-h-11 items-center gap-6') }}>
        @if ($page > 1)
            <a href="{{ route('discover', [...$parameters, 'page' => $page - 1]) }}" rel="prev" class="inline-flex min-h-11 items-center font-bold underline underline-offset-4 hover:decoration-2" data-discover-link>Previous page</a>
        @endif
        <p>Page {{ $page }}</p>
        @if ($hasNextPage)
            <a href="{{ route('discover', [...$parameters, 'page' => $page + 1]) }}" rel="next" class="inline-flex min-h-11 items-center font-bold underline underline-offset-4 hover:decoration-2" data-discover-link>Next page</a>
        @endif
    </nav>
@endif
