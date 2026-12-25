<x-layout :title="$person->name">
    <article class="px-5 pt-4 sm:px-8">
        <h1 class="people-name font-display font-extrabold">{{ $person->name }}</h1>

        <div class="mt-6 grid gap-6 sm:grid-cols-[14rem_minmax(0,1fr)] sm:gap-8 lg:grid-cols-[18rem_16rem_minmax(0,1fr)]">
            <x-portrait :person="$person" class="w-40 sm:row-span-2 sm:w-full" />
            <x-people.facts :person="$person" />
            <x-people.biography :text="$person->biography" />
        </div>

        <x-people.filmography :person="$person" :credits="$credits" class="mt-14" />

        <p class="mt-6">
            <a href="{{ route('people.index') }}" class="inline-flex min-h-11 items-center font-bold underline underline-offset-4">All people</a>
        </p>
    </article>
</x-layout>
