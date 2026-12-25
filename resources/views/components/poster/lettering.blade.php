@props(['title', 'design'])

<div @class([
    'relative hidden flex-col gap-[3cqi] px-[7cqi] @min-[5rem]:flex',
    'pt-[7cqi] pb-[3cqi]' => $design->layout === 'crown',
    'pt-[3cqi] pb-[7cqi]' => $design->layout === 'footing',
    'bg-(--plate-ink) py-[7cqi] text-(--plate-paper)' => $design->layout === 'slab',
    'mx-[6cqi] mt-auto mb-[6cqi] border-[max(1px,0.8cqi)] border-(--plate-ink) bg-(--plate-paper) px-[5cqi] py-[5cqi]' => $design->layout === 'label',
]) aria-hidden="true">
    <p style="font-size: {{ $design->letterSize }}cqi" class="line-clamp-4 pb-[0.12em] font-display leading-[0.98] font-extrabold tracking-tight text-balance">{{ $title->name }}</p>
    <x-poster.small-print :title="$title" />
</div>
