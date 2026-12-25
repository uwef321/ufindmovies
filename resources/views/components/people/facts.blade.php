@props(['person'])

@php
    $birthday = $person->birthday && \Illuminate\Support\Carbon::canBeCreatedFromFormat($person->birthday, 'Y-m-d')
        ? \Illuminate\Support\Carbon::parse($person->birthday)->format('j F Y')
        : $person->birthday;
    $facts = array_filter([
        'Born' => $birthday,
        'From' => $person->birthplace,
        'Listed in' => trans_choice('{0}|{1} 1 title|[2,*] :count titles', $person->credits->count()),
    ]);
@endphp

<dl {{ $attributes->class('self-start') }}>
    @foreach ($facts as $term => $fact)
        <div class="border-t border-line py-2 last:border-b">
            <dt class="text-sm">{{ $term }}</dt>
            <dd class="font-bold">{{ $fact }}</dd>
        </div>
    @endforeach
</dl>
