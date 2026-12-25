@props(['person', 'credits'])

<section aria-labelledby="filmography" {{ $attributes }}>
    <h2 id="filmography" class="font-display text-3xl font-extrabold tracking-tight">Filmography</h2>

    @if ($credits->isEmpty())
        <p class="mt-3 text-lg">No films or shows are listed for {{ $person->name }}.</p>
    @else
        <ol class="mt-3 border-b border-line">
            @foreach ($credits as $title)
                <x-people.credit :title="$title" :person="$person" />
            @endforeach
        </ol>
    @endif
</section>
