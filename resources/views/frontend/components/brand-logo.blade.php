@props([
    'variant' => 'light',
    'size' => 'md',
    'linked' => true,
])

@php
    $sizes = [
        'sm' => 'h-8 sm:h-9',
        'md' => 'h-10 sm:h-11',
        'lg' => 'h-12 sm:h-14',
    ];
    $imgHeight = $sizes[$size] ?? $sizes['md'];
    $wrapperClass = $variant === 'dark'
        ? 'inline-flex items-center rounded-[4px] bg-white px-2.5 py-1.5 shadow-xs shrink-0'
        : 'inline-flex items-center shrink-0';
@endphp

@if ($linked)
    <a href="{{ route('home') }}" {{ $attributes->merge(['class' => $wrapperClass.' focus:outline-none']) }} aria-label="ROBOTIC INDIA Home">
        <picture>
            <source srcset="{{ asset(config('robotic.brand.logo')) }}" type="image/webp">
            <img
                src="{{ asset(config('robotic.brand.logo_fallback')) }}"
                alt="ROBOTIC INDIA"
                class="{{ $imgHeight }} w-auto object-contain select-none"
            >
        </picture>
    </a>
@else
    <span {{ $attributes->merge(['class' => $wrapperClass]) }}>
        <picture>
            <source srcset="{{ asset(config('robotic.brand.logo')) }}" type="image/webp">
            <img
                src="{{ asset(config('robotic.brand.logo_fallback')) }}"
                alt="ROBOTIC INDIA"
                class="{{ $imgHeight }} w-auto object-contain select-none"
            >
        </picture>
    </span>
@endif
