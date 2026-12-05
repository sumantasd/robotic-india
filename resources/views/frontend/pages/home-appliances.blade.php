@php
    $phone = ($siteSettings['contact_phone'] ?? null) ?: config('robotic.brand.phone');
    $telHref = 'tel:'.preg_replace('/(?!^\+)[^\d]/', '', $phone);
    $email = ($siteSettings['contact_email'] ?? null) ?: config('robotic.brand.email');
    $waRaw = preg_replace('/\D+/', '', $phone);
    $waNumber = strlen($waRaw) === 10 ? '91'.$waRaw : $waRaw;
    $waText = urlencode('Hello ROBOTIC INDIA, I would like to enquire about your Home Appliances.');
@endphp

<x-frontend::layout
    title="Home Appliances – Kitchen Chimneys, RO Purifiers & Cook Tops | ROBOTIC INDIA"
    description="Explore ROBOTIC INDIA home appliances, including kitchen chimneys, upcoming RO water purifiers and cook tops. Contact us for product details and enquiries."
>
    @push('structured-data')
        @php
            $breadcrumbSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Home Appliances', 'item' => route('home-appliances')],
                ],
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endpush

    {{-- Section 1: Hero --}}
    <section class="bg-[#031C3D] text-white py-14 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-7 space-y-5">
                <x-frontend::breadcrumb :items="[['label' => 'Home Appliances']]" />
                <p class="inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-[#D6A529]">
                    <span class="h-px w-7 bg-[#D6A529]"></span>
                    <span>ROBOTIC INDIA HOME APPLIANCES</span>
                </p>
                <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight leading-[1.08]">
                    Smart Home Appliances for Modern Living
                </h1>
                <p class="text-sm sm:text-base text-slate-300 max-w-2xl leading-relaxed">
                    Discover practical, reliable and thoughtfully designed home appliance solutions from ROBOTIC INDIA. We aim to make everyday household tasks easier with products focused on convenience, performance and value.
                </p>
                <div class="pt-2 flex flex-wrap gap-3">
                    <x-frontend::button href="#appliance-categories" variant="gold" size="md">
                        <span>Explore Products</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </x-frontend::button>
                    <x-frontend::button :href="route('contact')" variant="outline-light" size="md">
                        <span>Contact Us</span>
                    </x-frontend::button>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="rounded-[4px] overflow-hidden border border-white/15 bg-[#062B59] p-2.5 shadow-xl">
                    <picture>
                        <source srcset="{{ asset('images/appliances/smart-appliances-hero.webp') }}" type="image/webp">
                        <img
                            src="{{ asset('images/appliances/smart-appliances-hero.jpg') }}"
                            alt="ROBOTIC INDIA Smart Home Appliances in a modern Indian kitchen"
                            class="w-full aspect-[4/5] sm:aspect-square object-cover rounded-[2px]"
                        >
                    </picture>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 2: Introduction --}}
    <section class="py-14 sm:py-16 bg-white border-b border-[#E2E6EE]">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
            <p class="inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-[#062B59]">
                <span class="h-px w-7 bg-[#D6A529]"></span>
                <span>ABOUT OUR RANGE</span>
                <span class="h-px w-7 bg-[#D6A529]"></span>
            </p>
            <h2 class="font-display text-2xl sm:text-4xl font-bold text-[#111318]">Welcome to ROBOTIC INDIA</h2>
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                ROBOTIC INDIA brings together a growing range of home appliance solutions designed for modern households. Our focus is on practical functionality, thoughtful design and customer-oriented service.
            </p>
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                Explore our product categories and contact our team for product information, availability and enquiries.
            </p>
        </div>
    </section>

    {{-- Section 3: Product Categories --}}
    <section id="appliance-categories" class="py-16 sm:py-20 bg-[#F7F8FA]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="text-center max-w-2xl mx-auto space-y-2">
                <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#062B59]">Product Categories</p>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#111318]">Explore Our Appliance Categories</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
                {{-- Card 1: Kitchen Chimneys --}}
                <article class="bg-white rounded-[4px] border border-[#E2E6EE] overflow-hidden flex flex-col hover:border-[#0757A6]/50 hover:shadow-lg transition-all">
                    <div class="relative aspect-square bg-white border-b border-slate-100 p-4 overflow-hidden">
                        <picture>
                            <source srcset="{{ asset('images/products/banner-galaxy.webp') }}" type="image/webp">
                            <img
                                src="{{ asset('images/products/banner-galaxy.jpg') }}"
                                alt="ROBOTIC INDIA Kitchen Chimneys Collection"
                                loading="lazy"
                                class="w-full h-full object-contain"
                            >
                        </picture>
                        <span class="absolute top-3 left-3 rounded-[2px] bg-[#062B59] text-white px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider">Available Now</span>
                    </div>
                    <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                        <div class="space-y-2">
                            <h3 class="font-display text-xl font-bold text-[#111318]">Kitchen Chimneys</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">
                                Explore ROBOTIC INDIA kitchen chimneys designed to support a cleaner and more comfortable cooking environment.
                            </p>
                        </div>
                        <x-frontend::button :href="route('products.index')" variant="primary" size="sm" class="w-full">
                            <span>Explore Kitchen Chimneys</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </x-frontend::button>
                    </div>
                </article>

                {{-- Card 2: RO Water Purifiers --}}
                <article class="bg-white rounded-[4px] border border-[#E2E6EE] overflow-hidden flex flex-col hover:border-[#0757A6]/50 hover:shadow-lg transition-all">
                    <div class="relative aspect-square bg-gradient-to-br from-[#F7F8FA] to-[#EEF1F5] border-b border-slate-100 p-6 flex flex-col items-center justify-center text-center space-y-3">
                        <span class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-[#062B59] text-[#D6A529] shadow-md">
                            <i data-lucide="droplets" class="w-8 h-8"></i>
                        </span>
                        <span class="rounded-[2px] bg-[#D6A529]/20 text-[#062B59] px-3 py-1 text-xs font-extrabold uppercase tracking-wider">Coming Soon</span>
                        <p class="text-xs text-slate-500 max-w-[220px]">RO Water Purifier range details will be announced soon.</p>
                    </div>
                    <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                        <div class="space-y-2">
                            <h3 class="font-display text-xl font-bold text-[#111318]">RO Water Purifiers</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">
                                Discover our upcoming RO water purifier range. Product information and availability will be announced soon.
                            </p>
                        </div>
                        <x-frontend::button :href="route('categories.ro-water-purifier')" variant="outline" size="sm" class="w-full">
                            <span>View Category Update</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </x-frontend::button>
                    </div>
                </article>

                {{-- Card 3: Cook Tops --}}
                <article class="bg-white rounded-[4px] border border-[#E2E6EE] overflow-hidden flex flex-col hover:border-[#0757A6]/50 hover:shadow-lg transition-all">
                    <div class="relative aspect-square bg-white border-b border-slate-100 p-4 overflow-hidden">
                        <picture>
                            <source srcset="{{ asset('images/appliances/cook-top-2brn.webp') }}" type="image/webp">
                            <img
                                src="{{ asset('images/appliances/cook-top-2brn.jpg') }}"
                                alt="ROBOTIC INDIA Two-Burner Black Glass Cook Top"
                                loading="lazy"
                                class="w-full h-full object-contain"
                            >
                        </picture>
                        <span class="absolute top-3 left-3 rounded-[2px] bg-[#D6A529] text-[#031C3D] px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wider">Upcoming Details</span>
                    </div>
                    <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                        <div class="space-y-2">
                            <h3 class="font-display text-xl font-bold text-[#111318]">Cook Tops</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">
                                Explore our cook top range, designed to complement modern kitchen spaces with practical cooking solutions.
                            </p>
                        </div>
                        <x-frontend::button :href="route('categories.cook-top')" variant="primary" size="sm" class="w-full">
                            <span>Explore Cook Tops</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </x-frontend::button>
                    </div>
                </article>
            </div>
        </div>
    </section>

    {{-- Section 4: Why Choose ROBOTIC INDIA? --}}
    <section class="py-16 sm:py-20 bg-white border-t border-[#E2E6EE]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="text-center max-w-2xl mx-auto">
                <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#062B59]">Our Philosophy</p>
                <h2 class="font-display mt-2 text-3xl sm:text-4xl font-bold text-[#111318]">Why Choose ROBOTIC INDIA?</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ([
                    ['icon' => 'wrench', 'title' => 'Practical Product Solutions', 'desc' => 'Appliance categories selected around everyday household cooking and kitchen routines.'],
                    ['icon' => 'sparkles', 'title' => 'Modern Design Focus', 'desc' => 'Clean silhouettes and black-glass finishes suited to contemporary Indian kitchens.'],
                    ['icon' => 'headphones', 'title' => 'Customer-oriented Support', 'desc' => 'Direct phone, email, and enquiry channels for product questions before you buy.'],
                    ['icon' => 'layers', 'title' => 'Growing Product Range', 'desc' => 'Expanding thoughtfully from Kitchen Chimneys into RO Water Purifiers and Cook Tops.'],
                ] as $benefit)
                    <x-frontend::feature-card
                        :icon="$benefit['icon']"
                        :title="$benefit['title']"
                        :description="$benefit['desc']"
                    />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Section 5: Enquiry CTA --}}
    <section class="py-16 bg-[#062B59] text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-5">
            <h2 class="font-display text-3xl sm:text-4xl font-bold">Looking for the Right Home Appliance?</h2>
            <p class="text-sm sm:text-base text-slate-200 max-w-2xl mx-auto leading-relaxed">
                Our team is ready to help you with product information and enquiries. Contact ROBOTIC INDIA to learn more about our product range.
            </p>
            <div class="pt-2 flex flex-wrap justify-center gap-3">
                <x-frontend::button :href="$telHref" variant="gold" size="md">
                    <i data-lucide="phone" class="w-4 h-4"></i>
                    <span>Call Now</span>
                </x-frontend::button>
                <x-frontend::button :href="'mailto:'.$email" variant="outline-light" size="md">
                    <i data-lucide="mail" class="w-4 h-4"></i>
                    <span>Email Us</span>
                </x-frontend::button>
                @if ($waNumber)
                    <x-frontend::button :href="'https://wa.me/'.$waNumber.'?text='.$waText" target="_blank" rel="noopener noreferrer" variant="outline-light" size="md">
                        <x-frontend::whatsapp-icon color="currentColor" class="w-4 h-4" />
                        <span>WhatsApp</span>
                    </x-frontend::button>
                @endif
            </div>
        </div>
    </section>
</x-frontend::layout>
