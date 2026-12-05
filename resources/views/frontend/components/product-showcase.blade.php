@props(['products' => []])

@php
    $totalProducts = count($products);
@endphp

<div>
    {{-- Desktop 4-Card Horizontal Carousel (lg and above) --}}
    <div
        class="hidden lg:block relative"
        x-data="{
            index: 0,
            total: {{ $totalProducts }},
            visible: 4,
            timer: null,
            paused: false,
            dragging: false,
            startX: 0,
            get maxIndex() {
                return Math.max(0, this.total - this.visible);
            },
            init() {
                if (this.maxIndex > 0 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    this.startAutoplay();
                }
            },
            startAutoplay() {
                this.stopAutoplay();
                this.timer = setInterval(() => {
                    if (!this.paused) {
                        this.next(false);
                    }
                }, 4500);
            },
            stopAutoplay() {
                if (this.timer) {
                    clearInterval(this.timer);
                    this.timer = null;
                }
            },
            pause() {
                this.paused = true;
            },
            resume() {
                this.paused = false;
            },
            next(userAction = true) {
                if (this.maxIndex === 0) return;
                this.index = this.index >= this.maxIndex ? 0 : this.index + 1;
                if (userAction) this.pause();
            },
            prev(userAction = true) {
                if (this.maxIndex === 0) return;
                this.index = this.index <= 0 ? this.maxIndex : this.index - 1;
                if (userAction) this.pause();
            },
            go(target) {
                this.index = Math.max(0, Math.min(this.maxIndex, target));
                this.pause();
            },
            onPointerDown(e) {
                this.dragging = true;
                this.startX = e.clientX ?? (e.touches ? e.touches[0].clientX : 0);
            },
            onPointerUp(e) {
                if (!this.dragging) return;
                this.dragging = false;
                const endX = e.clientX ?? (e.changedTouches ? e.changedTouches[0].clientX : this.startX);
                const diff = endX - this.startX;
                if (Math.abs(diff) > 40) {
                    diff < 0 ? this.next(true) : this.prev(true);
                }
            }
        }"
        @mouseenter="pause()"
        @mouseleave="resume()"
        @keydown.left.prevent="prev(true)"
        @keydown.right.prevent="next(true)"
        role="region"
        aria-roledescription="carousel"
        aria-label="ROBOTIC INDIA Kitchen Chimneys"
    >
        <div
            class="overflow-hidden py-2 cursor-grab active:cursor-grabbing select-none"
            @mousedown="onPointerDown($event)"
            @mouseup="onPointerUp($event)"
            @touchstart.passive="onPointerDown($event)"
            @touchend.passive="onPointerUp($event)"
        >
            <div
                class="flex items-stretch transition-transform duration-500 ease-out"
                :style="`transform: translateX(-${index * 25}%)`"
            >
                @foreach ($products as $product)
                    <div class="w-1/4 shrink-0 px-2.5">
                        <x-frontend::product-card :product="$product" />
                    </div>
                @endforeach
            </div>
        </div>

        @if ($totalProducts > 4)
            <button
                type="button"
                @click="prev(true)"
                aria-label="Previous product"
                class="inline-flex absolute -left-3 xl:-left-5 top-1/2 -translate-y-1/2 z-20 h-11 w-11 items-center justify-center rounded-full bg-[#062B59] hover:bg-[#D6A529] text-white hover:text-[#031C3D] border border-white/20 shadow-lg transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-[#0757A6]"
            >
                <i data-lucide="chevron-left" class="w-5 h-5"></i>
            </button>

            <button
                type="button"
                @click="next(true)"
                aria-label="Next product"
                class="inline-flex absolute -right-3 xl:-right-5 top-1/2 -translate-y-1/2 z-20 h-11 w-11 items-center justify-center rounded-full bg-[#062B59] hover:bg-[#D6A529] text-white hover:text-[#031C3D] border border-white/20 shadow-lg transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-[#0757A6]"
            >
                <i data-lucide="chevron-right" class="w-5 h-5"></i>
            </button>

            <div class="mt-6 flex items-center justify-center gap-2" aria-label="Carousel pagination">
                @for ($step = 0; $step <= ($totalProducts - 4); $step++)
                    <button
                        type="button"
                        @click="go({{ $step }})"
                        :aria-current="index === {{ $step }} ? 'true' : 'false'"
                        aria-label="Show products starting at {{ $step + 1 }}"
                        :class="index === {{ $step }} ? 'w-8 bg-[#062B59]' : 'w-2.5 bg-slate-300 hover:bg-[#0757A6]/60'"
                        class="h-2 rounded-full transition-all duration-300 cursor-pointer"
                    ></button>
                @endfor
            </div>
        @endif
    </div>

    {{-- Mobile (2-column grid) & Tablet (3-column grid) — No Carousel --}}
    <div class="lg:hidden grid grid-cols-2 md:grid-cols-3 gap-3 sm:gap-5 items-stretch">
        @foreach ($products as $product)
            <x-frontend::product-card :product="$product" />
        @endforeach
    </div>
</div>
