@component('errors.page', [
    'code' => 429,
    'heading' => 'Too many requests at once',
    'message' => 'You have reached the limit for now. Wait a minute, then load the page again.',
    'film' => 'The Impatient Queue',
    'genres' => [35 => 'Comedy'],
])
    @slot('actions')
        <x-button :href="url()->current()">Load again</x-button>
    @endslot
@endcomponent
