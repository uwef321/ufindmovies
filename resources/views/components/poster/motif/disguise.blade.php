@props(['dice'])

@php
    $tilt = $dice->between('tilt', -10, 10);
    $curl = $dice->between('curl', 6, 22);
@endphp

<path d="M0 0H200V{{ $dice->between('split', 88, 120) }}H0Z" class="print-tint" />
<g transform="rotate({{ $tilt }} 100 100)">
    <path d="M52 66C50 18 72 10 100 10S150 18 148 66L186 70Q188 82 172 82H28Q12 82 14 70Z" class="print-ink" />
    <path d="M51 58H149" stroke-width="7" class="trace-paper" />
    <g stroke-width="7" class="trace-ink">
        <circle cx="68" cy="112" r="21" class="fill-(--plate-paper)" />
        <circle cx="132" cy="112" r="21" class="fill-(--plate-paper)" />
        <path d="M89 108Q100 100 111 108" />
    </g>
    <circle cx="{{ $dice->between('look', 60, 76) }}" cy="112" r="7" class="print-ink" />
    <circle cx="{{ $dice->between('look', 60, 76) + 64 }}" cy="112" r="7" class="print-ink" />
    <path d="M100 152C88 140 66 144 58 160 50 172 34 172 26 {{ 160 - $curl }} 24 186 46 196 66 190 84 186 96 176 100 166 104 176 116 186 134 190 154 196 176 186 174 {{ 160 - $curl }} 166 172 150 172 142 160 134 144 112 140 100 152Z" class="print-ink" />
</g>
