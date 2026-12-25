@props(['rating'])

@if ($rating > 0)
    <div class="flex flex-col-reverse pb-4">
        <dt class="mt-1 text-sm">Rating out of 10</dt>
        <dd class="font-display text-7xl leading-none font-extrabold tracking-tighter sm:text-8xl">{{ number_format($rating, 1) }}</dd>
    </div>
@else
    <x-title.fact label="Rating">Not rated yet</x-title.fact>
@endif
