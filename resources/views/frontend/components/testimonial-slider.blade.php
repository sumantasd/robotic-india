@props(['testimonials' => []])

@if (empty($testimonials))
    <div class="rounded-2xl border border-dashed border-slate-300 bg-[#F7F8FA] p-8 sm:p-10 text-center max-w-3xl mx-auto">
        <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-[#062B59]/10 text-[#062B59]">
            <i data-lucide="message-square-quote" class="w-6 h-6"></i>
        </span>
        <h3 class="mt-4 text-lg font-bold text-[#111318]">Verified Customer Voices</h3>
        <p class="mt-2 text-sm text-slate-600 max-w-xl mx-auto">
            Approved customer reviews will appear here once published by the ROBOTIC INDIA Admin team. We never display fabricated customer names or reviews.
        </p>
        <div class="mt-5">
            <x-frontend::button :href="route('customer-stories')" variant="outline" size="sm">
                <span>View Customer Stories</span>
            </x-frontend::button>
        </div>
    </div>
@else
    <div x-data="{ current: 0, total: {{ count($testimonials) }} }" class="relative max-w-4xl mx-auto">
        <div class="overflow-hidden rounded-2xl bg-white border border-slate-200 p-8 sm:p-10 shadow-xs">
            @foreach ($testimonials as $index => $item)
                <div x-show="current === {{ $index }}" x-transition.opacity>
                    <p class="text-base sm:text-lg leading-relaxed text-[#252B35]">“{{ $item['quote'] }}”</p>
                    <div class="mt-6 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-bold text-[#111318]">{{ $item['name'] }}</p>
                            <p class="text-xs text-slate-500">{{ $item['location'] ?? '' }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif
