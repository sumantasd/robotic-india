@props(['slides' => []])

@php
    $slides = !empty($slides) ? $slides : [
        [
            'slug' => 'robotic-galaxy',
            'eyebrow' => 'ROBOTIC INDIA KITCHEN CHIMNEYS',
            'title' => 'A Better Kitchen Begins',
            'highlight' => 'With a Better Chimney.',
            'description' => 'Bring a more comfortable and thoughtfully designed cooking environment into your home with ROBOTIC GALAXY. Explore a kitchen chimney designed to complement modern kitchen spaces and everyday cooking routines.',
            'cta_label' => 'EXPLORE GALAXY',
            'cta_url' => route('products.show', 'robotic-galaxy'),
            'secondary_cta_label' => 'ENQUIRE NOW',
            'secondary_cta_url' => route('contact', ['product' => 'ROBOTIC GALAXY']),
            'desktop_img' => 'images/hero/robotic-galaxy-hero.webp',
            'mobile_img' => 'images/hero/robotic-galaxy-hero-mobile.webp',
            'alt' => 'ROBOTIC GALAXY kitchen chimney mounted above a modern cooking area',
            'product_name' => 'ROBOTIC GALAXY',
        ],
        [
            'slug' => 'robotic-nexon',
            'eyebrow' => 'DESIGNED FOR MODERN KITCHENS',
            'title' => 'A Cleaner-Looking Kitchen.',
            'highlight' => 'A More Enjoyable Cooking Space.',
            'description' => 'Discover ROBOTIC NEXON, part of the ROBOTIC INDIA kitchen chimney collection. Find a design that complements your kitchen and supports a more comfortable everyday cooking experience.',
            'cta_label' => 'EXPLORE NEXON',
            'cta_url' => route('products.show', 'robotic-nexon'),
            'secondary_cta_label' => 'ENQUIRE NOW',
            'secondary_cta_url' => route('contact', ['product' => 'ROBOTIC NEXON']),
            'desktop_img' => 'images/hero/robotic-nexon-hero.webp',
            'mobile_img' => 'images/hero/robotic-nexon-hero-mobile.webp',
            'alt' => 'ROBOTIC NEXON kitchen chimney in a contemporary Indian kitchen',
            'product_name' => 'ROBOTIC NEXON',
        ],
        [
            'slug' => 'robotic-nexon-series-2',
            'eyebrow' => 'EXPLORE THE COLLECTION',
            'title' => 'Thoughtful Kitchen Chimney',
            'highlight' => 'Choices for Modern Homes.',
            'description' => 'Every kitchen has its own layout, cooking habits and design preferences. Explore the ROBOTIC INDIA collection and find the kitchen chimney that suits your space.',
            'cta_label' => 'VIEW ALL CHIMNEYS',
            'cta_url' => route('products.index'),
            'secondary_cta_label' => 'TALK TO OUR TEAM',
            'secondary_cta_url' => route('contact'),
            'desktop_img' => 'images/hero/robotic-third-chimney-hero.webp',
            'mobile_img' => 'images/hero/robotic-third-chimney-hero-mobile.webp',
            'alt' => 'ROBOTIC INDIA kitchen chimney collection for modern homes',
            'product_name' => 'ROBOTIC KITCHEN CHIMNEY',
        ],
    ];
@endphp

<section
    x-data="{
        active: 0,
        total: {{ count($slides) }},
        timer: null,
        touchStartX: 0,
        init() {
            if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                this.start();
            }
        },
        start() {
            this.stop();
            this.timer = setInterval(() => { this.next(); }, 5500);
        },
        stop() {
            if (this.timer) {
                clearInterval(this.timer);
                this.timer = null;
            }
        },
        next() {
            this.active = (this.active + 1) % this.total;
        },
        prev() {
            this.active = (this.active - 1 + this.total) % this.total;
        },
        go(index) {
            this.active = index;
            if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                this.start();
            }
        },
        onTouchStart(e) {
            this.touchStartX = e.changedTouches[0].screenX;
        },
        onTouchEnd(e) {
            const diff = e.changedTouches[0].screenX - this.touchStartX;
            if (Math.abs(diff) > 45) {
                diff < 0 ? this.next() : this.prev();
                if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    this.start();
                }
            }
        }
    }"
    @mouseenter="stop()"
    @mouseleave="if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) start()"
    @touchstart.passive="onTouchStart($event)"
    @touchend.passive="onTouchEnd($event)"
    class="relative h-[640px] sm:h-[620px] lg:h-[640px] xl:h-[680px] bg-[#031C3D] text-[#FCFCFD] overflow-hidden select-none"
    aria-roledescription="carousel"
    aria-label="ROBOTIC INDIA Kitchen Chimneys Hero Showcase"
>
    @foreach ($slides as $index => $slide)
        <div
            x-show="active === {{ $index }}"
            @if ($index > 0) x-cloak @endif
            x-transition:enter="transition-opacity ease-out duration-700"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-in duration-500"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="absolute inset-0"
            :aria-hidden="(active !== {{ $index }}).toString()"
        >
            {{-- Background Image Layer --}}
            <picture class="absolute inset-0 block w-full h-full z-0">
                <source media="(max-width: 767px)" srcset="{{ asset($slide['mobile_img']) }}" type="image/webp">
                <img
                    src="{{ asset($slide['desktop_img']) }}"
                    alt="{{ $slide['alt'] }}"
                    @if ($index === 0)
                        fetchpriority="high"
                    @else
                        loading="lazy"
                    @endif
                    class="w-full h-full object-cover object-top md:object-center"
                >
            </picture>

            {{-- Directional Navy Scrim Overlay --}}
            <div class="hidden md:block hero-scrim absolute inset-0 z-[1]"></div>
            <div class="md:hidden absolute inset-0 z-[1] bg-gradient-to-t from-[#031C3D] via-[#031C3D]/80 to-transparent"></div>

            {{-- Foreground Content Layer --}}
            <div class="relative z-10 max-w-7xl mx-auto h-full px-5 sm:px-6 lg:px-14 flex flex-col justify-end md:justify-center pb-16 md:pb-8">
                <div class="max-w-[540px]">
                    <p class="inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-[#D6A529] mb-3 sm:mb-4">
                        <span class="h-px w-8 bg-[#D6A529]"></span>
                        <span>{{ $slide['eyebrow'] }}</span>
                    </p>

                    @if ($index === 0)
                        <h1 class="font-display text-[30px] sm:text-[44px] lg:text-[54px] font-bold tracking-tight leading-[1.04] text-white">
                            {{ $slide['title'] }}<br>
                            <span class="text-[#D6A529]">{{ $slide['highlight'] }}</span>
                        </h1>
                    @else
                        <h2 class="font-display text-[30px] sm:text-[44px] lg:text-[54px] font-bold tracking-tight leading-[1.04] text-white">
                            {{ $slide['title'] }}<br>
                            <span class="text-[#D6A529]">{{ $slide['highlight'] }}</span>
                        </h2>
                    @endif

                    <p class="mt-3 sm:mt-4 max-w-[460px] text-xs sm:text-sm leading-[1.7] text-[#FCFCFD]/90">
                        {{ $slide['description'] }}
                    </p>

                    <div class="mt-5 sm:mt-7 flex flex-col xs:flex-row sm:flex-row flex-wrap gap-3">
                        <a
                            href="{{ $slide['cta_url'] ?? route('products.show', $slide['slug']) }}"
                            class="inline-flex items-center justify-center gap-2 rounded-[2px] bg-[#D6A529] hover:bg-[#FCFCFD] text-[#031C3D] px-5 sm:px-6 py-3 sm:py-3.5 text-[11px] font-bold uppercase tracking-[0.14em] transition-all duration-200"
                        >
                            <span>{{ $slide['cta_label'] }}</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                        <a
                            href="{{ $slide['secondary_cta_url'] ?? route('contact', ['product' => $slide['product_name']]) }}"
                            class="inline-flex items-center justify-center gap-2 rounded-[2px] border border-white/60 bg-white/10 hover:bg-white/20 text-white px-5 sm:px-6 py-3 sm:py-3.5 text-[11px] font-bold uppercase tracking-[0.14em] transition-all duration-200"
                        >
                            <i data-lucide="phone" class="w-3.5 h-3.5"></i>
                            <span>{{ $slide['secondary_cta_label'] ?? 'MAKE AN ENQUIRY' }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    {{-- Previous / Next Arrows (Desktop & Tablet) --}}
    <button
        type="button"
        @click="prev(); if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) start();"
        aria-label="Previous slide"
        class="hidden sm:inline-flex absolute left-3 lg:left-5 top-1/2 -translate-y-1/2 z-20 h-10 w-10 lg:h-11 lg:w-11 items-center justify-center rounded-full bg-[#031C3D]/70 hover:bg-[#D6A529] text-white hover:text-[#031C3D] border border-white/25 transition-colors cursor-pointer"
    >
        <i data-lucide="chevron-left" class="w-5 h-5"></i>
    </button>

    <button
        type="button"
        @click="next(); if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) start();"
        aria-label="Next slide"
        class="hidden sm:inline-flex absolute right-3 lg:right-5 top-1/2 -translate-y-1/2 z-20 h-10 w-10 lg:h-11 lg:w-11 items-center justify-center rounded-full bg-[#031C3D]/70 hover:bg-[#D6A529] text-white hover:text-[#031C3D] border border-white/25 transition-colors cursor-pointer"
    >
        <i data-lucide="chevron-right" class="w-5 h-5"></i>
    </button>

    {{-- Bottom Slide Indicators --}}
    <div class="absolute bottom-5 left-0 right-0 z-20 max-w-7xl mx-auto px-5 sm:px-6 lg:px-14 flex items-center justify-between">
        <div class="flex items-center gap-2.5" role="tablist" aria-label="Slide indicators">
            @foreach ($slides as $index => $slide)
                <button
                    type="button"
                    @click="go({{ $index }})"
                    :aria-selected="(active === {{ $index }}).toString()"
                    aria-label="Go to slide {{ $index + 1 }}: {{ $slide['product_name'] }}"
                    :class="active === {{ $index }} ? 'w-10 bg-[#D6A529]' : 'w-4 bg-white/40 hover:bg-white/70'"
                    class="h-1.5 rounded-full transition-all duration-300 cursor-pointer"
                ></button>
            @endforeach
        </div>

        <a href="#brand-advantage" class="hidden sm:inline-flex items-center gap-2 text-[10px] font-semibold uppercase tracking-[0.2em] text-white/80 hover:text-[#D6A529] transition-colors">
            <span>Discover the range</span>
            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
        </a>
    </div>
</section>
