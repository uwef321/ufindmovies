@props(['id' => 'site-search', 'large' => false])

<form action="{{ route('search') }}" role="search" data-search data-suggestions-url="{{ route('search.suggestions') }}" {{ $attributes->class('relative') }}>
    <div @class([
        'flex items-center gap-2 rounded-control border border-ink bg-surface px-3 focus-within:outline-2 focus-within:outline-offset-2 focus-within:outline-accent',
        'min-h-14' => $large,
        'min-h-11' => ! $large,
    ])>
        <input
            id="{{ $id }}"
            type="search"
            name="q"
            value="{{ request()->routeIs('search') ? request('q') : '' }}"
            maxlength="100"
            placeholder="Search titles"
            autocomplete="off"
            role="combobox"
            aria-label="Search titles"
            aria-autocomplete="list"
            aria-expanded="false"
            aria-controls="{{ $id }}-list"
            @class(['min-w-0 flex-1 self-stretch bg-transparent outline-none placeholder:text-muted', 'text-lg' => $large, 'w-36 text-base sm:w-48 sm:text-sm' => ! $large])
        >
    </div>

    <ul id="{{ $id }}-list" role="listbox" aria-label="Suggested titles" hidden class="absolute right-0 top-full z-50 -mt-px max-h-96 w-full min-w-72 overflow-y-auto rounded-control border border-ink bg-surface"></ul>

    <template>
        <li role="option" aria-selected="false" class="flex min-h-11 cursor-pointer items-baseline justify-between gap-4 border-b border-line px-4 py-3 last:border-0 hover:bg-raised aria-selected:bg-field">
            <span class="min-w-0 font-bold wrap-break-word" data-name></span>
            <span class="text-sm tabular-nums" data-year></span>
        </li>
    </template>
</form>
