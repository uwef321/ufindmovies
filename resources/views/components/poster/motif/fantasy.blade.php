@props(['dice'])

@php
    $moon = $dice->between('moon', 78, 122);
    $turn = $dice->between('turn', -30, 30);
    $tower = $dice->between('tower', 64, 136);
@endphp

<circle cx="{{ $moon }}" cy="82" r="76" class="print-spot" />
<path d="M{{ $moon }} 18A64 64 0 1 0 {{ $moon + 60 }} 104 50 50 0 1 1 {{ $moon }} 18Z" transform="rotate({{ $turn }} {{ $moon }} 82)" class="print-tint" />
@foreach (range(1, 9) as $star)
    <path d="M0-7 1.500-1.500 7 0 1.500 1.500 0 7-1.500 1.500-7 0-1.500-1.500Z" transform="translate({{ $dice->between("sx{$star}", 12, 188) }} {{ $dice->between("sy{$star}", 10, 110) }}) scale({{ $dice->between("ss{$star}", 5, 14) / 10 }})" class="print-ink" />
@endforeach
<path d="M-10 172Q{{ $tower }} 128 210 176V210H-10Z" class="print-ink" />
<g transform="translate({{ $tower }} 160)">
    <path d="M-30 0V-34H-34L-24-60-14-34H-12V-54H-17L0-96 17-54H12V-26H15L25-50 35-26H31V0Z" class="print-ink" />
    <path d="M-4 0V-10A4 4 0 0 1 4-10V0ZM-3-36V-44H3V-36ZM-25-18V-26H-20V-18ZM21-10V-18H26V-10Z" class="print-paper" />
</g>
<path d="M{{ $tower }} 160Q{{ $tower - 40 }} 176 {{ $tower }} 186T{{ $tower - 10 }} 212" class="trace-paper" stroke-width="4" />
