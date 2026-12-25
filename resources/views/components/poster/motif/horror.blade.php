@props(['dice'])

@php
    $moon = $dice->between('moon', 70, 130);
    $stare = $dice->between('stare', 84, 116);
@endphp

<circle cx="{{ $moon }}" cy="86" r="{{ $dice->between('size', 56, 72) }}" class="print-tint" />
<path d="M0 150Q100 128 200 152V210H0Z" class="print-spot" />
@foreach ([6, 34, 58, 142, 168, 194] as $trunk)
    @php($x = $trunk + $dice->between("x{$trunk}", -7, 7))
    @php($w = $dice->between("w{$trunk}", 4, 9))
    @php($b = $dice->between("b{$trunk}", 34, 90))
    <path d="M{{ $x - $w }} 210Q{{ $x - $w + 3 }} 90 {{ $x - 2 }}-10H{{ $x + 3 }}Q{{ $x + $w - 2 }} 90 {{ $x + $w + 1 }} 210Z" class="print-ink" />
    <path d="M{{ $x }} {{ $b + 20 }}Q{{ $x + 14 }} {{ $b + 8 }} {{ $x + 20 }} {{ $b - 14 }}M{{ $x + 11 }} {{ $b + 9 }}L{{ $x + 26 }} {{ $b + 4 }}M{{ $x }} {{ $b + 46 }}Q{{ $x - 14 }} {{ $b + 34 }} {{ $x - 18 }} {{ $b + 12 }}M{{ $x - 11 }} {{ $b + 36 }}L{{ $x - 25 }} {{ $b + 32 }}" class="trace-ink" stroke-width="2.600" stroke-linecap="round" />
@endforeach
<path d="M{{ $stare - 30 }} 210C{{ $stare - 30 }} 150 {{ $stare - 24 }} 92 {{ $stare }} 92S{{ $stare + 30 }} 150 {{ $stare + 30 }} 210Z" class="print-ink" />
<path d="M{{ $stare - 14 }} 116 {{ $stare - 3 }} 122Q{{ $stare - 10 }} 128 {{ $stare - 14 }} 116ZM{{ $stare + 14 }} 116 {{ $stare + 3 }} 122Q{{ $stare + 10 }} 128 {{ $stare + 14 }} 116Z" class="print-paper" />
