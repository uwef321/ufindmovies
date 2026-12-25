@component('errors.page', [
    'code' => 404,
    'heading' => 'Nothing is listed at this address',
    'message' => 'The link may be old, or the title may have left the catalogue. Try searching for it by name.',
    'film' => 'The Missing Reel',
    'genres' => [9648 => 'Mystery'],
])
    @slot('actions')
        <x-button :href="route('discover')">Browse the listings</x-button>
        <x-button :href="route('search')" variant="ghost">Search</x-button>
    @endslot
@endcomponent
