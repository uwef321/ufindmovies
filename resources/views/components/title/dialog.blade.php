@props(['label'])

<dialog aria-label="{{ $label }}" data-title-dialog {{ $attributes->class('title-dialog m-0 h-dvh max-h-none w-full max-w-none bg-ground p-5 text-ink sm:p-8') }}>
    <div class="flex h-full flex-col gap-5">
        <div class="flex items-center justify-between gap-5">
            <p class="line-clamp-2 text-lg leading-tight font-bold">{{ $label }}</p>
            <x-button type="button" variant="quiet" data-dialog-close>Close</x-button>
        </div>
        {{ $slot }}
    </div>
</dialog>
