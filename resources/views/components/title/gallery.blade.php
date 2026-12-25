@props(['title'])

@if ($title->images)
    <section class="mt-12 lg:mt-20">
        <h2 class="mb-3 px-5 font-display text-3xl font-extrabold tracking-tight sm:px-8">Stills</h2>
        <ul class="grid grid-cols-2 gap-1 md:grid-cols-4">
            @foreach ($title->images as $image)
                <li class="first:col-span-2 first:row-span-2">
                    <button type="button" data-gallery-open aria-haspopup="dialog" class="block aspect-video size-full cursor-zoom-in bg-raised focus-visible:-outline-offset-4">
                        <img src="{{ $image }}" alt="Still {{ $loop->iteration }} from {{ $title->name }}" loading="lazy" class="size-full object-cover">
                    </button>
                </li>
            @endforeach
        </ul>

        <x-title.dialog :label="$title->name.' stills'" data-gallery>
            <img alt="" draggable="false" data-gallery-image class="min-h-0 w-full flex-1 touch-pan-y object-contain select-none">

            <div class="flex items-center justify-between gap-5">
                <p class="font-bold tabular-nums" aria-live="polite" data-gallery-counter></p>

                @if (count($title->images) > 1)
                    <div class="flex gap-2">
                        <x-button type="button" variant="quiet" data-gallery-step="-1" aria-label="Previous still">Previous</x-button>
                        <x-button type="button" variant="quiet" data-gallery-step="1" aria-label="Next still">Next</x-button>
                    </div>
                @endif
            </div>
        </x-title.dialog>
    </section>
@endif
