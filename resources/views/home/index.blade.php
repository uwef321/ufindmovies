<x-layout>
    @if ($lead)
        <x-discover.lead :title="$lead" />
    @else
        <div class="px-5 pt-10 sm:px-8">
            <h1 class="sr-only">Ufindmovies</h1>
            <x-discover.empty heading="There are no titles to show">
                The catalogue could not be loaded. Try again in a few minutes.
                <x-slot:action>
                    <x-button :href="route('home')">Try again</x-button>
                </x-slot:action>
            </x-discover.empty>
        </div>
    @endif

    <div class="px-5 sm:px-8">
        @if ($nowPlaying->isNotEmpty())
            <section class="pt-6">
                <x-discover.heading :href="route('discover', ['sort' => 'newest'])" link="All movies, newest first">Now playing</x-discover.heading>
                <x-discover.listing :titles="$nowPlaying" />
            </section>
        @endif

        @if ($popular->isNotEmpty())
            <section class="pt-16">
                <x-discover.heading :href="route('discover')" link="All movies by popularity">Popular</x-discover.heading>
                <div class="mt-3 grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 lg:grid-cols-6">
                    @foreach ($popular as $title)
                        <x-title-card :title="$title" />
                    @endforeach
                </div>
            </section>
        @endif

        @if ($genres->isNotEmpty())
            <section class="mt-14 border-t border-ink pt-4 lg:grid lg:grid-cols-[1fr_3fr] lg:gap-8">
                <div>
                    <h2 class="text-3xl font-extrabold tracking-tight">Genres</h2>
                    <p class="mt-2 max-w-[30ch]">You can also <a href="{{ route('mood') }}" class="font-bold underline underline-offset-4 hover:decoration-2">search by mood, company and time</a>.</p>
                </div>
                <x-discover.genre-index :genres="$genres" class="mt-4 lg:mt-0" />
            </section>
        @endif
    </div>
</x-layout>
