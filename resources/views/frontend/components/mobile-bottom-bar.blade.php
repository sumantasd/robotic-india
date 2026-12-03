<nav
    class="fixed bottom-0 inset-x-0 z-40 md:hidden bg-[#031C3D]/95 backdrop-blur-md border-t border-[#D6A529]/30 text-white"
    aria-label="Mobile Quick Navigation"
>
    <div class="grid grid-cols-4 h-16">
        <a
            href="{{ route('home') }}"
            class="flex flex-col items-center justify-center gap-1 text-[10px] font-semibold transition-colors {{ request()->routeIs('home') ? 'text-[#F1D477]' : 'text-slate-300 hover:text-white' }}"
        >
            <i data-lucide="home" class="w-4 h-4"></i>
            <span>Home</span>
        </a>
        <a
            href="{{ route('products.index') }}"
            class="flex flex-col items-center justify-center gap-1 text-[10px] font-semibold transition-colors {{ request()->routeIs('products.*') ? 'text-[#F1D477]' : 'text-slate-300 hover:text-white' }}"
        >
            <i data-lucide="wind" class="w-4 h-4"></i>
            <span>Chimneys</span>
        </a>
        <a
            href="{{ route('dealer-enquiry') }}"
            class="flex flex-col items-center justify-center gap-1 text-[10px] font-semibold transition-colors {{ request()->routeIs('dealer-enquiry') ? 'text-[#F1D477]' : 'text-slate-300 hover:text-white' }}"
        >
            <i data-lucide="handshake" class="w-4 h-4"></i>
            <span>Enquiry</span>
        </a>
        <a
            href="{{ route('contact') }}"
            class="flex flex-col items-center justify-center gap-1 text-[10px] font-semibold transition-colors {{ request()->routeIs('contact') ? 'text-[#F1D477]' : 'text-slate-300 hover:text-white' }}"
        >
            <i data-lucide="phone" class="w-4 h-4"></i>
            <span>Contact</span>
        </a>
    </div>
</nav>
