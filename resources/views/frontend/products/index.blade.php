<x-frontend::layout
    title="Kitchen Chimneys in India | ROBOTIC INDIA Collection"
    description="Explore the ROBOTIC INDIA kitchen chimney collection, including GALAXY and NEXON. Compare available product information and enquire about the model suited to your kitchen."
>
    @push('structured-data')
        @php
            $breadcrumbSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Kitchen Chimneys', 'item' => route('products.index')],
                ],
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endpush

    <section class="bg-[#031C3D] text-white py-14 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <x-frontend::breadcrumb :items="[['label' => 'Kitchen Chimneys']]" />
            <p class="inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-[#D6A529]">
                <span class="h-px w-7 bg-[#D6A529]"></span>
                <span>OUR COLLECTION</span>
            </p>
            <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight">Kitchen Chimneys Collection</h1>
            <p class="text-sm sm:text-base text-slate-300 max-w-2xl leading-relaxed">
                Explore the ROBOTIC INDIA kitchen chimney collection—including ROBOTIC GALAXY, ROBOTIC NEXON, and our curved-glass series—created for modern Indian homes.
            </p>
        </div>
    </section>

    {{-- Informative Introduction Above Product Grid --}}
    <section class="py-12 bg-[#F7F8FA] border-b border-[#E2E6EE]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-8 space-y-3">
                <h2 class="font-display text-2xl font-bold text-[#111318]">What to Consider When Exploring Kitchen Chimneys</h2>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    Every kitchen has its own cooktop width, cabinet layout, and daily cooking style. When browsing our collection, pay attention to the hood profile, front control layout, lighting, and intake design, and compare them against your available wall space and ducting path.
                </p>
            </div>
            <div class="lg:col-span-4 flex flex-wrap lg:justify-end gap-3">
                <x-frontend::button :href="route('technology')" variant="outline" size="sm">
                    <span>Technology &amp; Design</span>
                </x-frontend::button>
                <x-frontend::button :href="route('contact')" variant="primary" size="sm">
                    <span>Ask Our Team</span>
                </x-frontend::button>
            </div>
        </div>
    </section>

    {{-- Approved Kitchen Chimneys Grid --}}
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <h2 class="font-display text-2xl font-bold text-[#111318]">Our Kitchen Chimney Models</h2>
                <span class="text-xs font-semibold text-slate-500">{{ count($products) }} Approved Models</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($products as $product)
                    <x-frontend::product-card :product="$product" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Post-Grid Guidance & Internal Links --}}
    <section class="py-16 bg-[#F7F8FA] border-t border-[#E2E6EE]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="max-w-2xl">
                <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#062B59]">Helpful Guidance</p>
                <h2 class="font-display mt-2 text-2xl sm:text-3xl font-bold text-[#111318]">Making an Informed Kitchen Chimney Decision</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="rounded-[4px] bg-white border border-[#E2E6EE] p-6 space-y-2">
                    <h3 class="font-display text-base font-bold text-[#111318]">Choosing a Chimney for Your Kitchen</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Measure your cooktop area, overhead clearance, and preferred fascia style before selecting a model.
                    </p>
                </div>
                <div class="rounded-[4px] bg-white border border-[#E2E6EE] p-6 space-y-2">
                    <h3 class="font-display text-base font-bold text-[#111318]">Understanding Product Details</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Each product page lists verified design attributes and clearly marks any specifications pending confirmation.
                    </p>
                </div>
                <div class="rounded-[4px] bg-white border border-[#E2E6EE] p-6 space-y-2">
                    <h3 class="font-display text-base font-bold text-[#111318]">Enquiring About a Model</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Use the Enquire Now button on any chimney card or detail page to request model-specific pricing and availability.
                    </p>
                </div>
                <div class="rounded-[4px] bg-white border border-[#E2E6EE] p-6 space-y-2">
                    <h3 class="font-display text-base font-bold text-[#111318]">Installation &amp; Warranty Questions</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Confirm ducting requirements and official warranty terms with our team prior to purchase.
                    </p>
                </div>
            </div>

            <div class="rounded-[4px] bg-white border border-[#E2E6EE] p-6 flex flex-wrap items-center justify-between gap-4">
                <p class="text-sm font-semibold text-[#111318]">Explore more about ROBOTIC INDIA:</p>
                <div class="flex flex-wrap gap-4 text-xs font-bold uppercase tracking-wider text-[#0757A6]">
                    <a href="{{ route('about') }}" class="hover:underline">About Us</a>
                    <a href="{{ route('technology') }}" class="hover:underline">Technology</a>
                    <a href="{{ route('why-robotic') }}" class="hover:underline">Why Robotic</a>
                    <a href="{{ route('warranty-service') }}" class="hover:underline">Warranty &amp; Service</a>
                    <a href="{{ route('contact') }}" class="hover:underline">Contact Us</a>
                </div>
            </div>
        </div>
    </section>
</x-frontend::layout>
