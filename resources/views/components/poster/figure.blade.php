@props(['x', 'y', 'scale' => 1])

<g transform="translate({{ $x }} {{ $y }}) scale({{ $scale }})" {{ $attributes->class('print-ink') }}>
    <circle cy="-43" r="5.500" />
    <path d="M-5-36H5C9-36 10-33 10.500-29L12-14 8.500-13.500 6.500-25 7-14 5.500 0H1L0-14-1 0H-5.500L-7-14-6.500-25-8.500-13.500-12-14-10.500-29C-10-33-9-36-5-36Z" />
</g>
