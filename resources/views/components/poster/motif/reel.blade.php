@props(['dice'])

@php
    $holes = $dice->between('holes', 4, 6);
    $x = $dice->between('x', 80, 120);
@endphp

<path d="M0 130H200V210H0Z" class="print-spot" />
<circle cx="{{ $x + 12 }}" cy="104" r="74" class="print-tint" />
<circle cx="{{ $x }}" cy="96" r="70" class="print-ink" />
@foreach (range(1, $holes) as $hole)
    <circle cx="{{ $x }}" cy="{{ 96 - 42 }}" r="{{ 24 - $holes * 2 }}" transform="rotate({{ round(360 / $holes * $hole, 1) }} {{ $x }} 96)" class="print-paper" />
@endforeach
<circle cx="{{ $x }}" cy="96" r="8" class="print-paper" />
<path d="M{{ $x + 40 }} 160Q120 186 206 176" stroke-width="16" class="trace-ink" />
<path d="M{{ $x + 40 }} 160Q120 186 206 176" stroke-width="7" stroke-dasharray="5 5" class="trace-paper" />
