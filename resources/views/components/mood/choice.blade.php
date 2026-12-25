@props(['name', 'label', 'choices', 'selected'])

<select name="{{ $name }}" aria-label="{{ $label }}" {{ $attributes->class('mood-choice') }}>
    @foreach ($choices as $choice)
        <option value="{{ $choice->value }}" @selected($choice->value === $selected)>{{ $choice->phrase() }}</option>
    @endforeach
</select>
