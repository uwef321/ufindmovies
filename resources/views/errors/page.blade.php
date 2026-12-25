@php
    $poster = new App\Data\Title(id: $code, name: $film, overview: '', genres: $genres, year: $code);
@endphp

<x-layout :title="$heading" :bare="$bare ?? false">
    <section class="grid gap-x-12 gap-y-8 px-5 py-10 sm:px-8 md:grid-cols-[minmax(0,1fr)_minmax(0,22rem)] md:py-16">
        <div class="max-w-3xl">
            <h1 class="font-display text-5xl leading-none font-extrabold tracking-tight text-balance sm:text-7xl lg:text-8xl">{{ $heading }}</h1>
            <p class="mt-6 max-w-prose text-lg">{{ $message }}</p>
            <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-3">
                {{ $actions }}
            </div>
            <p class="mt-10 text-sm text-muted tabular-nums">Error {{ $code }}</p>
        </div>
        <x-poster :title="$poster" aria-hidden="true" class="w-48 md:w-full" />
    </section>
</x-layout>
