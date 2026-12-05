<x-frontend::layout
    title="RO Water Purifier — Coming Soon | ROBOTIC INDIA"
    description="ROBOTIC INDIA RO Water Purifier range is coming soon. Explore our available Kitchen Chimneys or contact our team for updates."
>
    @push('structured-data')
        @php
            $breadcrumbSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'All Products', 'item' => route('products.index')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => 'RO Water Purifier', 'item' => route('categories.ro-water-purifier')],
                ],
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endpush

    <section class="bg-[#031C3D] text-white py-14 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <x-frontend::breadcrumb :items="[
                ['label' => 'All Products', 'url' => route('products.index')],
                ['label' => 'RO Water Purifier'],
            ]" />
            <p class="inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-[#D6A529]">
                <span class="h-px w-7 bg-[#D6A529]"></span>
                <span>COMING SOON</span>
            </p>
            <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight">RO Water Purifier</h1>
            <p class="text-sm sm:text-base text-slate-300 max-w-2xl leading-relaxed">
                Our RO Water Purifier category is currently being prepared and will be introduced soon.
            </p>
        </div>
    </section>

    <section class="py-16 sm:py-20 bg-[#F7F8FA]">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-[4px] bg-white border border-[#E2E6EE] p-8 sm:p-12 text-center space-y-5 shadow-xs">
                <span class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-[4px] bg-[#062B59] text-[#D6A529]">
                    <i data-lucide="droplets" class="w-7 h-7"></i>
                </span>
                <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#0757A6]">ROBOTIC INDIA Category Update</p>
                <h2 class="font-display text-2xl sm:text-3xl font-bold text-[#111318]">RO Water Purifiers — Coming Soon</h2>
                <p class="text-sm sm:text-base text-slate-600 max-w-xl mx-auto leading-relaxed">
                    We are preparing verified product details for this category. In the meantime, you can explore our active Kitchen Chimney collection or contact our team directly with your enquiry.
                </p>
                <div class="pt-2 flex flex-wrap justify-center gap-3">
                    <x-frontend::button :href="route('products.index')" variant="primary" size="md">
                        <span>Explore Kitchen Chimneys</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </x-frontend::button>
                    <x-frontend::button :href="route('contact', ['product' => 'RO Water Purifier'])" variant="outline" size="md">
                        <span>Enquire for Updates</span>
                    </x-frontend::button>
                </div>
            </div>
        </div>
    </section>
</x-frontend::layout>
