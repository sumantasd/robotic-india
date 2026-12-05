@props(['categories' => []])

<div
    x-show="mobileMenuOpen"
    x-cloak
    class="fixed inset-0 z-50 xl:hidden"
    role="dialog"
    aria-modal="true"
    aria-label="Mobile Navigation"
>
    <div
        x-show="mobileMenuOpen"
        x-transition:enter="transition-opacity ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="mobileMenuOpen = false"
        class="fixed inset-0 bg-[#031C3D]/70 backdrop-blur-xs"
    ></div>

    <div
        x-show="mobileMenuOpen"
        x-transition:enter="transition transform ease-out duration-250"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition transform ease-in duration-200"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="fixed inset-y-0 right-0 w-full max-w-sm bg-white shadow-2xl flex flex-col"
        x-data="{ productsOpen: false }"
    >
        <div class="px-5 h-20 border-b border-slate-200 flex items-center justify-between">
            <x-frontend::brand-logo variant="light" />
            <button
                type="button"
                @click="mobileMenuOpen = false"
                class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100 cursor-pointer"
                aria-label="Close navigation menu"
            >
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-5 py-6 space-y-1 text-base font-semibold text-[#111318]">
            <a href="{{ route('home') }}" @click="mobileMenuOpen = false" class="block rounded-xl px-3.5 py-2.5 hover:bg-[#F7F8FA]">Home</a>
            <a href="{{ route('about') }}" @click="mobileMenuOpen = false" class="block rounded-xl px-3.5 py-2.5 hover:bg-[#F7F8FA]">About Us</a>

            <div>
                <button
                    type="button"
                    @click="productsOpen = !productsOpen"
                    :aria-expanded="productsOpen.toString()"
                    class="w-full flex items-center justify-between rounded-xl px-3.5 py-2.5 hover:bg-[#F7F8FA] cursor-pointer"
                >
                    <span>All Products</span>
                    <i data-lucide="chevron-down" class="w-4 h-4 transition-transform" :class="productsOpen ? 'rotate-180' : ''"></i>
                </button>
                <div x-show="productsOpen" x-collapse class="pl-4 pr-2 py-1 space-y-1">
                    <a href="{{ route('products.index') }}" @click="mobileMenuOpen = false" class="flex items-center justify-between rounded-lg px-3 py-2 text-sm font-semibold text-[#062B59] hover:bg-[#F7F8FA]">
                        <span>Kitchen Chimney</span>
                        <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
                    </a>
                    <a href="{{ route('categories.ro-water-purifier') }}" @click="mobileMenuOpen = false" class="flex items-center justify-between rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-[#F7F8FA] hover:text-[#062B59]">
                        <span>RO Water Purifier</span>
                        <span class="rounded-[2px] bg-[#D6A529]/15 px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#062B59]">Soon</span>
                    </a>
                    <a href="{{ route('categories.cook-top') }}" @click="mobileMenuOpen = false" class="flex items-center justify-between rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-[#F7F8FA] hover:text-[#062B59]">
                        <span>Cook Top</span>
                        <span class="rounded-[2px] bg-[#D6A529]/15 px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#062B59]">Soon</span>
                    </a>
                </div>
            </div>

            <a href="{{ route('home-appliances') }}" @click="mobileMenuOpen = false" class="block rounded-xl px-3.5 py-2.5 hover:bg-[#F7F8FA]">Home Appliances</a>
            <a href="{{ route('technology') }}" @click="mobileMenuOpen = false" class="block rounded-xl px-3.5 py-2.5 hover:bg-[#F7F8FA]">Technology</a>
            <a href="{{ route('why-robotic') }}" @click="mobileMenuOpen = false" class="block rounded-xl px-3.5 py-2.5 hover:bg-[#F7F8FA]">Why Robotic</a>
            <a href="{{ route('warranty-service') }}" @click="mobileMenuOpen = false" class="block rounded-xl px-3.5 py-2.5 hover:bg-[#F7F8FA]">Warranty &amp; Service</a>
            <a href="{{ route('dealer-enquiry') }}" @click="mobileMenuOpen = false" class="block rounded-xl px-3.5 py-2.5 hover:bg-[#F7F8FA]">Dealer Enquiry</a>
            <a href="{{ route('contact') }}" @click="mobileMenuOpen = false" class="block rounded-xl px-3.5 py-2.5 hover:bg-[#F7F8FA]">Contact</a>
        </nav>

        <div class="p-5 border-t border-slate-200 bg-[#F7F8FA] space-y-3">
            <a
                href="{{ route('contact') }}"
                @click="mobileMenuOpen = false"
                class="w-full inline-flex items-center justify-center gap-2 rounded-full bg-[#062B59] text-white px-5 py-3 text-sm font-semibold"
            >
                <span>Enquire Now</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
            <p class="text-center text-xs text-slate-500">Call: {{ config('robotic.brand.phone') }}</p>
        </div>
    </div>
</div>
