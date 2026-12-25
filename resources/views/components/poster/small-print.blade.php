@props(['title'])

@php
    $cast = collect($title->cast)->take(3)->pluck('name')->join(', ');
@endphp

<div class="hidden border-t border-current pt-[2cqi] text-[3.6cqi] leading-snug font-medium @min-[13rem]:block">
    <p class="flex justify-between gap-[3cqi]">
        <span>{{ collect($title->genres)->take(2)->join(', ') }}</span>
        <span>{{ $title->year }}</span>
    </p>
    @if ($cast)
        <p class="hidden @min-[17rem]:block">With {{ $cast }}</p>
    @endif
</div>
