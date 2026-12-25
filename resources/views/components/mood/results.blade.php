@props(['picks'])

@php
    $exact = $picks->where('exact', true)->count();
    $words = [1 => 'One title fits', 2 => 'Two titles fit', 3 => 'Three titles fit'];
    $heading = match (true) {
        $picks->isEmpty() => 'No titles could be found',
        $exact === 0 => 'Nothing fits exactly, but these are close',
        $exact < $picks->count() => "{$words[$exact]}, the rest are close",
        default => $words[$exact],
    };
@endphp

<section aria-labelledby="picks" {{ $attributes->class('px-5 pt-8 sm:px-8') }}>
    <h2 id="picks" class="font-display text-3xl font-extrabold tracking-tight">{{ $heading }}</h2>

    @if ($picks->isEmpty())
        <p class="mt-3 text-lg">Change a word above, or <a href="{{ route('discover') }}" class="font-bold underline underline-offset-4">browse films and shows</a>.</p>
    @else
        <ol class="mt-3 border-b border-line">
            @foreach ($picks as $pick)
                <x-mood.pick :pick="$pick" />
            @endforeach
        </ol>
    @endif
</section>
