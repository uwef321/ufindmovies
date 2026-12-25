@component('errors.page', [
    'code' => 503,
    'heading' => 'Closed for maintenance',
    'message' => 'Ufindmovies is being updated. Load the page again in a few minutes.',
    'film' => 'Back After Repairs',
    'genres' => [53 => 'Thriller'],
    'bare' => true,
])
    @slot('actions')
        <x-button :href="url()->current()">Load again</x-button>
    @endslot
@endcomponent
