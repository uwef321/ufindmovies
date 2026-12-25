@props(['dice'])

@php
    $tilt = $dice->between('tilt', -18, 18);
    $wink = $dice->between('wink', 0, 1);
@endphp

<circle cx="{{ $dice->between('x', 84, 116) }}" cy="{{ $dice->between('y', 88, 112) }}" r="88" class="print-spot" />
<g transform="rotate({{ $tilt }} 100 100)">
    <path d="M28 104H172A72 72 0 0 1 28 104Z" class="print-ink" />
    <path d="M40 104H160V112Q100 126 40 112Z" class="print-paper" />
    <path d="M70 104V118M100 104V121M130 104V118" class="trace-ink" stroke-width="2" />
    <path d="M62 158A44 32 0 0 1 138 158 72 72 0 0 1 62 158Z" class="print-tint" />
    <path d="M38 70A22 22 0 0 1 82 70Z" class="print-ink" />
    @if ($wink)
        <path d="M120 66Q140 48 162 66" class="trace-ink" stroke-width="8" stroke-linecap="round" />
    @else
        <path d="M118 70A22 22 0 0 1 162 70Z" class="print-ink" />
    @endif
    <circle cx="20" cy="92" r="17" class="print-tint" />
    <circle cx="180" cy="92" r="17" class="print-tint" />
</g>
