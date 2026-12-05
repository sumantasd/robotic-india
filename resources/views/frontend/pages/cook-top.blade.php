@props(['products' => []])

<x-frontend::layout
    title="Cook Top | ROBOTIC INDIA"
    description="Explore ROBOTIC INDIA Cook Tops, including the ROBOTIC Two Burner Glass Top Gas Stove featuring black toughened glass and two brass burners."
>
    @push('structured-data')
        @php
            $breadcrumbSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'All Products', 'item' => route('products.index')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => 'Cook Top', 'item' => route('categories.cook-top')],
                ],
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endpush

    <section class="bg-[#031C3D] text-white py-14 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <x-frontend::breadcrumb :items="[
                ['label' => 'All Products', 'url' => route('products.index')],
                ['label' => 'Cook Top'],
            ]" />
            <p class="inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-[#D6A529]">
                <span class="h-px w-7 bg-[#D6A529]"></span>
                <span>COOK TOP COLLECTION</span>
            </p>
            <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight">Cook Top</h1>
            <p class="text-sm sm:text-base text-slate-300 max-w-2xl leading-relaxed">
                Explore ROBOTIC INDIA Cook Tops, designed to complement modern kitchen spaces with practical everyday cooking solutions.
            </p>
        </div>
    </section>

    <section class="py-16 sm:py-20 bg-[#F7F8FA]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (!empty($products))
                <div class="flex items-center justify-between mb-8">
                    <h2 class="font-display text-2xl font-bold text-[#111318]">Available Cook Top Models</h2>
                    <span class="text-xs font-semibold text-slate-500">{{ count($products) }} {{ count($products) === 1 ? 'Model' : 'Models' }}</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($products as $product)
                        <x-frontend::product-card :product="$product" />
                    @endforeach
                </div>
            @else
                <div class="max-w-3xl mx-auto rounded-[4px] bg-white border border-[#E2E6EE] p-8 sm:p-12 text-center space-y-5 shadow-xs">
                    <span class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-[4px] bg-[#062B59] text-[#D6A529]">
                        <i data-lucide="flame" class="w-7 h-7"></i>
                    </span>
                    <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#0757A6]">Category Update</p>
                    <h2 class="font-display text-2xl sm:text-3xl font-bold text-[#111318]">Cook Top Collection — Coming Soon</h2>
                    <p class="text-sm sm:text-base text-slate-600 max-w-xl mx-auto leading-relaxed">
                        Cook Top models are currently being updated. Meanwhile, explore our Kitchen Chimneys or reach out to our team for product enquiries.
                    </p>
                    <div class="pt-2 flex flex-wrap justify-center gap-3">
                        <x-frontend::button :href="route('products.index')" variant="primary" size="md">
                            <span>Explore Kitchen Chimneys</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </x-frontend::button>
                        <x-frontend::button :href="route('contact', ['product' => 'Cook Top'])" variant="outline" size="md">
                            <span>Contact Our Team</span>
                        </x-frontend::button>
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-frontend::layout>
