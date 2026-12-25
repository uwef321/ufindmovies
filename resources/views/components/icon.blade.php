@props(['name'])

@php
    $paths = [
        'arrow-left' => 'M19 12H5m6-6-6 6 6 6',
        'arrow-right' => 'M5 12h14m-6-6 6 6-6 6',
        'bell' => 'M6 9a6 6 0 1 1 12 0c0 6 2 7 2 7H4s2-1 2-7m4 11a2 2 0 0 0 4 0',
        'bookmark' => 'M6 3h12v18l-6-4.5L6 21z',
        'check' => 'm5 12 5 5L20 7',
        'close' => 'M6 6l12 12M18 6 6 18',
        'compass' => 'M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18m4 5-2.5 5.5L8 16l2.500-5.500z',
        'dice' => 'M4 4h16v16H4zM9 9h.01M15 15h.01M15 9h.01M9 15h.01',
        'down' => 'M7 4v11l-3 0m3-11h10l3 7v3h-6l1 5c0 1-1 2-2 2l-5-7',
        'filter' => 'M4 6h16M7 12h10m-7 6h4',
        'heart' => 'M12 20s-8-5-8-11a4.500 4.500 0 0 1 8-2.800A4.500 4.500 0 0 1 20 9c0 6-8 11-8 11',
        'home' => 'M4 11 12 4l8 7v9h-5v-6H9v6H4z',
        'image' => 'M4 5h16v14H4zm0 11 5-5 4 4 3-3 4 4M15 9h.01',
        'message' => 'M4 5h16v11H9l-5 4z',
        'more' => 'M5 12h.01M12 12h.01M19 12h.01',
        'play' => 'M7 4v16l13-8z',
        'plus' => 'M12 5v14M5 12h14',
        'search' => 'M11 4a7 7 0 1 0 0 14 7 7 0 0 0 0-14m5 12 4 4',
        'send' => 'M4 12 20 4l-5 16-4-7z',
        'star' => 'm12 3 2.700 5.800 6.300.800-4.600 4.300 1.200 6.200L12 17l-5.600 3.100 1.200-6.200L3 9.600l6.300-.800z',
        'trash' => 'M4 7h16M9 7V4h6v3m3 0-1 13H7L6 7',
        'up' => 'M7 20V9l4-6c1 0 2 1 2 2l-1 5h6c1 0 2 1 2 2l-2 8zm0 0H4V9h3',
        'user' => 'M12 4a4 4 0 1 0 0 8 4 4 0 0 0 0-8M4 21c0-4 4-6 8-6s8 2 8 6',
    ];
@endphp

<svg {{ $attributes->class('size-5 shrink-0') }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <path d="{{ $paths[$name] }}" />
</svg>
