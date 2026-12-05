@props(['product'])

<article class="group h-full bg-white rounded-[4px] border border-[#E2E6EE] overflow-hidden hover:border-[#0757A6]/50 hover:shadow-xl transition-all duration-300 flex flex-col">
    <a href="{{ route('products.show', $product['slug']) }}" class="relative aspect-square bg-white border-b border-slate-100 overflow-hidden block p-1.5 sm:p-2">
        <picture>
            <source srcset="{{ asset($product['image']) }}" type="image/webp">
            <img
                src="{{ asset($product['image_fallback'] ?? $product['image']) }}"
                alt="{{ $product['name'] }} Kitchen Chimney"
                loading="lazy"
                draggable="false"
                class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-[1.02]"
            >
        </picture>
        <span class="hidden sm:inline-flex absolute top-2.5 left-2.5 items-center rounded-[2px] bg-[#062B59]/95 text-white px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider">
            {{ $product['category_name'] }}
        </span>
        @if (!empty($product['discount_percent']))
            <span class="absolute top-2 right-2 sm:top-2.5 sm:right-2.5 inline-flex items-center rounded-[2px] bg-[#D6A529] text-[#031C3D] px-1.5 sm:px-2 py-0.5 text-[9px] sm:text-[10px] font-extrabold uppercase tracking-wider shadow-xs">
                {{ $product['discount_percent'] }}% OFF
            </span>
        @endif
    </a>

    <div class="p-3 sm:p-4 lg:p-5 flex-1 flex flex-col">
        <div class="flex-1">
            <div class="flex flex-wrap items-center justify-between gap-1">
                <p class="text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.12em] text-[#D6A529]">Model: {{ $product['model'] }}</p>
                <span class="text-[10px] sm:text-[11px] font-semibold text-slate-500">{{ $product['available_sizes'] }}</span>
            </div>

            <h3 class="font-display mt-1 text-sm sm:text-base lg:text-lg font-bold tracking-tight text-[#111318] group-hover:text-[#0757A6] transition-colors leading-snug">
                <a href="{{ route('products.show', $product['slug']) }}">{{ $product['name'] }}</a>
            </h3>

            @if (!empty($product['sale_price_formatted']) && !empty($product['mrp_formatted']))
                <div class="mt-2 flex flex-wrap items-baseline gap-1.5 sm:gap-2">
                    <span class="font-display text-sm sm:text-lg font-extrabold text-[#062B59]">
                        {{ $product['sale_price_formatted'] }}
                    </span>
                    <span class="text-[11px] sm:text-xs text-slate-400 line-through">
                        {{ $product['mrp_formatted'] }}
                    </span>
                </div>
                @if (!empty($product['variants']) && count($product['variants']) > 1)
                    <p class="text-[10px] sm:text-[11px] text-slate-500 mt-0.5">Starting price ({{ count($product['variants']) }} sizes)</p>
                @endif
            @elseif (!empty($product['mrp_formatted']))
                <div class="mt-2 flex flex-wrap items-baseline gap-1.5">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">MRP</span>
                    <span class="font-display text-sm sm:text-lg font-extrabold text-[#062B59]">
                        {{ $product['mrp_formatted'] }}
                    </span>
                </div>
                <p class="text-[10px] sm:text-[11px] text-slate-500 mt-0.5">Incl. of all taxes</p>
            @endif

            <p class="hidden sm:line-clamp-2 mt-2 text-xs leading-relaxed text-slate-600">{{ $product['summary'] }}</p>
        </div>

        <div class="mt-3 sm:mt-4 pt-3 border-t border-slate-100 flex flex-col sm:flex-row items-stretch sm:items-center gap-1.5 sm:gap-2">
            <a
                href="{{ route('products.show', $product['slug']) }}"
                class="flex-1 inline-flex items-center justify-center gap-1 rounded-[2px] bg-[#062B59] hover:bg-[#0757A6] text-white px-2.5 sm:px-3 py-2 text-[10px] sm:text-[11px] font-bold uppercase tracking-wider transition-colors"
            >
                <span>View Details</span>
                <i data-lucide="arrow-right" class="w-3 h-3 sm:w-3.5 sm:h-3.5"></i>
            </a>
            <a
                href="{{ route('contact', ['product' => $product['name']]) }}"
                class="inline-flex items-center justify-center rounded-[2px] border border-[#062B59]/30 hover:border-[#062B59] text-[#062B59] px-2.5 sm:px-3 py-2 text-[10px] sm:text-[11px] font-bold uppercase tracking-wider transition-colors"
            >
                Enquire Now
            </a>
        </div>
    </div>
</article>
