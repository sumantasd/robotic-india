@props(['product'])

<article class="group bg-white rounded-[4px] border border-[#E2E6EE] overflow-hidden hover:border-[#0757A6]/50 hover:shadow-xl transition-all duration-300 flex flex-col">
    <a href="{{ route('products.show', $product['slug']) }}" class="relative aspect-[4/5] bg-[#EEF1F5] overflow-hidden block">
        <picture>
            <source srcset="{{ asset($product['image']) }}" type="image/webp">
            <img
                src="{{ asset($product['image_fallback'] ?? $product['image']) }}"
                alt="{{ $product['name'] }} Kitchen Chimney"
                loading="lazy"
                class="w-full h-full object-cover object-top transition-transform duration-500 group-hover:scale-[1.03]"
            >
        </picture>
        <span class="absolute top-3 left-3 inline-flex items-center rounded-[2px] bg-[#062B59]/95 text-white px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider">
            {{ $product['category_name'] }}
        </span>
    </a>

    <div class="p-5 flex-1 flex flex-col">
        <div class="flex-1">
            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#D6A529]">Model: {{ $product['model'] }}</p>
            <h3 class="font-display mt-1 text-lg font-bold tracking-tight text-[#111318] group-hover:text-[#0757A6] transition-colors">
                <a href="{{ route('products.show', $product['slug']) }}">{{ $product['name'] }}</a>
            </h3>
            <p class="mt-2 text-xs sm:text-sm leading-relaxed text-slate-600 line-clamp-2">{{ $product['summary'] }}</p>

            @if (!empty($product['features']))
                <div class="mt-4 flex flex-wrap gap-1.5">
                    @foreach (array_slice($product['features'], 0, 3) as $feature)
                        <span class="inline-flex items-center rounded-[2px] bg-[#F7F8FA] border border-[#E2E6EE] px-2 py-0.5 text-[11px] font-medium text-[#252B35]">
                            {{ $feature }}
                        </span>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="mt-5 pt-4 border-t border-slate-100 flex items-center gap-2">
            <a
                href="{{ route('products.show', $product['slug']) }}"
                class="flex-1 inline-flex items-center justify-center gap-1.5 rounded-[2px] bg-[#062B59] hover:bg-[#0757A6] text-white px-3.5 py-2.5 text-[11px] font-bold uppercase tracking-wider transition-colors"
            >
                <span>View Details</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
            <a
                href="{{ route('contact', ['product' => $product['name']]) }}"
                class="inline-flex items-center justify-center rounded-[2px] border border-[#062B59]/30 hover:border-[#062B59] text-[#062B59] px-3.5 py-2.5 text-[11px] font-bold uppercase tracking-wider transition-colors"
            >
                Enquire Now
            </a>
        </div>
    </div>
</article>
