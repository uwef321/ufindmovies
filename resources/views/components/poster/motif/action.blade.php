@props(['dice'])

@php
    $x = $dice->between('x', 60, 140);
    $rays = $dice->between('rays', 9, 16);
    $tilt = $dice->between('tilt', -16, 16);
@endphp

<circle cx="{{ $x }}" cy="100" r="90" stroke-width="180" pathLength="{{ $rays * 2 }}" stroke-dasharray="1 1" class="trace-spot" />
<circle cx="{{ $x }}" cy="100" r="{{ $dice->between('sun', 44, 62) }}" class="print-tint" />
<g transform="rotate({{ $tilt }} 100 100)">
    <path d="M124-8 54 108H93L66 212 152 82H110L144-8Z" class="print-ink" />
    <path d="M30 60 6 100H20L8 140 40 90H26L42 60ZM178 100 154 140H168L156 180 188 130H174L190 100Z" class="print-ink" />
</g>
