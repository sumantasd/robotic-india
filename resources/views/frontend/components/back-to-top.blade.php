<div
    x-data="{ visible: false }"
    @scroll.window="visible = window.scrollY > 400"
>
    <button
        type="button"
        x-show="visible"
        x-transition.opacity
        x-cloak
        @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
        aria-label="Back to top"
        class="fixed bottom-36 md:bottom-20 right-4 md:right-5 z-30 inline-flex h-10 w-10 items-center justify-center rounded-full bg-white text-[#062B59] border border-slate-200 shadow-lg hover:bg-[#062B59] hover:text-white transition-colors cursor-pointer"
    >
        <i data-lucide="arrow-up" class="w-4 h-4"></i>
    </button>
</div>
