@props(['dice'])

@php
    $climb = $dice->pick('climb', [1, -1]);
    $rise = $dice->between('rise', 17, 21);
    $lamp = $dice->between('lamp', 34, 48);
    $treads = fn (int $x, int $y): string => collect(range(0, 7))
        ->map(fn (int $step): string => 'H'.($x + $step * 24).'V'.($y - ($step + 1) * $rise))
        ->implode('');
@endphp

<g transform="matrix({{ $climb }} 0 0 1 {{ $climb === 1 ? 0 : 200 }} 0)">
    <circle cx="148" cy="54" r="{{ $lamp }}" class="print-tint" />
    <path d="M-10 210V190{{ $treads(14, 190) }} H210V210Z" class="print-ink" />
    <path d="M-10 210V204{{ $treads(40, 204) }} H210V210Z" class="print-spot mix-blend-normal" />
    <x-poster.figure x="148" :y="190 - 6 * $rise" />
    <x-poster.figure x="52" :y="190 - 2 * $rise" scale="1.300" />
</g>
