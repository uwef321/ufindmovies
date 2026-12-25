@props(['title'])

@if ($title->trailer)
    <x-button type="button" data-trailer-open aria-haspopup="dialog">
        Watch trailer
    </x-button>

    <x-title.dialog :label="$title->name.' trailer'" data-trailer="{{ $title->trailer }}">
        <div class="flex min-h-0 flex-1 items-center justify-center" data-trailer-player></div>
    </x-title.dialog>
@endif
