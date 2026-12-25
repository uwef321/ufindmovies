@props(['style'])

@switch ($style)
    @case('shirt')
        <path d="M54 206-30 238V262H230V244L120 212Z" class="cut-black" />
        <path d="M52 200Q80 220 111 204L126 224 108 246 90 226 56 222Z" class="cut-face" />
        @break
    @case('roll')
        <path d="M50 194Q80 212 113 194L120 216Q190 226 230 262H-30Q0 224 48 216Z" class="cut-black" />
        <path d="M49 212Q82 230 119 212L120 217Q82 236 48 217Z" class="cut-ground" />
        @break
    @case('lapel')
        <path d="M54 202-30 236V262H230V246L120 214 113 206 112 262 78 222Z" class="cut-black" />
        @break
    @case('scarf')
        <path d="M-30 244Q80 196 230 250V262H-30Z" class="cut-black" />
        <path d="M46 198Q80 184 116 200L124 218Q80 240 40 218Z" class="cut-face" />
        <path d="M94 226 120 220 136 262H100Z" class="cut-face" />
        <path d="M42 210Q80 228 120 208L122 213Q80 234 41 216Z" class="cut-black" />
        @break
@endswitch
