@props(['dice'])

@php
    $gap = $dice->between('gap', 20, 32);
    $drop = $dice->between('drop', -14, 14);
    $size = $dice->between('size', 40, 50);
@endphp

<circle cx="{{ 100 - $gap }}" cy="{{ 74 - $drop }}" r="{{ $size }}" class="print-tint" />
<circle cx="{{ 100 + $gap }}" cy="{{ 74 + $drop }}" r="{{ $size }}" class="print-spot" />
<circle cx="{{ 100 + $gap }}" cy="{{ 74 + $drop }}" r="{{ $size }}" stroke-width="2" class="trace-ink" />
<path d="M-10 134H210V210H-10Z" class="print-paper" />
@foreach (range(0, 6) as $wave)
    <path d="M{{ -30 + $wave % 2 * 14 }} {{ 136 + $wave * 11 }}q14-12 28 0t28 0 28 0 28 0 28 0 28 0 28 0 28 0 28 0" stroke-width="{{ 1.5 + $wave * 0.9 }}" class="trace-ink" />
@endforeach
