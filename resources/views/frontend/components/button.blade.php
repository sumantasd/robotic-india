@props([
    'href' => null,
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
])

@php
    $base = 'inline-flex items-center justify-center gap-2 rounded-full font-semibold transition-all duration-200 cursor-pointer focus:outline-none focus:ring-2 focus:ring-offset-2';
    $variants = [
        'primary' => 'bg-[#062B59] text-white hover:bg-[#0757A6] focus:ring-[#0757A6] shadow-sm',
        'gold' => 'bg-[#D6A529] text-[#031C3D] hover:bg-[#F1D477] focus:ring-[#D6A529] shadow-sm',
        'outline' => 'border border-[#062B59] text-[#062B59] hover:bg-[#062B59] hover:text-white focus:ring-[#062B59]',
        'outline-light' => 'border border-white/40 text-white hover:bg-white hover:text-[#031C3D] focus:ring-white',
        'ghost' => 'text-[#062B59] hover:bg-[#F7F8FA]',
    ];
    $sizes = [
        'sm' => 'px-4 py-2 text-xs',
        'md' => 'px-6 py-3 text-sm',
        'lg' => 'px-7 py-3.5 text-sm sm:text-base',
    ];
    $classes = $base.' '.($variants[$variant] ?? $variants['primary']).' '.($sizes[$size] ?? $sizes['md']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
