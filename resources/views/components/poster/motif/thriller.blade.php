@props(['dice'])

@php
    $turn = $dice->pick('turn', [-9, -7, 7, 9]);
    $square = $dice->between('square', 0, 1);
@endphp

@foreach (range(0, 8) as $step)
    @php($size = round(270 * 0.76 ** $step, 1))
    <rect x="{{ 100 - $size / 2 }}" y="{{ 104 - $size / 2 }}" width="{{ $size }}" height="{{ $size }}" rx="{{ $square ? 0 : $size / 2 }}" transform="rotate({{ $step * $turn }} 100 104) translate({{ $step * $dice->between('drift', -2, 2) }} 0)" @class([
        'print-paper' => $step % 2 === 0,
        'print-ink' => $step % 4 === 1,
        'print-tint' => $step % 4 === 3,
    ]) />
@endforeach
<x-poster.figure x="100" y="150" scale="1.700" class="stroke-(--plate-paper) stroke-2 [paint-order:stroke]" />
