<x-layout title="Saved">
    <div data-saved-page="{{ route('saved.titles') }}" class="px-5 pt-6 sm:px-8">
        <header class="flex min-h-16 flex-wrap items-end justify-between gap-x-8 gap-y-3">
            <h1 data-saved-heading tabindex="-1" class="font-display text-6xl font-extrabold leading-none tracking-tighter outline-none lg:text-8xl">Saved</h1>
            <div data-saved-toolbar hidden class="flex items-center gap-5">
                <p data-saved-count role="status"></p>
                <x-button type="button" variant="quiet" data-saved-clear>Clear all</x-button>
            </div>
        </header>

        <noscript>
            <p class="max-w-prose py-8 text-lg">Your saved titles are kept in this browser, and showing them needs JavaScript. Turn it on and reload this page.</p>
        </noscript>

        <div class="mt-6">
            <x-discover.listing :titles="collect()" data-saved-list hidden class="border-t border-line lg:border-t-0" />
        </div>

        <p data-saved-loading role="status" class="py-8 text-lg noscript:hidden">Loading your saved titles</p>

        <x-people.notice data-saved-empty hidden heading="You have not saved anything yet">
            Press Save beside a title in <a href="{{ route('discover') }}" class="font-bold underline underline-offset-4">Discover</a> or the <a href="{{ route('mood') }}" class="font-bold underline underline-offset-4">mood finder</a> and it will be listed here, in this browser.
        </x-people.notice>

        <x-people.notice data-saved-blocked hidden heading="Your browser is blocking saved titles">
            Anything you save is forgotten when you leave the page. Allow site data for this address to keep a list.
        </x-people.notice>

        <x-people.notice data-saved-error hidden role="alert" heading="Your saved titles did not load">
            They are still stored in this browser. Check your connection and try again.
            <x-button type="button" data-saved-retry class="mt-5 flex">Try again</x-button>
        </x-people.notice>

        <dialog data-saved-dialog aria-labelledby="clear-heading" class="saved-dialog m-auto w-[calc(100%-2.5rem)] max-w-md border-2 border-ink bg-ground p-6 text-ink">
            <form method="dialog">
                <h2 id="clear-heading" class="font-display text-2xl font-extrabold tracking-tight">Remove every saved title?</h2>
                <p class="mt-2">They will be removed from this browser. You cannot undo this.</p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <x-button value="keep" variant="quiet" autofocus>Keep them</x-button>
                    <x-button value="clear">Remove all</x-button>
                </div>
            </form>
        </dialog>
    </div>
</x-layout>
