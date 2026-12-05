@props(['categories' => [], 'products' => []])

<header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-20 flex items-center justify-between gap-3">
        <x-frontend::brand-logo variant="light" size="md" />

        <nav class="hidden xl:flex items-center gap-4 2xl:gap-5 text-[13px] 2xl:text-sm font-semibold text-[#111318] whitespace-nowrap" aria-label="Main Navigation">
            <a href="{{ route('home') }}" class="hover:text-[#0757A6] transition-colors {{ request()->routeIs('home') ? 'text-[#062B59]' : '' }}">Home</a>
            <a href="{{ route('about') }}" class="hover:text-[#0757A6] transition-colors {{ request()->routeIs('about') ? 'text-[#062B59]' : '' }}">About Us</a>

            <div
                class="relative"
                x-data="{ open: false }"
                @mouseenter="open = true"
                @mouseleave="open = false"
                @click.outside="open = false"
                @keydown.escape.window="open = false"
            >
                <button
                    type="button"
                    class="inline-flex items-center gap-1 py-2 hover:text-[#0757A6] transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0757A6] {{ request()->routeIs('products.*', 'categories.*') ? 'text-[#062B59]' : '' }}"
                    @click="open = !open"
                    aria-haspopup="true"
                    :aria-expanded="open.toString()"
                >
                    <span>All Products</span>
                    <i data-lucide="chevron-down" class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                </button>

                <div
                    x-show="open"
                    x-transition:enter="transition ease-out duration-150"
                    x-transition:enter-start="opacity-0 translate-y-1"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-100"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 translate-y-1"
                    x-cloak
                    role="menu"
                    aria-label="All Products Categories"
                    class="absolute left-0 top-full mt-1 w-72 max-w-[calc(100vw-2rem)] rounded-[4px] bg-white border border-slate-200 shadow-2xl p-2.5 z-50"
                >
                    <div class="px-3 pb-2 mb-1.5 border-b border-slate-100 flex items-center justify-between">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#062B59]">Product Categories</span>
                        <span class="h-1.5 w-1.5 rounded-full bg-[#D6A529]"></span>
                    </div>
                    <div class="space-y-1">
                        <a
                            href="{{ route('products.index') }}"
                            role="menuitem"
                            class="group flex items-center justify-between rounded-[4px] px-3 py-2.5 text-sm font-semibold text-[#111318] hover:bg-[#F7F8FA] hover:text-[#062B59] focus-visible:outline-2 focus-visible:outline-[#0757A6] transition-colors"
                        >
                            <span class="flex items-center gap-2.5">
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-[4px] bg-[#062B59]/5 text-[#062B59] group-hover:bg-[#062B59] group-hover:text-[#D6A529] transition-colors">
                                    <i data-lucide="wind" class="w-4 h-4"></i>
                                </span>
                                <span>Kitchen Chimney</span>
                            </span>
                            <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 group-hover:text-[#0757A6] transition-colors"></i>
                        </a>

                        <a
                            href="{{ route('categories.ro-water-purifier') }}"
                            role="menuitem"
                            class="group flex items-center justify-between rounded-[4px] px-3 py-2.5 text-sm font-semibold text-[#111318] hover:bg-[#F7F8FA] hover:text-[#062B59] focus-visible:outline-2 focus-visible:outline-[#0757A6] transition-colors"
                        >
                            <span class="flex items-center gap-2.5">
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-[4px] bg-[#062B59]/5 text-[#062B59] group-hover:bg-[#062B59] group-hover:text-[#D6A529] transition-colors">
                                    <i data-lucide="droplets" class="w-4 h-4"></i>
                                </span>
                                <span>RO Water Purifier</span>
                            </span>
                            <span class="rounded-[2px] bg-[#D6A529]/15 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#062B59]">Soon</span>
                        </a>

                        <a
                            href="{{ route('categories.cook-top') }}"
                            role="menuitem"
                            class="group flex items-center justify-between rounded-[4px] px-3 py-2.5 text-sm font-semibold text-[#111318] hover:bg-[#F7F8FA] hover:text-[#062B59] focus-visible:outline-2 focus-visible:outline-[#0757A6] transition-colors"
                        >
                            <span class="flex items-center gap-2.5">
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-[4px] bg-[#062B59]/5 text-[#062B59] group-hover:bg-[#062B59] group-hover:text-[#D6A529] transition-colors">
                                    <i data-lucide="flame" class="w-4 h-4"></i>
                                </span>
                                <span>Cook Top</span>
                            </span>
                            <span class="rounded-[2px] bg-[#D6A529]/15 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#062B59]">Soon</span>
                        </a>
                    </div>
                </div>
            </div>

            <a href="{{ route('home-appliances') }}" class="hover:text-[#0757A6] transition-colors {{ request()->routeIs('home-appliances') ? 'text-[#062B59]' : '' }}">Home Appliances</a>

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
