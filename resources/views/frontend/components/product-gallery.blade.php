@props(['product'])

@php
    $primarySrc = $product['image'] ?? ($product['image_fallback'] ?? null);
    $galleryItems = [];
    $seen = [];

    if ($primarySrc) {
        $galleryItems[] = ['label' => $product['name'].' Kitchen Chimney', 'src' => $primarySrc];
        $seen[] = $primarySrc;
        if (! empty($product['image_fallback'])) {
            $seen[] = $product['image_fallback'];
        }
    }

    foreach ($product['gallery'] ?? [] as $item) {
        $src = $item['src'] ?? null;
        if ($src && ! in_array($src, $seen, true)) {
            $galleryItems[] = [
                'label' => $item['label'] ?? $product['name'],
                'src' => $src,
            ];
            $seen[] = $src;
        }
    }
@endphp

<div
    class="space-y-4"
    x-data="{ activeSrc: '{{ asset($galleryItems[0]['src']) }}', activeLabel: '{{ addslashes($galleryItems[0]['label']) }}' }"
>
    <div class="relative aspect-square rounded-[4px] bg-white border border-[#E2E6EE] overflow-hidden p-3 sm:p-4">
        <img
            src="{{ asset($galleryItems[0]['src']) }}"
            :src="activeSrc"
            alt="{{ $galleryItems[0]['label'] }}"
            :alt="activeLabel"
            class="w-full h-full object-contain transition-opacity duration-200"
        >

        <span class="absolute top-3 left-3 sm:top-4 sm:left-4 rounded-[2px] bg-[#062B59] text-white px-2.5 sm:px-3 py-1 text-[11px] sm:text-xs font-bold uppercase tracking-wider">
            {{ $product['model'] }}
        </span>

        @if (!empty($product['discount_percent']))
            <span class="absolute top-3 right-3 sm:top-4 sm:right-4 rounded-[2px] bg-[#D6A529] text-[#031C3D] px-2.5 sm:px-3 py-1 text-[11px] sm:text-xs font-extrabold uppercase tracking-wider">
                {{ $product['discount_percent'] }}% OFF
            </span>
        @endif
    </div>

    @if (count($galleryItems) > 1)
        <div class="grid grid-cols-4 gap-2 sm:gap-3" role="list" aria-label="Product gallery thumbnails">
            @foreach ($galleryItems as $idx => $item)
                @php $thumbUrl = asset($item['src']); @endphp
                <button
                    type="button"
                    @click="activeSrc = '{{ $thumbUrl }}'; activeLabel = '{{ addslashes($item['label']) }}'"
                    :class="activeSrc === '{{ $thumbUrl }}' ? 'border-[#062B59] ring-2 ring-[#062B59]/25' : 'border-[#E2E6EE] hover:border-[#0757A6]'"
                    :aria-pressed="(activeSrc === '{{ $thumbUrl }}').toString()"
                    class="aspect-square rounded-[4px] bg-white border p-1.5 sm:p-2 overflow-hidden cursor-pointer transition-all"
                    aria-label="View image {{ $idx + 1 }}: {{ $item['label'] }}"
                >
                    <img src="{{ $thumbUrl }}" alt="{{ $item['label'] }}" class="w-full h-full object-contain">
                </button>
            @endforeach
        </div>
    @endif
</div>
