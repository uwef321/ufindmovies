@props(['title'])

@php
    $measure = fn (string $text): float => collect(mb_str_split($text))->sum(fn (string $letter): float => match (true) {
        str_contains(" ijl.,:;'’!", $letter) => 0.26,
        str_contains('ftrI1-', $letter) => 0.4,
        str_contains('mwMW', $letter) => 0.93,
        $letter !== mb_strtolower($letter) => 0.7,
        default => 0.58,
    });
    $whole = $measure($title->name);
    $longestWord = collect(preg_split('/\s+/', $title->name))->max($measure);
    $wideLine = $whole <= 7.5 ? $whole * 1.02 : max($longestWord * 1.02, $whole * 0.6);
    $narrowLine = max($longestWord * 1.02, $whole * 0.4);
    $facts = array_filter([
        'Year' => $title->year,
        'Length' => $title->length(),
        'Genre' => implode(', ', array_slice($title->genres, 0, 2)),
        'Rating' => $title->rating > 0 ? number_format($title->rating, 1).'/10' : null,
    ]);
@endphp

<article class="color-field border-b border-ink bg-field px-5 pb-6 pt-4 sm:px-8 sm:pb-8">
    <div class="lead-frame">
        <h1 class="lead-name font-extrabold" style="--wide-line: {{ round(max(3.5, $wideLine), 2) }}; --narrow-line: {{ round(max(3.5, $narrowLine), 2) }}">
            <a href="{{ $title->url() }}" class="decoration-[0.06em] underline-offset-[0.1em] hover:underline">{{ $title->name }}</a>
        </h1>
    </div>

    <div class="lead-body mt-6">
        <a href="{{ $title->url() }}" class="lead-poster" tabindex="-1" aria-hidden="true">
            <x-poster :title="$title" />
        </a>
        <p class="lead-overview max-w-[34ch] text-xl font-medium leading-snug sm:text-3xl">{{ $title->overview }}</p>
        <div class="lead-facts">
            <dl class="border-t border-ink">
                @foreach ($facts as $name => $value)
                    <div class="flex flex-wrap justify-between gap-x-4 border-b border-ink py-2">
                        <dt>{{ $name }}</dt>
                        <dd class="font-bold">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
            <x-save-button :title="$title" label class="-ml-3 mt-2" />
        </div>
    </div>
</article>
