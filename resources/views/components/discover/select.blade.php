@props(['name', 'label', 'options', 'selected' => null, 'placeholder' => null])

<label {{ $attributes->class('filter-cell') }}>
    <span class="text-sm">{{ $label }}</span>
    <select name="{{ $name }}" class="filter-control cursor-pointer">
        @if ($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $value => $text)
            <option value="{{ $value }}" @selected((string) $value === (string) $selected)>{{ $text }}</option>
        @endforeach
    </select>
</label>
