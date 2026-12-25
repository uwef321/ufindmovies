@props(['title'])

<x-button type="button" variant="quiet" data-share="{{ $title->url() }}" data-share-title="{{ $title->name }}">Share</x-button>
<p role="status" class="text-sm font-bold" data-share-status></p>
