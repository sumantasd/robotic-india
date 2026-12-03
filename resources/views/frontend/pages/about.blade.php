<x-frontend::layout
    title="About ROBOTIC INDIA | Kitchen Chimney Brand in West Bengal"
    description="Get to know ROBOTIC INDIA, a kitchen chimney brand based in Purba Medinipur, West Bengal. Explore our product collection, approach and customer-focused philosophy."
>
    @push('structured-data')
        @php
            $breadcrumbSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'About Us', 'item' => route('about')],
                ],
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endpush

    {{-- Hero – About ROBOTIC INDIA --}}
    <section class="bg-[#031C3D] text-white py-14 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <x-frontend::breadcrumb :items="[['label' => 'About Us']]" />
            <p class="inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-[#D6A529]">
                <span class="h-px w-7 bg-[#D6A529]"></span>
                <span>ABOUT ROBOTIC INDIA</span>
            </p>
            <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight max-w-3xl leading-[1.08]">
                A Brand Focused on Better Kitchen Experiences.
            </h1>
            <p class="text-sm sm:text-base text-slate-300 max-w-2xl leading-relaxed">
                ROBOTIC INDIA is dedicated exclusively to kitchen chimneys—helping homeowners and businesses explore well-considered kitchen chimney choices without unrelated appliance distractions.
            </p>
        </div>
    </section>

    {{-- Who We Are + Leadership --}}
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12">
            <div class="lg:col-span-7 space-y-8">
                <div class="pb-1">
                    <x-frontend::brand-logo variant="light" size="lg" :linked="false" />
                </div>

                <div class="space-y-4">
                    <h2 class="font-display text-2xl sm:text-3xl font-bold text-[#111318]">Who We Are</h2>
                    <p class="text-sm sm:text-base leading-relaxed text-slate-600">
                        ROBOTIC INDIA is a kitchen chimney brand based in Purba Medinipur, West Bengal, India. Owned by <strong>{{ config('robotic.brand.owner') }}</strong>, the business focuses specifically on kitchen chimneys and related kitchen ventilation equipment for modern Indian homes.
                    </p>
                    <p class="text-sm sm:text-base leading-relaxed text-slate-600">
                        Rather than spreading attention across unrelated appliance categories, ROBOTIC INDIA keeps its product collection focused on kitchen chimneys—including <a href="{{ route('products.show', 'robotic-galaxy') }}" class="font-semibold text-[#0757A6] hover:underline">ROBOTIC GALAXY</a>, <a href="{{ route('products.show', 'robotic-nexon') }}" class="font-semibold text-[#0757A6] hover:underline">ROBOTIC NEXON</a>, and our third approved curved-glass kitchen chimney model.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-2">
                    <div class="rounded-[4px] bg-[#F7F8FA] border border-[#E2E6EE] p-6 space-y-2.5">
                        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#062B59]">Our Vision</p>
                        <h3 class="font-display text-lg font-bold text-[#111318]">Making Kitchen Chimney Choices Clearer for Every Home.</h3>
                        <p class="text-sm leading-relaxed text-slate-600">
                            We aspire to make kitchen chimney information, model comparison, and product selection straightforward and transparent for households planning a comfortable cooking space.
                        </p>
                    </div>
                    <div class="rounded-[4px] bg-[#F7F8FA] border border-[#E2E6EE] p-6 space-y-2.5">
                        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#062B59]">Our Mission</p>
                        <h3 class="font-display text-lg font-bold text-[#111318]">Clear Information &amp; Meaningful Choices.</h3>
                        <p class="text-sm leading-relaxed text-slate-600">
                            Our mission is to present verified product details honestly, offer thoughtfully selected kitchen chimney models, and maintain direct, helpful communication with every customer and dealer enquiry.
                        </p>
                    </div>
                </div>

                <div class="space-y-4">
                    <h2 class="font-display text-2xl sm:text-3xl font-bold text-[#111318]">Our Approach</h2>
                    <p class="text-sm sm:text-base leading-relaxed text-slate-600">
                        Every Indian kitchen has its own layout, cooking frequency, and ventilation path. That is why we encourage customers to review their available space, cooking habits, and installation needs before choosing a chimney model. Our <a href="{{ route('technology') }}" class="font-semibold text-[#0757A6] hover:underline">Technology &amp; Design</a> and <a href="{{ route('why-robotic') }}" class="font-semibold text-[#0757A6] hover:underline">Why Robotic</a> pages are structured to support that decision with clear, factual guidance.
                    </p>
                </div>
            </div>

            {{-- Location & Verified Details --}}
            <div class="lg:col-span-5 space-y-6">
                <div class="rounded-[4px] bg-[#062B59] text-white p-7 space-y-4">
                    <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#D6A529]">Our Location &amp; Leadership</p>
                    <h2 class="font-display text-2xl font-bold">{{ config('robotic.brand.name') }}</h2>
                    <p class="text-sm text-slate-200">Owner: <strong>{{ config('robotic.brand.owner') }}</strong></p>
                    <div class="pt-4 border-t border-white/15 space-y-3 text-sm text-slate-200">
                        <p><strong>Phone:</strong> <a href="tel:{{ preg_replace('/\s+/', '', config('robotic.brand.phone')) }}" class="hover:text-[#D6A529]">{{ config('robotic.brand.phone') }}</a></p>
                        <p><strong>Email:</strong> <a href="mailto:{{ config('robotic.brand.email') }}" class="hover:text-[#D6A529]">{{ config('robotic.brand.email') }}</a></p>
                        <p><strong>Website:</strong> <a href="{{ config('robotic.brand.website') }}" class="hover:text-[#D6A529]">roboticindia29.com</a></p>
                        <p class="text-xs leading-relaxed text-slate-300">
                            <strong class="block text-white mb-1">Registered Address:</strong>
                            {{ config('robotic.brand.address') }}
                        </p>
                    </div>
                </div>

                <div class="rounded-[4px] bg-[#F7F8FA] border border-[#E2E6EE] p-6 space-y-3">
                    <h3 class="font-display text-lg font-bold text-[#111318]">Explore Our Collection</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Browse our kitchen chimney models or contact our team directly for product details, installation guidance, or dealer enquiries.
                    </p>
                    <div class="flex flex-wrap gap-3 pt-1">
                        <x-frontend::button :href="route('products.index')" variant="primary" size="sm">
                            <span>VIEW CHIMNEYS</span>
                        </x-frontend::button>
                        <x-frontend::button :href="route('contact')" variant="outline" size="sm">
                            <span>CONTACT US</span>
                        </x-frontend::button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- What We Focus On --}}
    <section class="py-16 bg-[#F7F8FA] border-y border-[#E2E6EE]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-10">
                <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#062B59]">What We Focus On</p>
                <h2 class="font-display mt-2 text-2xl sm:text-3xl font-bold text-[#111318]">Four Pillars of the ROBOTIC INDIA Experience</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ([
                    ['icon' => 'wind', 'title' => 'Kitchen Chimney Collection', 'desc' => 'An exclusive focus on kitchen chimneys—including ROBOTIC GALAXY, ROBOTIC NEXON, and our curved-glass series.'],
                    ['icon' => 'file-text', 'title' => 'Product Information', 'desc' => 'Presenting verified design details, display features, and specifications clearly without inflated or unverified claims.'],
                    ['icon' => 'layout-grid', 'title' => 'Design and Kitchen Compatibility', 'desc' => 'Helping homeowners match hood proportions, fascia styling, and ducting layouts to modern Indian kitchens.'],
                    ['icon' => 'headphones', 'title' => 'Customer Enquiry Support', 'desc' => 'Direct phone, email, and web enquiry channels to answer product, warranty, and dealer questions.'],
                ] as $focus)
                    <x-frontend::feature-card
                        :icon="$focus['icon']"
                        :title="$focus['title']"
                        :description="$focus['desc']"
                    />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Final CTA --}}
    <section class="py-16 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-5">
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#111318]">Explore the ROBOTIC INDIA Collection.</h2>
            <p class="text-sm sm:text-base text-slate-600 max-w-2xl mx-auto">
                Compare our approved kitchen chimney models or reach out to our team in Purba Medinipur, West Bengal for product-related assistance.
            </p>
            <div class="flex flex-wrap justify-center gap-3 pt-1">
                <x-frontend::button :href="route('products.index')" variant="primary" size="md">
                    <span>VIEW CHIMNEYS</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </x-frontend::button>
                <x-frontend::button :href="route('contact')" variant="outline" size="md">
                    <span>CONTACT US</span>
                </x-frontend::button>
            </div>
        </div>
    </section>
</x-frontend::layout>
