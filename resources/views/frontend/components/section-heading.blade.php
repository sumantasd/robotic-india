@props([
    'eyebrow' => null,
    'title',
    'subtitle' => null,
    'align' => 'center',
    'dark' => false,
])

<div class="{{ $align === 'center' ? 'text-center mx-auto max-w-3xl' : 'max-w-2xl' }}">
    @if ($eyebrow)
        <p class="text-xs font-bold uppercase tracking-[0.22em] {{ $dark ? 'text-[#F1D477]' : 'text-[#D6A529]' }}">
            {{ $eyebrow }}
        </p>
    @endif
    <h2 class="mt-2.5 text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight {{ $dark ? 'text-white' : 'text-[#111318]' }}">
        {{ $title }}
    </h2>
    @if ($subtitle)
        <p class="mt-3 text-sm sm:text-base leading-relaxed {{ $dark ? 'text-slate-300' : 'text-slate-600' }}">
            {{ $subtitle }}
        </p>
    @endif
</div>
