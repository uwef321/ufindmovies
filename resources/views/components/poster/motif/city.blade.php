@props(['dice'])

<circle cx="{{ $dice->between('moon', 50, 150) }}" cy="{{ $dice->between('height', 44, 72) }}" r="{{ $dice->between('size', 30, 44) }}" class="print-tint" />
@foreach (range(0, 6) as $block)
    <path d="M{{ $block * 30 - 6 }} 210V{{ $dice->between("far{$block}", 56, 130) }}H{{ $block * 30 + 20 }}V210Z" class="print-spot" />
@endforeach
@foreach (range(0, 4) as $block)
    @php($x = $block * 42 - 6)
    @php($top = $dice->between("near{$block}", 84, 146))
    <path d="M{{ $x }} 210V{{ $top }}H{{ $x + 36 }}V210Z" class="print-ink" />
    <path d="M{{ $x + 9 }} {{ $top + 10 }}V206M{{ $x + 18 }} {{ $top + 10 }}V206M{{ $x + 27 }} {{ $top + 10 }}V206" stroke-width="4" stroke-dasharray="{{ $dice->pick("lights{$block}", ['5 7', '5 19 5 7', '5 7 5 31']) }}" class="trace-paper" />
@endforeach
