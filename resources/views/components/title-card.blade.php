@props(['title'])

<article {{ $attributes->class('group relative flex flex-col') }}>
    <x-poster :title="$title" aria-hidden="true" />
    <h3 class="mt-2 text-lg font-bold leading-tight">
        <a href="{{ $title->url() }}" class="wrap-break-word after:absolute after:inset-0 group-hover:underline focus-visible:outline-none focus-visible:after:outline-2 focus-visible:after:outline-offset-2 focus-visible:after:outline-accent">{{ $title->name }}</a>
    </h3>
    <div class="flex items-center gap-3 text-sm">
        @if ($title->year)
            <span>{{ $title->year }}</span>
        @endif
        <x-discover.rating :title="$title" />
        <x-save-button :title="$title" class="relative z-10 ml-auto" />
    </div>
</article>
