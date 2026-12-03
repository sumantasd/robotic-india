@props(['faqs' => []])

<div x-data="{ openIndex: 0 }" class="space-y-3 max-w-3xl mx-auto">
    @foreach ($faqs as $idx => $faq)
        <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden transition-colors" :class="openIndex === {{ $idx }} ? 'border-[#0757A6]/40 shadow-xs' : ''">
            <button
                type="button"
                @click="openIndex = openIndex === {{ $idx }} ? null : {{ $idx }}"
                class="w-full px-6 py-4.5 text-left flex items-center justify-between gap-4 cursor-pointer"
                :aria-expanded="(openIndex === {{ $idx }}).toString()"
            >
                <div>
                    @if (!empty($faq['category']))
                        <span class="block text-[11px] font-semibold uppercase tracking-wider text-[#D6A529] mb-0.5">{{ $faq['category'] }}</span>
                    @endif
                    <span class="text-sm sm:text-base font-bold text-[#111318]">{{ $faq['question'] }}</span>
                </div>
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#F7F8FA] text-[#062B59] shrink-0 transition-transform duration-200" :class="openIndex === {{ $idx }} ? 'rotate-180 bg-[#062B59] text-white' : ''">
                    <i data-lucide="chevron-down" class="w-4 h-4"></i>
                </span>
            </button>
            <div x-show="openIndex === {{ $idx }}" x-collapse x-cloak class="px-6 pb-5 text-sm leading-relaxed text-slate-600 border-t border-slate-100 pt-3">
                {{ $faq['answer'] }}
            </div>
        </div>
    @endforeach
</div>
