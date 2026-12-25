@props(['cast'])

@if ($cast)
    <section class="mt-12 gap-x-8 px-5 sm:px-8 lg:mt-20 lg:grid lg:grid-cols-12">
        <h2 class="mb-3 font-display text-3xl font-extrabold tracking-tight lg:col-span-3">Cast</h2>
        <ul class="border-b border-line lg:col-span-9">
            @foreach ($cast as $member)
                <li class="grid min-h-11 grid-cols-2 items-center gap-x-5 border-t border-line lg:grid-cols-3 lg:gap-x-8">
                    <a href="{{ route('people.show', $member->id) }}" class="py-2 text-lg leading-7 font-bold underline-offset-4 hover:underline">{{ $member->name }}</a>
                    <span class="py-2 lg:col-span-2">{{ $member->character }}</span>
                </li>
            @endforeach
        </ul>
    </section>
@endif
