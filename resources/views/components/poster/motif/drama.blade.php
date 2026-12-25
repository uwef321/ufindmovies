@props(['dice'])

@php
    $door = $dice->between('door', 74, 126);
    $lean = $dice->between('lean', -60, 60);
    $sun = $dice->pick('sun', [40, 160]);
@endphp

<path d="M0 156H200V210H0Z" class="print-spot" />
<circle cx="{{ $sun }}" cy="{{ $dice->between('height', 40, 70) }}" r="{{ $dice->between('size', 26, 40) }}" class="print-spot" />
<path d="M{{ $door - 50 }} 156V74A50 50 0 0 1 {{ $door + 50 }} 74V156Z" class="print-tint" />
<path d="M{{ $door - 38 }} 156V76A38 38 0 0 1 {{ $door + 38 }} 76V156Z" class="print-ink" />
<path d="M{{ $door - 24 }} 156V80A24 24 0 0 1 {{ $door + 24 }} 80V156Z" class="print-paper" />
<path d="M{{ $door - 24 }} 156H{{ $door + 24 }}L{{ $door + $lean + 60 }} 210H{{ $door + $lean - 60 }}Z" class="print-paper" />
<path d="M{{ $door - 6 }} 158H{{ $door + 6 }}L{{ $door + $lean + 20 }} 210H{{ $door + $lean - 8 }}Z" class="print-ink" />
<x-poster.figure :x="$door" y="162" scale="1.250" />
