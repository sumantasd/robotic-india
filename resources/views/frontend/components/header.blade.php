@props(['categories' => [], 'products' => []])

<header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-20 flex items-center justify-between gap-3">
        <x-frontend::brand-logo variant="light" size="md" />

        <nav class="hidden xl:flex items-center gap-6 text-sm font-semibold text-[#111318]" aria-label="Main Navigation">
            <a href="{{ route('home') }}" class="hover:text-[#0757A6] transition-colors {{ request()->routeIs('home') ? 'text-[#062B59]' : '' }}">Home</a>
            <a href="{{ route('about') }}" class="hover:text-[#0757A6] transition-colors {{ request()->routeIs('about') ? 'text-[#062B59]' : '' }}">About Us</a>

            <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                <a
                    href="{{ route('products.index') }}"
                    class="inline-flex items-center gap-1 py-2 hover:text-[#0757A6] transition-colors {{ request()->routeIs('products.*') ? 'text-[#062B59]' : '' }}"
                    @click.prevent="open = !open"
                    :aria-expanded="open.toString()"
                >
                    <span>Kitchen Chimneys</span>
                    <i data-lucide="chevron-down" class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                </a>

                <div
                    x-show="open"
                    x-transition:enter="transition ease-out duration-150"
                    x-transition:enter-start="opacity-0 translate-y-1"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-100"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 translate-y-1"
                    x-cloak
                    class="absolute left-0 top-full mt-1 w-80 rounded-[4px] bg-white border border-slate-200 shadow-2xl p-4 z-50"
                >
                    <div class="flex items-center justify-between pb-2.5 mb-2.5 border-b border-slate-100">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#062B59]">Kitchen Chimneys</span>
                        <a href="{{ route('products.index') }}" class="text-xs font-semibold text-[#0757A6] hover:underline">View All (3) →</a>
                    </div>
                    <div class="space-y-1">
                        <a
                            href="{{ route('products.index') }}"
                            class="flex items-center gap-2.5 rounded-[4px] px-3 py-2 text-sm font-semibold text-[#062B59] hover:bg-[#F7F8FA] transition-colors"
                        >
                            <i data-lucide="wind" class="w-4 h-4 text-[#D6A529]"></i>
                            <span>All Kitchen Chimneys</span>
                        </a>
                        @foreach (($navProducts ?? $products) as $prod)
                            <a
                                href="{{ route('products.show', $prod['slug']) }}"
                                class="flex items-center justify-between rounded-[4px] px-3 py-2 text-sm font-medium text-[#252B35] hover:bg-[#F7F8FA] hover:text-[#062B59] transition-colors"
                            >
                                <span>{{ $prod['name'] }}</span>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-[#D6A529]">{{ $prod['model'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <a href="{{ route('technology') }}" class="hover:text-[#0757A6] transition-colors {{ request()->routeIs('technology') ? 'text-[#062B59]' : '' }}">Technology</a>
            <a href="{{ route('why-robotic') }}" class="hover:text-[#0757A6] transition-colors {{ request()->routeIs('why-robotic') ? 'text-[#062B59]' : '' }}">Why Robotic</a>
            <a href="{{ route('warranty-service') }}" class="hover:text-[#0757A6] transition-colors {{ request()->routeIs('warranty-service') ? 'text-[#062B59]' : '' }}">Warranty &amp; Service</a>
            <a href="{{ route('dealer-enquiry') }}" class="hover:text-[#0757A6] transition-colors {{ request()->routeIs('dealer-enquiry') ? 'text-[#062B59]' : '' }}">Dealer Enquiry</a>
            <a href="{{ route('contact') }}" class="hover:text-[#0757A6] transition-colors {{ request()->routeIs('contact') ? 'text-[#062B59]' : '' }}">Contact</a>
        </nav>

        <div class="flex items-center gap-2 sm:gap-3">
            <a
                href="tel:{{ preg_replace('/\s+/', '', config('robotic.brand.phone')) }}"
                aria-label="Call ROBOTIC INDIA"
                class="sm:hidden inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-[#062B59] hover:bg-[#F7F8FA] transition-colors"
            >
                <i data-lucide="phone" class="w-4 h-4"></i>
            </a>
            <a
                href="{{ route('contact') }}"
                class="hidden sm:inline-flex items-center gap-2 rounded-[2px] bg-[#062B59] hover:bg-[#0757A6] text-white px-5 py-2.5 text-xs font-bold uppercase tracking-wider shadow-sm transition-all duration-200"
            >
                <span>Enquire Now</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>

            <button
                type="button"
                @click="mobileMenuOpen = true"
                class="xl:hidden inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-[#062B59] hover:bg-[#F7F8FA] transition-colors cursor-pointer"
                aria-label="Open navigation menu"
            >
                <i data-lucide="menu" class="w-5 h-5"></i>
            </button>
        </div>
    </div>
</header>
