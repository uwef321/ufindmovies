@props(['title'])

<button
    type="button"
    data-save="{{ $title->type }}:{{ $title->id }}"
    aria-pressed="false"
    aria-label="Save {{ $title->name }}"
    {{ $attributes->class('group/save inline-flex min-h-11 min-w-14 cursor-pointer items-center justify-center px-1 text-sm font-bold text-ink underline underline-offset-4 hover:decoration-2 aria-pressed:bg-field aria-pressed:no-underline noscript:hidden') }}
>
    <span class="group-aria-pressed/save:hidden">Save</span>
    <span class="hidden group-aria-pressed/save:inline">Saved</span>
</button>
