@component('errors.page', [
    'code' => 500,
    'heading' => 'Something broke on our side',
    'message' => 'The page could not be shown. Your saved titles are kept in this browser and are not affected.',
    'film' => 'Projector Down',
    'genres' => [27 => 'Horror'],
    'bare' => true,
])
    @slot('actions')
        <x-button :href="url('/')">Go to the front page</x-button>
    @endslot
@endcomponent
