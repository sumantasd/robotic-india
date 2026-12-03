@props([
    'icon' => 'sparkles',
    'title',
    'description',
    'badge' => null,
])

<div class="bg-white rounded-2xl border border-slate-200/90 p-6 hover:border-[#0757A6]/30 hover:shadow-lg transition-all duration-300">
    <div class="flex items-start justify-between gap-3">
        <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-[#062B59]/8 text-[#062B59]">
            <i data-lucide="{{ $icon }}" class="w-6 h-6"></i>
        </span>
        @if ($badge)
            <span class="inline-flex items-center rounded-full bg-[#F1D477]/25 border border-[#D6A529]/40 px-2.5 py-0.5 text-[11px] font-semibold text-[#062B59]">
                {{ $badge }}
            </span>
        @endif
    </div>
    <h3 class="mt-4 text-base font-bold text-[#111318]">{{ $title }}</h3>
    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $description }}</p>
</div>
