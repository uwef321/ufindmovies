<x-layout title="People">
    <div class="grid gap-6 px-5 pt-6 sm:px-8 lg:grid-cols-[18rem_minmax(0,1fr)] lg:gap-8">
        <h1 class="font-display text-6xl font-extrabold leading-none tracking-tighter lg:text-7xl">People</h1>

        @if ($letters->isEmpty())
            <x-people.notice heading="No names are listed">
                The cast list could not be loaded. You can still <a href="{{ route('discover') }}" class="font-bold underline underline-offset-4">browse films and shows</a>.
            </x-people.notice>
        @else
            <div class="columns-2 gap-5 sm:columns-3 sm:gap-8 xl:columns-4">
                @foreach ($letters as $letter => $people)
                    <x-people.letter :letter="$letter" :people="$people" />
                @endforeach
            </div>
        @endif
    </div>
</x-layout>
