@component('errors.page', [
    'code' => 419,
    'heading' => 'This page was open too long',
    'message' => 'Your session ended before the form was sent. Go back, reload the page and send it again.',
    'film' => 'The Long Interval',
    'genres' => [18 => 'Drama'],
])
    @slot('actions')
        <x-button :href="url()->previous(route('home'))">Go back</x-button>
    @endslot
@endcomponent
