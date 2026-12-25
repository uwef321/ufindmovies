@props(['dice'])

@php
    $petals = $dice->pick('petals', [5, 6, 7, 8]);
    $reach = $dice->between('reach', 42, 50);
    $width = $dice->between('width', 17, 24);
    $sway = $dice->between('sway', -34, 34);
@endphp

<path d="M100 84Q{{ 100 + $sway }} 150 {{ 100 + $sway / 2 }} 212" class="trace-ink" stroke-width="6" />
<path d="M{{ 100 + $sway * 0.6 }} 176Q{{ 140 + $sway }} 128 {{ 172 + $sway / 2 }} 146 {{ 150 + $sway }} 182 {{ 100 + $sway * 0.6 }} 176ZM{{ 100 + $sway * 0.6 }} 192Q{{ 60 + $sway }} 146 {{ 28 + $sway / 2 }} 166 {{ 52 + $sway }} 200 {{ 100 + $sway * 0.6 }} 192Z" class="print-ink" />
@foreach (range(1, $petals) as $petal)
    <ellipse cx="100" cy="{{ 84 - $reach + 6 }}" rx="{{ $width }}" ry="{{ $reach - 8 }}" transform="rotate({{ round(360 / $petals * $petal, 1) }} 100 84)" class="print-spot" />
    <ellipse cx="100" cy="{{ 84 - $reach + 14 }}" rx="{{ $width - 5 }}" ry="{{ $reach - 14 }}" transform="rotate({{ round(360 / $petals * ($petal + 0.5), 1) }} 100 84)" class="print-tint" />
@endforeach
<circle cx="100" cy="84" r="15" class="print-ink" />
<circle cx="100" cy="84" r="9" stroke-width="3" stroke-linecap="round" pathLength="8" stroke-dasharray="0.010 0.990" class="trace-paper" />
