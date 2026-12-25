@props(['dice'])

@php
    $x = $dice->between('x', 88, 112);
    $tilt = $dice->between('tilt', -14, 14);
    $side = $dice->pick('side', [-1, 1]);
@endphp

<path d="M0 {{ $dice->between('stripe', 120, 150) }}H200V210H0Z" class="print-spot" />
<circle cx="{{ $x + $side * 26 }}" cy="{{ $dice->between('y', 70, 104) }}" r="{{ $dice->between('disc', 54, 68) }}" class="print-tint" />
<g transform="rotate({{ $tilt }} 100 100)" class="trace-ink" stroke-width="4.800" stroke-linecap="round">
    @foreach (range(1, 9) as $ridge)
        @php($radius = $ridge * 8)
        <path d="M{{ $x - $radius }} {{ 106 + $ridge * 6 }}V{{ 102 - $ridge }}A{{ $radius }} {{ $radius * 1.15 }} 0 0 1 {{ $x + $radius }} {{ 102 - $ridge }}V{{ 106 + $ridge * $dice->between("drop{$ridge}", 5, 9) }}" pathLength="100" stroke-dasharray="{{ $dice->between("cut{$ridge}", 18, 70) }} 4 {{ $dice->between("run{$ridge}", 12, 30) }} 4" />
    @endforeach
    <path d="M{{ $x }} 100V148M{{ $x - 12 }} 160Q{{ $x }} 168 {{ $x + 14 }} 158M{{ $x - 24 }} 172Q{{ $x }} 186 {{ $x + 28 }} 170" />
</g>
