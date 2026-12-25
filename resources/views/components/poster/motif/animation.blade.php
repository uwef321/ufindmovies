@props(['dice'])

@php
    $eyes = $dice->between('eyes', 1, 3);
    $gaze = $dice->between('gaze', -5, 5);
    $width = $dice->between('width', 46, 60);
@endphp

<path d="M0 168H200V210H0Z" class="print-spot" />
<g class="trace-ink" stroke-width="6" stroke-linecap="round">
    <path d="M{{ 100 - $width + 14 }} 74 {{ 100 - $width - 2 }} 34M{{ 100 + $width - 14 }} 74 {{ 100 + $width + 2 }} 34M76 168V194H64M124 168V194H136M{{ 102 - $width }} 124 {{ 76 - $width }} {{ $dice->between('left', 96, 150) }}M{{ 98 + $width }} 124 {{ 124 + $width }} {{ $dice->between('right', 96, 150) }}" />
</g>
<g class="print-ink">
    <circle cx="{{ 98 - $width }}" cy="30" r="8" />
    <circle cx="{{ 102 + $width }}" cy="30" r="8" />
</g>
<rect x="{{ 100 - $width }}" y="52" width="{{ $width * 2 }}" height="122" rx="{{ $dice->pick('body', [$width, 34, 22]) }}" class="print-tint" />
@foreach (range(1, $eyes) as $eye)
    @php($x = 100 + ($eye - ($eyes + 1) / 2) * 32)
    <circle cx="{{ $x }}" cy="92" r="{{ $eyes === 1 ? 25 : 15 }}" class="print-paper" />
    <circle cx="{{ $x + $gaze }}" cy="94" r="{{ $eyes === 1 ? 12 : 7 }}" class="print-ink" />
@endforeach
<path d="{{ $dice->pick('mouth', ['M72 130H128A28 26 0 0 1 72 130Z', 'M78 128Q100 150 122 128 118 162 100 162 82 162 78 128Z', 'M74 134Q100 122 126 134 124 152 100 152 76 152 74 134Z']) }}" class="print-ink" />
<path d="M86 130H96V137H86ZM104 130H114V137H104Z" class="print-paper" />
