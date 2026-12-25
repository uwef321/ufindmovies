@props(['title'])

<div {{ $attributes }}>
    @if ($title->tagline)
        <p class="mb-4 text-2xl leading-tight font-bold tracking-tight text-balance sm:text-4xl">{{ $title->tagline }}</p>
    @endif

    <p class="max-w-prose text-lg leading-relaxed text-pretty">{{ $title->overview ?: 'No synopsis has been written yet.' }}</p>

    <div class="mt-6 flex flex-wrap items-center gap-2">
        <x-title.trailer :title="$title" />
        <x-title.share :title="$title" />
        <x-save-button :title="$title" />
    </div>
</div>
