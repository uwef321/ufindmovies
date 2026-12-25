@props(['heading'])

<div {{ $attributes->class('max-w-xl') }}>
    <p class="text-2xl font-extrabold tracking-tight">{{ $heading }}</p>
    <div class="mt-2">{{ $slot }}</div>
    @isset($action)
        <div class="mt-5">{{ $action }}</div>
    @endisset
</div>
