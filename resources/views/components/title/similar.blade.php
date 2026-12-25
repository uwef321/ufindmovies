@props(['titles'])

@if ($titles->isNotEmpty())
    <section class="mt-14 px-5 sm:px-8 lg:mt-24">
        <h2 class="border-b border-line pb-3 font-display text-3xl font-extrabold tracking-tight">Similar titles</h2>
        <x-discover.listing :titles="$titles" />
    </section>
@endif
