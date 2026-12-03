<x-frontend::layout
    title="Why Choose ROBOTIC INDIA Kitchen Chimneys?"
    description="Discover the ROBOTIC INDIA approach to kitchen chimneys, clear product information, model choices and customer enquiry support for modern homes."
>
    @push('structured-data')
        @php
            $breadcrumbSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Why Robotic', 'item' => route('why-robotic')],
                ],
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endpush

    {{-- Hero --}}
    <section class="bg-[#031C3D] text-white py-14 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <x-frontend::breadcrumb :items="[['label' => 'Why Robotic']]" />
            <p class="inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-[#D6A529]">
                <span class="h-px w-7 bg-[#D6A529]"></span>
                <span>THE ROBOTIC INDIA APPROACH</span>
            </p>
            <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight max-w-3xl leading-[1.08]">
                Choosing a Kitchen Chimney Should Feel Simple.
            </h1>
            <p class="text-sm sm:text-base text-slate-300 max-w-2xl leading-relaxed">
                Discover what makes the ROBOTIC INDIA approach focused on kitchen chimney choices and clear customer communication.
            </p>
        </div>
    </section>

    {{-- 6 Core Reasons --}}
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ([
                [
                    'icon' => 'wind',
                    'title' => 'Focused Product Category',
                    'desc' => 'Our website is exclusively dedicated to kitchen chimneys. By keeping our catalog focused, we make it easier for homeowners to explore relevant models without unrelated appliance clutter.',
                ],
                [
                    'icon' => 'layers',
                    'title' => 'Product Choices for Different Preferences',
                    'desc' => 'Our approved collection includes ROBOTIC GALAXY, ROBOTIC NEXON, and our third curved-glass kitchen chimney model—giving households distinct fascia profiles and control layouts to consider.',
                ],
                [
                    'icon' => 'file-check-2',
                    'title' => 'Information That Helps You Decide',
                    'desc' => 'Each product page pairs clear descriptions with verified design attributes and buying guidance, helping you evaluate fit before placing an enquiry.',
                ],
                [
                    'icon' => 'ruler',
                    'title' => 'Designed Around Real Kitchen Considerations',
                    'desc' => 'We highlight practical factors such as kitchen dimensions, installation space, daily cooking habits, and cabinetry compatibility so you can plan with confidence.',
                ],
                [
                    'icon' => 'phone-call',
                    'title' => 'Customer Communication',
                    'desc' => 'Whether you have a question about a chimney model, installation preparation, or warranty documentation, you can reach our team directly by phone, email, or web enquiry.',
                ],
                [
                    'icon' => 'shield-check',
                    'title' => 'Our Commitment to Transparency',
                    'desc' => 'Accurate information matters. Where technical specifications are still pending confirmation, we state that openly and invite you to verify details with our team before purchase.',
                ],
            ] as $item)
                <x-frontend::feature-card
                    :icon="$item['icon']"
                    :title="$item['title']"
                    :description="$item['desc']"
                />
            @endforeach
        </div>
    </section>

    {{-- Explore Our Products --}}
    <section class="py-16 bg-[#F7F8FA] border-y border-[#E2E6EE]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="text-center max-w-2xl mx-auto">
                <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#062B59]">Explore Our Products</p>
                <h2 class="font-display mt-2 text-3xl font-bold text-[#111318]">Approved ROBOTIC INDIA Kitchen Chimneys</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($products as $product)
                    <x-frontend::product-card :product="$product" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Final CTA --}}
    <section class="py-16 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-5">
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#111318]">Find the Kitchen Chimney That Fits Your Needs.</h2>
            <p class="text-sm sm:text-base text-slate-600 max-w-2xl mx-auto">
                Compare our models or speak with the ROBOTIC INDIA team in Purba Medinipur, West Bengal for clear product guidance.
            </p>
            <div class="flex flex-wrap justify-center gap-3 pt-1">
                <x-frontend::button :href="route('products.index')" variant="primary" size="md">
                    <span>EXPLORE PRODUCTS</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </x-frontend::button>
                <x-frontend::button :href="route('contact')" variant="outline" size="md">
                    <span>CONTACT US</span>
                </x-frontend::button>
            </div>
        </div>
    </section>
</x-frontend::layout>
