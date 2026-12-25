@props(['heading'])

<section {{ $attributes->class('max-w-3xl py-8') }}>
    <h2 class="text-2xl font-extrabold tracking-tight sm:text-3xl">{{ $heading }}</h2>
    <div class="mt-3 text-lg">{{ $slot }}</div>
</section>
