@props(['href' => null, 'variant' => 'primary'])

@php
    $styles = [
        'primary' => 'bg-accent text-on-accent hover:bg-accent-strong',
        'quiet' => 'border border-ink bg-ground text-ink hover:bg-raised',
        'ghost' => 'text-ink underline-offset-4 hover:underline',
    ][$variant];
    $classes = "inline-flex min-h-11 cursor-pointer whitespace-nowrap items-center justify-center gap-2 rounded-control px-5 text-sm font-bold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent disabled:opacity-50 {$styles}";
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'submit'])->class($classes) }}>{{ $slot }}</button>
@endif
