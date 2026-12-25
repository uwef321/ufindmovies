@props(['href' => null, 'link' => null])

<div {{ $attributes->class('flex flex-wrap items-baseline justify-between gap-x-8') }}>
    <h2 class="text-3xl font-extrabold tracking-tight sm:text-4xl">{{ $slot }}</h2>
    @if ($href)
        <a href="{{ $href }}" class="inline-flex min-h-11 items-center underline underline-offset-4 hover:decoration-2">{{ $link }}</a>
    @endif
</div>
