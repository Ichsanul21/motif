@props(['name' => 'arrow', 'size' => 16])

<svg
    {{ $attributes->merge(['class' => 'icon']) }}
    width="{{ $size }}"
    height="{{ $size }}"
    viewBox="0 0 16 16"
    fill="none"
    aria-hidden="true"
    focusable="false"
>
    @switch($name)
        @case('arrow')
            <path d="M1 8h13M9 3l5 5-5 5" stroke="currentColor" stroke-width="1.6" />
            @break
        @case('arrow-up-right')
            <path d="M4 12 12 4M5.5 4H12v6.5" stroke="currentColor" stroke-width="1.6" />
            @break
        @case('play')
            <path d="M2.5 1.2l8.3 4.8-8.3 4.8z" fill="currentColor" />
            @break
        @case('chevron')
            <path d="M3 6l5 5 5-5" stroke="currentColor" stroke-width="1.6" />
            @break
        @case('mail')
            <path d="M2 4h12v8H2zM2 4l6 5 6-5" stroke="currentColor" stroke-width="1.4" />
            @break
        @case('phone')
            <path d="M3 2h3l1.5 4-2 1.2a9 9 0 0 0 5.3 5.3L12 10.5 16 12v3a1 1 0 0 1-1 1A13 13 0 0 1 2 3a1 1 0 0 1 1-1Z" stroke="currentColor" stroke-width="1.3" />
            @break
        @case('pin')
            <path d="M8 15s5-4.6 5-8.5A5 5 0 0 0 3 6.5C3 10.4 8 15 8 15Z" stroke="currentColor" stroke-width="1.3" />
            <circle cx="8" cy="6.5" r="1.8" stroke="currentColor" stroke-width="1.3" />
            @break
        @case('clock')
            <circle cx="8" cy="8" r="6.2" stroke="currentColor" stroke-width="1.3" />
            <path d="M8 4.5V8l2.5 1.5" stroke="currentColor" stroke-width="1.3" />
            @break
        @case('whatsapp')
            <path d="M2.5 3.2A7 7 0 1 0 13.5 12l-1.7.6-1-2.4 1.2-1a4.5 4.5 0 1 1-1.7 1.7" stroke="currentColor" stroke-width="1.3" />
            @break
        @default
            <path d="M1 8h13M9 3l5 5-5 5" stroke="currentColor" stroke-width="1.6" />
    @endswitch
</svg>
