@props(['dice'])

@php
    $peak = $dice->between('peak', 70, 130);
    $summit = $dice->between('summit', 44, 66);
    $side = $dice->pick('side', [44, 156]);
@endphp

<circle cx="{{ $side }}" cy="{{ $dice->between('sun', 42, 62) }}" r="{{ $dice->between('size', 24, 34) }}" class="print-tint" />
<path d="M-40 160 {{ 200 - $peak }} {{ $summit + 34 }} 250 170V210H-40Z" class="print-spot" />
<path d="M-30 190 {{ $peak }} {{ $summit }} 236 190V210H-30Z" class="print-ink" />
<path d="M{{ $peak }} {{ $summit }}l-26 38 12-5 8 12 9-13 11 9 8-10 10 4Z" class="print-paper" />
<path d="M-10 176C40 150 80 158 110 168S180 176 210 156V210H-10Z" class="print-tint" />
<path d="M100 204C140 190 66 182 {{ $peak }} 168S{{ $peak + 26 }} 146 {{ $peak + 4 }} 130" class="trace-paper" stroke-width="3.500" stroke-linecap="round" stroke-dasharray="0.100 7" />
<path d="M{{ 200 - $side }} 40q7-8 14 0 7-8 14 0M{{ 180 - $side }} 58q5-6 10 0 5-6 10 0" class="trace-ink" stroke-width="2.500" stroke-linecap="round" />
