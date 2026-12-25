<header class="site-header border-b border-ink bg-field">
    <div class="mx-auto flex min-h-16 w-full flex-wrap items-center gap-x-5 px-5 py-2 sm:gap-x-8 sm:px-8">
        <x-logo />
        <nav aria-label="Main" class="order-last flex w-full items-center gap-6 whitespace-nowrap text-sm font-medium text-ink sm:order-none sm:w-auto">
            <a href="{{ route('discover') }}" @class(['inline-flex min-h-11 items-center underline-offset-4 hover:underline', 'underline' => request()->routeIs('discover')])>Discover</a>
            <a href="{{ route('people.index') }}" @class(['inline-flex min-h-11 items-center underline-offset-4 hover:underline', 'underline' => request()->routeIs('people.*')])>People</a>
            <a href="{{ route('mood') }}" @class(['inline-flex min-h-11 items-center underline-offset-4 hover:underline', 'underline' => request()->routeIs('mood')])>Mood finder</a>
            <a href="{{ route('saved') }}" @class(['inline-flex min-h-11 items-center underline-offset-4 hover:underline', 'underline' => request()->routeIs('saved')])>Saved</a>
        </nav>
        <div class="ml-auto flex items-center gap-3">
            <x-search />
        </div>
    </div>
</header>
