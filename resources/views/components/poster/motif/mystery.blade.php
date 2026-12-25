@props(['dice'])

@php
    $tilt = $dice->between('tilt', -20, 20);
    $rays = $dice->between('rays', 16, 28);
    $look = $dice->between('look', -10, 10);
@endphp

@foreach ([96, 78, 60] as $ring)
    <circle cx="100" cy="100" r="{{ $ring }}" stroke-width="7" @class(['trace-spot' => $ring !== 78, 'trace-tint' => $ring === 78]) />
@endforeach
<g transform="rotate({{ $tilt }} 100 100)">
    <path d="M2 100Q100 18 198 100 100 182 2 100Z" class="print-ink" />
    <path d="M22 100Q100 38 178 100 100 162 22 100Z" class="print-paper" />
    <circle cx="{{ 100 + $look }}" cy="100" r="33" class="print-tint" />
    <circle cx="{{ 100 + $look }}" cy="100" r="25" stroke-width="14" pathLength="{{ $rays * 2 }}" stroke-dasharray="1 1" class="trace-ink" />
    <circle cx="{{ 100 + $look }}" cy="100" r="15" class="print-ink" />
    <path d="{{ $dice->pick('pupil', ['M-4 8-2-1A5 5 0 1 1 2-1L4 8Z', 'M-6 6V-6H6V6Z', 'M0-9 7 6H-7Z']) }}" transform="translate({{ 100 + $look }} 100)" class="print-paper" />
</g>
