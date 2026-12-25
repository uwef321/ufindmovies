<footer class="mt-20 flex flex-wrap items-center justify-between gap-4 border-t border-line px-5 py-6 text-sm sm:px-8">
    <x-logo />
    @if (config('services.tmdb.token'))
        <p>This product uses the TMDB API but is not endorsed or certified by TMDB.</p>
    @endif
</footer>
