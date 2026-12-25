@props(['dice'])

@php
    $tilt = $dice->between('tilt', -34, 34);
    $radius = $dice->between('radius', 40, 54);
    $reach = $radius + 36;
    $bands = $dice->between('bands', 3, 5);
@endphp

@foreach (range(1, 14) as $star)
    <circle cx="{{ $dice->between("sx{$star}", 6, 194) }}" cy="{{ $dice->between("sy{$star}", 6, 194) }}" r="{{ $dice->between("sr{$star}", 6, 18) / 10 }}" class="print-ink" />
@endforeach
<circle cx="100" cy="100" r="{{ $reach + 6 }}" stroke-width="1.200" class="trace-ink" />
<circle cx="{{ 100 + $reach * 0.76 }}" cy="{{ 100 - $reach * 0.76 }}" r="{{ $dice->between('satellite', 8, 13) }}" class="print-tint" />
<g transform="rotate({{ $tilt }} 100 100)">
    <ellipse cx="100" cy="100" rx="{{ $reach }}" ry="19" stroke-width="8" class="trace-ink" />
    <circle cx="100" cy="100" r="{{ $radius }}" class="print-paper" />
    <circle cx="100" cy="100" r="{{ $radius }}" class="print-tint" />
    @foreach (range(1, $bands) as $band)
        @php($y = -$radius + $band * 2 * $radius / ($bands + 1))
        @php($half = round(sqrt($radius ** 2 - $y ** 2), 1))
        <path d="M{{ 100 - $half }} {{ round(100 + $y, 1) }}A{{ $radius * 2 }} {{ $radius }} 0 0 0 {{ 100 + $half }} {{ round(100 + $y, 1) }}" stroke-width="{{ $dice->between("band{$band}", 3, 9) }}" class="trace-spot" />
    @endforeach
    <path d="M{{ 100 - $reach }} 100A{{ $reach }} 19 0 0 0 {{ 100 + $reach }} 100" stroke-width="8" class="trace-ink" />
</g>
