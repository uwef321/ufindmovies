@props(['answers' => null])

@php
    $feeling = old('feeling', $answers?->feeling->value ?? App\Moods\Feeling::Funny->value);
    $company = old('company', $answers?->company->value ?? App\Moods\Company::Friends->value);
    $time = old('time', $answers?->time->value ?? App\Moods\Time::Short->value);
@endphp

<form action="{{ route('mood') }}" {{ $attributes->class('color-field border-b border-ink bg-field px-5 pb-8 pt-6 text-ink sm:px-8 sm:pb-10') }}>
    <p class="mood-sentence font-display font-extrabold">
        I want something
        <x-mood.choice name="feeling" label="What kind of film or show" :choices="App\Moods\Feeling::cases()" :selected="$feeling" />
        to watch
        <x-mood.choice name="company" label="Who is watching" :choices="App\Moods\Company::cases()" :selected="$company" />
        in
        <x-mood.choice name="time" label="How long you have" :choices="App\Moods\Time::cases()" :selected="$time" />
    </p>

    @if ($errors->any())
        <ul role="alert" class="mt-6 font-bold">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <x-button class="mt-8 min-h-14 px-8 text-lg!">Find three titles</x-button>
</form>
