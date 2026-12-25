@props(['person'])

<a href="{{ $person->url() }}" {{ $attributes->class('people-entry flex min-h-11 items-center text-lg font-bold leading-tight underline-offset-4 hover:bg-field hover:underline focus-visible:bg-field') }}>
    {{ $person->name }}
    <span class="people-entry-portrait" aria-hidden="true">
        <x-portrait :person="$person" />
    </span>
</a>
