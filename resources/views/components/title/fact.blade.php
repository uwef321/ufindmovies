@props(['label'])

<div class="grid grid-cols-[4rem_1fr] gap-2 border-t border-line py-2">
    <dt class="text-sm leading-6">{{ $label }}</dt>
    <dd class="font-bold">{{ $slot }}</dd>
</div>
