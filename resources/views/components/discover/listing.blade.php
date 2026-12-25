@props(['titles'])

<div class="listing-row listing-head border-b border-ink py-2 text-sm" aria-hidden="true">
    <span class="listing-name">Title</span>
    <span class="listing-year">Year</span>
    <span class="listing-length">Length</span>
    <span class="listing-genre">Genre</span>
    <span class="listing-rating">Rating</span>
</div>
<ul {{ $attributes }}>
    @foreach ($titles as $title)
        <x-discover.row :title="$title" />
    @endforeach
</ul>
