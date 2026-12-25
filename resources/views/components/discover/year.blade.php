@props(['name', 'label', 'value' => null])

<label {{ $attributes->class('filter-cell') }}>
    <span class="text-sm">{{ $label }}</span>
    <input type="number" name="{{ $name }}" value="{{ $value }}" min="1900" max="{{ now()->year + 5 }}" inputmode="numeric" placeholder="Any" class="filter-control placeholder:text-muted">
</label>
