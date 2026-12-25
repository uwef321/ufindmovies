<x-layout title="Mood finder">
    <h1 class="sr-only">Mood finder</h1>

    <x-mood.sentence :answers="$answers" />

    @if ($answers)
        <x-mood.results :picks="$picks" />
    @endif
</x-layout>
