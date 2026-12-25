@props(['text'])

<div {{ $attributes->class('max-w-prose space-y-4 text-lg leading-relaxed') }}>
    @forelse (preg_split('/\R{2,}/', trim($text), flags: PREG_SPLIT_NO_EMPTY) as $paragraph)
        <p>{{ $paragraph }}</p>
    @empty
        <p>No biography has been written yet.</p>
    @endforelse
</div>
