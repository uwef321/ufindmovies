@props(['dice'])

@php
    $spot = $dice->between('spot', 82, 118);
    $gap = $dice->between('gap', 34, 48);
@endphp

<path d="M{{ $spot - 8 }}-10H{{ $spot + 8 }}L160 166H40Z" class="print-spot" />
<path d="M0 166H200V210H0Z" class="print-ink" />
<ellipse cx="100" cy="172" rx="60" ry="13" class="print-paper" />
<path d="M80 172V104H86V132H116V172H110V142H86V172Z" class="print-ink" />
@foreach ([-1, 1] as $side)
    <g transform="matrix({{ $side }} 0 0 1 100 0)">
        <path d="M{{ $gap - 14 }}-10Q{{ $gap + 6 }} 70 {{ $gap + 30 }} 104L{{ $gap + 22 }} 182H110V-10Z" class="print-tint mix-blend-normal" />
        <path d="M{{ $gap + 6 }}-10Q{{ $gap + 24 }} 60 {{ $gap + 36 }} 104L{{ $gap + 33 }} 182M{{ $gap + 26 }}-10Q{{ $gap + 40 }} 60 {{ $gap + 44 }} 104V182" stroke-width="3" class="trace-ink" />
    </g>
@endforeach
