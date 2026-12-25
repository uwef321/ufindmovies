@use('App\Catalog\Artwork\PortraitDesign')
@props(['person'])

@php
    $design = PortraitDesign::for($person);
@endphp

<div role="img" aria-label="Illustrated portrait of {{ $person->name }}" data-ink="{{ $design->ink }}" @class(['cutout size-full overflow-hidden border border-ink', 'cutout-reversed' => $design->reversed])>
    <svg viewBox="0 0 200 250" preserveAspectRatio="xMidYMid slice" class="size-full" aria-hidden="true">
        <g transform="{{ $design->mirrored ? 'matrix(-1.1 0 0 1.1 206 -20)' : 'matrix(1.1 0 0 1.1 -6 -20)' }}">
            <x-portrait.head :design="$design" />
            <x-portrait.collar :style="$design->collar" />
            <x-portrait.hair :style="$design->hair" />
            @if ($design->glasses)
                <x-portrait.glasses />
            @endif
        </g>
    </svg>
</div>
