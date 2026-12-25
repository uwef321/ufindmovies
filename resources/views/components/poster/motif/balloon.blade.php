@props(['dice'])

@php
    $x = $dice->between('x', 82, 118);
    $y = $dice->between('y', 70, 82);
    $tilt = $dice->between('tilt', -10, 10);
@endphp

<path d="M-10 178Q40 150 92 172T210 160V210H-10Z" class="print-spot" />
<g transform="rotate({{ $tilt }} {{ $x }} {{ $y }}) translate({{ $x }} {{ $y }})">
    <path d="M-14 76-8 98H8L14 76" stroke-width="2" class="trace-ink" />
    <path d="M0-62C36-62 60-36 60-4 60 32 28 58 14 78H-14C-28 58-60 32-60-4-60-36-36-62 0-62Z" class="print-tint mix-blend-normal" />
    <path d="M0-62C20-62 30-36 30-4 30 32 14 58 7 78H-7C-14 58-30 32-30-4-30-36-20-62 0-62Z" class="print-ink" />
    <path d="M0-62C8-62 11-36 11-4 11 32 5 58 2 78H-2C-5 58-11 32-11-4-11-36-8-62 0-62Z" class="print-paper" />
    <path d="M-11 96H11L9 112H-9Z" class="print-ink" />
</g>
<path d="M{{ 190 - $x }} 40h30M{{ 178 - $x }} 48h30M{{ 250 - $x }} 122h34M{{ 262 - $x }} 130h30" stroke-width="3.500" class="trace-ink" />
