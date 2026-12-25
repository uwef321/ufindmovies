@props(['dice'])

@php
    $rays = $dice->between('rays', 14, 24);
    $lean = $dice->between('lean', -12, 12);
@endphp

<circle cx="100" cy="84" r="100" stroke-width="200" pathLength="{{ $rays * 2 }}" stroke-dasharray="1 1" class="trace-spot" />
<path d="M74 106A46 46 0 1 1 126 106L146 194H54Z" class="print-ink" />
<path d="M85 100A32 32 0 1 1 115 100L131 184H69Z" class="print-tint mix-blend-normal" />
<x-poster.figure x="100" y="182" scale="{{ $dice->between('near', 14, 21) / 10 }}" />
<path d="M100 184 {{ 84 + $lean }} 210H{{ 116 + $lean }}Z" class="print-ink" />
