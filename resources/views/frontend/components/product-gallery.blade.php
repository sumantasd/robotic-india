@props(['product'])

<div class="space-y-4">
    <div class="relative aspect-[4/5] rounded-[4px] bg-[#EEF1F5] border border-[#E2E6EE] overflow-hidden">
        <picture>
            <source srcset="{{ asset($product['image']) }}" type="image/webp">
            <img
                src="{{ asset($product['image_fallback'] ?? $product['image']) }}"
                alt="{{ $product['name'] }} Kitchen Chimney"
                class="w-full h-full object-cover object-top"
            >
        </picture>

        <span class="absolute top-4 left-4 rounded-[2px] bg-[#062B59] text-white px-3 py-1 text-xs font-bold uppercase tracking-wider">
            {{ $product['model'] }}
        </span>
    </div>
</div>
