<x-frontend::layout
    title="ROBOTIC INDIA | Kitchen Chimneys for Modern Indian Homes"
    description="Explore ROBOTIC INDIA kitchen chimneys including ROBOTIC GALAXY and ROBOTIC NEXON. Thoughtful kitchen chimney choices, buying guidance, and direct product enquiry."
>
    @push('preload')
        <link rel="preload" as="image" href="{{ asset('images/hero/robotic-galaxy-hero.webp') }}" media="(min-width: 768px)">
        <link rel="preload" as="image" href="{{ asset('images/hero/robotic-galaxy-hero-mobile.webp') }}" media="(max-width: 767px)">
    @endpush

    @push('structured-data')
        @php
            $websiteSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'WebSite',
                'name' => config('robotic.brand.name'),
                'url' => config('robotic.brand.website'),
                'description' => 'ROBOTIC INDIA — Kitchen Chimneys for Modern Indian Homes.',
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($websiteSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endpush

    {{-- SECTION 1: HERO SLIDER (3 Unique Product Slides) --}}
    <x-frontend::hero-slider :slides="$heroSlides ?? []" />

    {{-- SECTION 2: BRAND INTRODUCTION --}}
    <section id="brand-introduction" class="py-16 sm:py-20 bg-[#F7F8FA] border-b border-[#E2E6EE]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            <div class="lg:col-span-7 space-y-5">
                <p class="inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-[#062B59]">
                    <span class="h-px w-7 bg-[#D6A529]"></span>
                    <span>WELCOME TO ROBOTIC INDIA</span>
                </p>
                <h2 class="font-display text-3xl sm:text-4xl lg:text-[42px] font-bold tracking-tight text-[#111318] leading-[1.06]">
                    Bringing Thoughtful Kitchen Chimney Solutions to <span class="text-[#0757A6]">Modern Homes.</span>
                </h2>
                <div class="space-y-4 text-sm sm:text-base leading-relaxed text-slate-600">
                    <p>
                        The kitchen is one of the most active and personal spaces in any home. It is where everyday meals are prepared, families come together and daily routines take shape. A well-planned kitchen should feel comfortable, organised and suited to the way people cook.
                    </p>
                    <p>
                        {{ $cmsSettings['brand_intro'] ?? 'ROBOTIC INDIA focuses exclusively on kitchen chimneys, helping customers explore products that complement modern kitchen designs and everyday cooking needs.' }}
                    </p>
                    <p>
                        Our collection brings together different chimney models so that homeowners can consider their kitchen layout, personal preferences and available options before making a decision.
                    </p>
                    <p>
                        Whether you are planning a new kitchen or updating an existing one, ROBOTIC INDIA invites you to explore its kitchen chimney collection and speak with the team for product-related guidance.
                    </p>
                </div>
                <div class="pt-2 flex flex-wrap gap-3">
                    <x-frontend::button :href="route('about')" variant="primary" size="md">
                        <span>DISCOVER ROBOTIC INDIA</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </x-frontend::button>
                    <x-frontend::button :href="route('products.index')" variant="outline" size="md">
                        <span>EXPLORE OUR CHIMNEYS</span>
                    </x-frontend::button>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="rounded-[4px] overflow-hidden border border-[#E2E6EE] bg-white p-3 shadow-sm">
                    <div class="relative aspect-[4/3] rounded-[2px] overflow-hidden bg-[#031C3D]">
                        <picture>
                            <source srcset="{{ asset('images/blog/blog-chimney-guide.webp') }}" type="image/webp">
                            <img
                                src="{{ asset('images/blog/blog-chimney-guide.webp') }}"
                                alt="Modern Indian kitchen featuring a ROBOTIC INDIA wall-mounted kitchen chimney"
                                loading="lazy"
                                class="w-full h-full object-cover"
                            >
                        </picture>
                    </div>
                    <div class="pt-4 px-2 pb-2 flex items-center justify-between gap-4 text-xs">
                        <span class="font-bold uppercase tracking-wider text-[#062B59]">Exclusively Kitchen Chimneys</span>
                        <span class="text-slate-500">Purba Medinipur, West Bengal</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 3: FEATURED KITCHEN CHIMNEYS --}}
    <section id="products" class="py-16 sm:py-22 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <p class="inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-[#062B59]">
                    <span class="h-px w-7 bg-[#D6A529]"></span>
                    <span>OUR PRODUCT COLLECTION</span>
                    <span class="h-px w-7 bg-[#D6A529]"></span>
                </p>
                <h2 class="font-display mt-3 text-3xl sm:text-4xl lg:text-[42px] font-bold tracking-tight text-[#111318] leading-[1.06]">
                    {{ $cmsSettings['home_collection_heading'] ?? 'Explore Kitchen Chimneys by ROBOTIC INDIA.' }}
                </h2>
                <p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed">
                    {{ $cmsSettings['home_collection_subtitle'] ?? 'Choosing a kitchen chimney is an important part of planning a comfortable cooking space. Explore our collection to compare available models and find the option that matches your kitchen design and preferences.' }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 reveal">
                @foreach ($featuredProducts as $product)
                    <x-frontend::product-card :product="$product" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- SECTION 4: WHY A KITCHEN CHIMNEY MATTERS --}}
    <section id="why-chimney-matters" class="py-16 sm:py-20 bg-[#F7F8FA] border-y border-[#E2E6EE]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            <div class="lg:col-span-5 lg:order-2">
                <div class="rounded-[4px] overflow-hidden border border-[#E2E6EE] bg-white shadow-sm">
                    <picture>
                        <source srcset="{{ asset('images/products/robotic-galaxy.webp') }}" type="image/webp">
                        <img
                            src="{{ asset('images/products/robotic-galaxy.jpg') }}"
                            alt="ROBOTIC GALAXY kitchen chimney installed in a modern cooking space"
                            loading="lazy"
                            class="w-full aspect-[4/4] object-cover object-top"
                        >
                    </picture>
                </div>
            </div>

            <div class="lg:col-span-7 lg:order-1 space-y-5">
                <p class="inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-[#062B59]">
                    <span class="h-px w-7 bg-[#D6A529]"></span>
                    <span>A THOUGHTFUL KITCHEN CHOICE</span>
                </p>
                <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-tight text-[#111318] leading-[1.06]">
                    Make Your Kitchen More Comfortable for <span class="text-[#0757A6]">Everyday Cooking.</span>
                </h2>
                <p class="text-sm sm:text-base leading-relaxed text-slate-600">
                    Cooking is an essential part of everyday life, but regular food preparation can produce smoke, airborne grease and strong cooking aromas. A kitchen chimney is an important consideration when planning a more comfortable kitchen environment.
                </p>
                <p class="text-sm sm:text-base leading-relaxed text-slate-600">
                    The right chimney should complement the kitchen layout, fit the cooking area and suit the household's everyday requirements. When selecting a chimney, consider:
                </p>

                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                    @foreach ([
                        'Kitchen layout and available installation space',
                        'Cooking habits and frequency',
                        'Suitable chimney dimensions',
                        'Product design and kitchen aesthetics',
                        'Installation requirements',
                        'Maintenance and after-sales support',
                    ] as $consideration)
                        <li class="flex items-start gap-2.5 rounded-[4px] bg-white border border-[#E2E6EE] px-4 py-3 text-sm text-[#252B35]">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-[#D6A529] shrink-0 mt-0.5"></i>
                            <span>{{ $consideration }}</span>
                        </li>
                    @endforeach
                </ul>

                <p class="text-sm text-slate-600">
                    ROBOTIC INDIA encourages customers to understand their requirements before selecting a model.
                </p>

                <div class="pt-1">
                    <x-frontend::button :href="route('products.index')" variant="primary" size="md">
                        <span>FIND YOUR KITCHEN CHIMNEY</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </x-frontend::button>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 5: OUR APPROACH TO TECHNOLOGY & DESIGN --}}
    <section id="technology" class="py-16 sm:py-22 bg-[#031C3D] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-6 space-y-5">
                <p class="inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-[#D6A529]">
                    <span class="h-px w-8 bg-[#D6A529]"></span>
                    <span>DESIGN MEETS EVERYDAY NEEDS</span>
                </p>
                <h2 class="font-display text-3xl sm:text-4xl lg:text-[42px] font-bold tracking-tight leading-[1.06]">
                    {{ $cmsSettings['home_technology_heading'] ?? 'Thoughtful Design for the Modern Kitchen.' }}
                </h2>
                <div class="space-y-4 text-sm sm:text-base leading-relaxed text-slate-300">
                    <p>
                        A kitchen chimney should be considered as part of the overall kitchen design, not simply as an isolated appliance. Its appearance, placement, dimensions and suitability all contribute to the finished kitchen space.
                    </p>
                    <p>
                        At ROBOTIC INDIA, our product collection is presented with a focus on helping customers understand their available choices. We believe that useful product information and clear communication make the buying journey easier.
                    </p>
                    <p>
                        Explore our technology and product information pages to learn more about the available models and their verified specifications.
                    </p>
                </div>
                <div class="pt-2">
                    <a href="{{ route('technology') }}" class="inline-flex items-center gap-2 rounded-[2px] bg-[#D6A529] hover:bg-white text-[#031C3D] px-6 py-3.5 text-[11px] font-bold uppercase tracking-[0.14em] transition-colors">
                        <span>EXPLORE OUR APPROACH</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="rounded-[4px] overflow-hidden border border-white/15 bg-[#062B59] p-3">
                    <picture>
                        <source srcset="{{ asset('images/products/robotic-nexon-1.webp') }}" type="image/webp">
                        <img
                            src="{{ asset('images/products/robotic-nexon-1.jpg') }}"
                            alt="ROBOTIC NEXON kitchen chimney black-glass fascia and touch controls"
                            loading="lazy"
                            class="w-full aspect-[4/3] object-cover object-top rounded-[2px]"
                        >
                    </picture>
                    <div class="pt-3 px-2 pb-1 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-300">
                        <span>Black-glass fascia, front touch panel, and dual LED task lighting</span>
                        <a href="{{ route('products.index') }}" class="font-bold text-[#D6A529] hover:underline">Compare Models →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 6: WHY CHOOSE ROBOTIC INDIA --}}
    <section id="why-robotic" class="py-16 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <p class="inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-[#062B59]">
                    <span class="h-px w-7 bg-[#D6A529]"></span>
                    <span>THE ROBOTIC INDIA DIFFERENCE</span>
                    <span class="h-px w-7 bg-[#D6A529]"></span>
                </p>
                <h2 class="font-display mt-3 text-3xl sm:text-4xl font-bold tracking-tight text-[#111318]">
                    A More Informed Way to Choose Your <span class="text-[#0757A6]">Kitchen Chimney.</span>
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ([
                    [
                        'icon' => 'wind',
                        'title' => 'Kitchen Chimney Focus',
                        'text' => 'Our website and product collection are dedicated to kitchen chimneys, helping customers explore the category without unnecessary distractions.',
                    ],
                    [
                        'icon' => 'layers',
                        'title' => 'Multiple Model Choices',
                        'text' => 'Explore the ROBOTIC INDIA collection and consider the available models according to your kitchen layout and preferences.',
                    ],
                    [
                        'icon' => 'file-check-2',
                        'title' => 'Clear Product Information',
                        'text' => 'We aim to present product details in a clear and understandable way so customers can make informed decisions.',
                    ],
                    [
                        'icon' => 'headphones',
                        'title' => 'Customer Enquiry Support',
                        'text' => 'Have questions before choosing a model? Contact our team to discuss your requirements and product enquiries.',
                    ],
                ] as $card)
                    <div class="rounded-[4px] bg-[#F7F8FA] border border-[#E2E6EE] p-6 hover:border-[#0757A6]/40 transition-colors flex flex-col">
                        <span class="inline-flex h-11 w-11 items-center justify-center rounded-[4px] bg-[#062B59] text-[#D6A529] mb-4">
                            <i data-lucide="{{ $card['icon'] }}" class="w-5 h-5"></i>
                        </span>
                        <h3 class="font-display text-lg font-bold text-[#111318]">{{ $card['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $card['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- SECTION 7: HOW TO CHOOSE THE RIGHT CHIMNEY --}}
    <section id="buying-guidance" class="py-16 sm:py-20 bg-[#F7F8FA] border-y border-[#E2E6EE]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12">
                <div class="max-w-2xl">
                    <p class="inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-[#062B59]">
                        <span class="h-px w-7 bg-[#D6A529]"></span>
                        <span>BUYING GUIDANCE</span>
                    </p>
                    <h2 class="font-display mt-3 text-3xl sm:text-4xl font-bold tracking-tight text-[#111318]">
                        A Few Things to Consider Before Choosing a <span class="text-[#0757A6]">Kitchen Chimney.</span>
                    </h2>
                </div>
                <x-frontend::button :href="route('contact')" variant="primary" size="md">
                    <span>NEED HELP CHOOSING? CONTACT US</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </x-frontend::button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ([
                    [
                        'step' => '01',
                        'title' => 'Measure the available installation space.',
                        'body' => 'Check the width and height above your cooktop before shortlisting a chimney model. Knowing the exact wall or cabinet clearance helps ensure a clean, practical fit in your kitchen.',
                    ],
                    [
                        'step' => '02',
                        'title' => 'Consider the dimensions and layout of the cooking area.',
                        'body' => 'A kitchen chimney works best when its coverage aligns with your stove or cooktop layout. Matching the hood proportions to your cooking zone supports balanced airflow and a cohesive look.',
                    ],
                    [
                        'step' => '03',
                        'title' => 'Think about daily cooking habits.',
                        'body' => 'Indian households vary in how often they fry, temper spices, or prepare multi-course meals. Reflecting on your everyday cooking routine helps you prioritise ease of cleaning and daily convenience.',
                    ],
                    [
                        'step' => '04',
                        'title' => 'Review the verified specifications of each model.',
                        'body' => 'Compare the confirmed design, control panel, lighting, and intake details listed on each product page. If any specification is marked pending verification, reach out to our team before deciding.',
                    ],
                    [
                        'step' => '05',
                        'title' => 'Understand the installation requirements.',
                        'body' => 'Plan the ducting route, electrical socket placement, and mounting height in advance. Discussing installation conditions early avoids unnecessary modifications once your kitchen setup is ready.',
                    ],
                    [
                        'step' => '06',
                        'title' => 'Ask about the applicable warranty and service terms before purchase.',
                        'body' => 'Warranty coverage and service terms can differ across models and should always be confirmed directly. Visit our Warranty & Service page or speak with our team for official documentation.',
                    ],
                ] as $guide)
                    <div class="rounded-[4px] bg-white border border-[#E2E6EE] p-6 space-y-3">
                        <span class="inline-block text-xs font-extrabold uppercase tracking-widest text-[#D6A529]">Step {{ $guide['step'] }}</span>
                        <h3 class="font-display text-lg font-bold text-[#111318] leading-snug">{{ $guide['title'] }}</h3>
                        <p class="text-sm leading-relaxed text-slate-600">{{ $guide['body'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- SECTION 8: BRAND STORY / TRUST SECTION --}}
    <section id="brand-story" class="relative min-h-[420px] bg-[#062B59] text-white overflow-hidden flex items-center" aria-labelledby="story-heading">
        <picture>
            <source srcset="{{ asset('images/products/robotic-nexon-2.webp') }}" type="image/webp">
            <img
                src="{{ asset('images/products/robotic-nexon-2.jpg') }}"
                alt="ROBOTIC INDIA kitchen chimney installed in an Indian home"
                loading="lazy"
                class="absolute inset-0 w-full h-full object-cover object-top opacity-25"
            >
        </picture>
        <div class="absolute inset-0 bg-gradient-to-r from-[#031C3D] via-[#031C3D]/90 to-[#062B59]/75"></div>

        <div class="relative z-10 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
            <div class="max-w-2xl space-y-5">
                <p class="inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-[#D6A529]">
                    <span class="h-px w-8 bg-[#D6A529]"></span>
                    <span>ABOUT ROBOTIC INDIA</span>
                </p>
                <h2 id="story-heading" class="font-display text-3xl sm:text-4xl lg:text-[42px] font-bold tracking-tight leading-[1.06]">
                    Focused on Kitchen Chimneys. <span class="text-[#D6A529]">Committed to Clear Communication.</span>
                </h2>
                <div class="space-y-3 text-sm sm:text-base text-slate-200 leading-relaxed">
                    <p>ROBOTIC INDIA is a kitchen chimney brand based in Purba Medinipur, West Bengal, India.</p>
                    <p>We believe that choosing a kitchen product should be a clear and informed experience. That is why our website brings together product information, model details and enquiry options in one place.</p>
                    <p>Our aim is to help customers understand the available kitchen chimney choices and connect with our team when they need further information.</p>
                </div>
                <div class="pt-2 flex flex-wrap gap-3">
                    <a href="{{ route('about') }}" class="inline-flex items-center gap-2 rounded-[2px] bg-[#D6A529] hover:bg-white text-[#031C3D] px-6 py-3.5 text-[11px] font-bold uppercase tracking-[0.14em] transition-colors">
                        <span>LEARN MORE ABOUT US</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                    <a href="{{ route('dealer-enquiry') }}" class="inline-flex items-center gap-2 rounded-[2px] border border-white/50 bg-white/10 hover:bg-white/20 text-white px-6 py-3.5 text-[11px] font-bold uppercase tracking-[0.14em] transition-colors">
                        <span>DEALER ENQUIRY</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 9: CUSTOMER ENQUIRY CTA --}}
    <section id="contact" class="py-16 sm:py-20 bg-white border-b border-[#E2E6EE]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-5 space-y-6">
                <p class="inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-[#062B59]">
                    <span class="h-px w-7 bg-[#D6A529]"></span>
                    <span>PRODUCT &amp; CUSTOMER ENQUIRIES</span>
                </p>
                <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-tight text-[#111318] leading-[1.06]">
                    Planning Your Kitchen? Let's Talk About the <span class="text-[#0757A6]">Right Chimney.</span>
                </h2>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    Tell us a little about your kitchen and the model you are interested in. Our team can help you with product-related enquiries and available information.
                </p>

                <div class="flex flex-wrap gap-3">
                    <x-frontend::button :href="route('products.index')" variant="primary" size="sm">
                        <span>MAKE A PRODUCT ENQUIRY</span>
                    </x-frontend::button>
                    <x-frontend::button :href="route('contact')" variant="outline" size="sm">
                        <span>CONTACT ROBOTIC INDIA</span>
                    </x-frontend::button>
                </div>

                <div class="space-y-4 pt-2 text-sm border-t border-slate-100">
                    <div class="flex items-start gap-3">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-[4px] bg-[#062B59]/8 text-[#062B59] shrink-0">
                            <i data-lucide="phone" class="w-5 h-5"></i>
                        </span>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Contact Number</p>
                            <a href="tel:{{ preg_replace('/\s+/', '', config('robotic.brand.phone')) }}" class="font-bold text-[#111318] hover:text-[#0757A6]">{{ config('robotic.brand.phone') }}</a>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-[4px] bg-[#062B59]/8 text-[#062B59] shrink-0">
                            <i data-lucide="mail" class="w-5 h-5"></i>
                        </span>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Email</p>
                            <a href="mailto:{{ config('robotic.brand.email') }}" class="font-bold text-[#111318] hover:text-[#0757A6]">{{ config('robotic.brand.email') }}</a>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-[4px] bg-[#062B59]/8 text-[#062B59] shrink-0">
                            <i data-lucide="map-pin" class="w-5 h-5"></i>
                        </span>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Location</p>
                            <p class="text-xs leading-relaxed text-slate-600">{{ config('robotic.brand.address') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 bg-[#F7F8FA] rounded-[4px] border border-[#E2E6EE] p-6 sm:p-8">
                <x-frontend::contact-form />
            </div>
        </div>
    </section>

    {{-- SECTION 10: HOMEPAGE FAQ CONTENT --}}
    <section id="faq" class="py-16 sm:py-20 bg-[#F7F8FA]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-4 space-y-4">
                <p class="inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-[#062B59]">
                    <span class="h-px w-7 bg-[#D6A529]"></span>
                    <span>FREQUENTLY ASKED QUESTIONS</span>
                </p>
                <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-tight text-[#111318] leading-[1.06]">
                    Common Questions About <span class="text-[#0757A6]">ROBOTIC INDIA Chimneys.</span>
                </h2>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Clear, verified answers on our kitchen chimney range, selection considerations, installation preparation, and enquiry process.
                </p>
                <a href="{{ route('warranty-service') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#062B59] hover:text-[#0757A6]">
                    <span>Visit Warranty &amp; Service Information</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>
            <div class="lg:col-span-8">
                <x-frontend::faq-accordion :faqs="$faqs" />
            </div>
        </div>
    </section>

    <x-frontend::newsletter />
</x-frontend::layout>
