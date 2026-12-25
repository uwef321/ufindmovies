<x-layout :title="$title->name">
    <article>
        <x-title.heading :title="$title" />

        <div class="grid grid-cols-[2fr_3fr] gap-x-5 gap-y-8 px-5 pt-5 sm:px-8 sm:pt-8 lg:grid-cols-12 lg:gap-x-8">
            <x-poster :title="$title" class="self-start lg:col-span-3" />
            <x-title.facts :title="$title" class="lg:col-span-3" />
            <x-title.synopsis :title="$title" class="col-span-2 lg:col-span-6" />
        </div>

        <x-title.cast :cast="$title->cast" />
        <x-title.gallery :title="$title" />
        <x-title.similar :titles="$similar" />
    </article>
</x-layout>
