<x-layout :title="$term === '' ? 'Search' : 'Search: '.$term">
    <div class="px-5 pt-6 sm:px-8">
        <h1 class="wrap-break-word text-4xl font-extrabold leading-none tracking-tighter sm:text-7xl">
            @if ($term === '')
                Search
            @elseif ($titles->isEmpty())
                Nothing found for “{{ $term }}”
            @else
                {{ $titles->count() }} {{ Str::plural('title', $titles->count()) }} for “{{ $term }}”
            @endif
        </h1>

        @if ($errors->any())
            <p role="alert" class="mt-4 font-bold">{{ $errors->first() }}</p>
        @endif

        @if ($titles->isNotEmpty())
            <div class="mt-5">
                <x-discover.listing :titles="$titles" />
            </div>
        @else
            <x-search id="page-search" large class="mt-6 max-w-2xl" />
            <p class="mt-4">
                {{ $term === '' ? 'Type part of a movie or show name.' : 'Check the spelling or try one word from the name.' }}
                You can also <a href="{{ route('discover') }}" class="font-bold underline underline-offset-4 hover:decoration-2">browse by genre, year and length</a>.
            </p>
        @endif
    </div>
</x-layout>
