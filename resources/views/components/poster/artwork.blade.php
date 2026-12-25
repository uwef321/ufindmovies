@use('App\Catalog\Artwork\PosterDesign')
@props(['title'])

@php
    $design = PosterDesign::for($title);
@endphp

<div role="img" aria-label="{{ $title->name }}" data-palette="{{ $design->palette }}" class="plate relative flex size-full flex-col overflow-hidden border border-ink">
    <div @class([
        'min-h-0',
        'relative flex-1' => $design->layout !== 'label',
        'absolute inset-x-0 top-0 h-full @min-[5rem]:h-3/4' => $design->layout === 'label',
        'order-last' => $design->layout === 'crown',
    ])>
        <svg viewBox="0 0 200 200" preserveAspectRatio="xMidYMid slice" class="absolute inset-0 size-full" aria-hidden="true">
            <x-dynamic-component :component="'poster.motif.'.$design->motif" :dice="$design->dice" />
        </svg>
    </div>
    <x-poster.lettering :title="$title" :design="$design" />
</div>
