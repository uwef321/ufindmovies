@props(['dice'])

@php
    $tilt = $dice->between('tilt', 14, 44) * $dice->pick('side', [-1, 1]);
@endphp

<circle cx="{{ $dice->between('x', 60, 140) }}" cy="230" r="{{ $dice->between('size', 86, 110) }}" class="print-spot" />
@foreach (range(1, 12) as $star)
    <circle cx="{{ $dice->between("sx{$star}", 6, 194) }}" cy="{{ $dice->between("sy{$star}", 6, 150) }}" r="{{ $dice->between("sr{$star}", 8, 20) / 10 }}" class="print-ink" />
@endforeach
<g transform="rotate({{ $tilt }} 100 100) translate(100 84)">
    <path d="M-13 58-22 160H22L13 58Z" class="print-tint" />
    <path d="M0-76C26-50 30-6 20 50H-20C-30-6-26-50 0-76Z" class="print-ink" />
    <path d="M-24 14-46 48V72L-19 52ZM24 14 46 48V72L19 52ZM-12 50H12V60H-12Z" class="print-ink" />
    <circle cy="-18" r="12" class="print-paper" />
    <circle cy="-18" r="7" class="print-tint mix-blend-normal" />
    <path d="M-22 26H22" stroke-width="5" class="trace-paper" />
</g>
