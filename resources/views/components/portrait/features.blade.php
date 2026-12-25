@props(['glasses' => false])

<path d="M122 99Q132 91 143 96" stroke-width="3.200" stroke-linecap="round" class="trace-ink" />
<path d="M124 110Q132 102 141 107 139 114 131 114 127 113 124 110Z" class="print-paper" />
<path d="M124 110Q132 102 141 107" stroke-width="2" stroke-linecap="round" class="trace-ink" />
<path d="M134 105.500A4.500 4.500 0 0 0 139.500 113Q141 110 141 107 138 104.500 134 105.500Z" class="print-ink" />
<path d="M148 137Q142 137 143 131M151 148Q143 147 138 150" stroke-width="1.700" stroke-linecap="round" class="trace-ink" />
<path d="M92 112C84 106 76 112 78 122S84 140 91 138 93 128 95 124 98 116 92 112Z" class="print-paper" />
<path d="M92 112C84 106 76 112 78 122S84 140 91 138 93 128 95 124 98 116 92 112ZM90 118C84 116 82 122 85 128" stroke-width="1.600" stroke-linecap="round" class="trace-ink" />
@if ($glasses)
    <path d="M118 104H146V112A12 12 0 0 1 120 114ZM118 106 88 112" stroke-width="2.600" stroke-linejoin="round" class="trace-ink" />
@endif
