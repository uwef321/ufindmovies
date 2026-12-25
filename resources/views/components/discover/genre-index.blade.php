@props(['genres'])

<ul {{ $attributes->class('columns-2 gap-8 sm:columns-3 lg:columns-4') }}>
    @foreach ($genres->sort() as $id => $name)
        <li class="break-inside-avoid">
            <a href="{{ route('discover', ['genre' => $id]) }}" class="inline-flex min-h-11 items-center text-lg font-bold underline-offset-4 hover:underline">{{ $name }}</a>
        </li>
    @endforeach
</ul>
