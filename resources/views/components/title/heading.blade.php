<header {{ $attributes->class('color-field border-b border-ink bg-field px-5 pt-3 pb-5 sm:px-8 sm:pb-8') }}>
    <div class="@container">
        <h1 class="title-name font-display font-extrabold tracking-tighter text-balance wrap-break-word" style="--line-width: {{ round($lineWidth() * 1.03, 2) }}">{{ $title->name }}</h1>
    </div>
</header>
