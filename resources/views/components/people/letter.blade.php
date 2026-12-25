@props(['letter', 'people'])

<section aria-label="{{ $letter }}" {{ $attributes->class('break-inside-avoid border-t border-line pb-8 pt-1') }}>
    <h2 class="font-display text-6xl font-extrabold tracking-tighter sm:text-7xl">{{ $letter }}</h2>
    <ul class="mt-1">
        @foreach ($people as $person)
            <li>
                <x-people.entry :person="$person" />
            </li>
        @endforeach
    </ul>
</section>
