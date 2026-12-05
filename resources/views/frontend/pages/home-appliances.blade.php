@php
    $phone = ($siteSettings['contact_phone'] ?? null) ?: config('robotic.brand.phone');
    $waRaw = preg_replace('/\D+/', '', $phone);
    $waNumber = strlen($waRaw) === 10 ? '91'.$waRaw : $waRaw;
    $waText = urlencode('Hello ROBOTIC INDIA, I would like to learn more about your brand and services.');
@endphp

<x-frontend::layout
    title="Home Appliances | ROBOTIC INDIA"
    description="Discover ROBOTIC INDIA Home Appliances — smart solutions for better everyday living focused on quality, thoughtful innovation, and customer satisfaction."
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

    {{-- 1. Hero Section --}}
    <section class="bg-[#031C3D] text-white py-14 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-7 space-y-5">
                <x-frontend::breadcrumb :items="[['label' => 'Home Appliances']]" />
                <p class="inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-[#D6A529]">
                    <span class="h-px w-7 bg-[#D6A529]"></span>
                    <span>ROBOTIC INDIA</span>
                </p>
                <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight leading-[1.08]">
                    Smart Solutions for Better Everyday Living
                </h1>
                <p class="text-sm sm:text-base text-slate-300 max-w-2xl leading-relaxed">
                    Discover a world of convenience, comfort, and thoughtful innovation with ROBOTIC INDIA. We are committed to making everyday household living simpler through quality-focused solutions and a customer-first approach.
                </p>
                <div class="pt-2 flex flex-wrap gap-3">
                    <x-frontend::button :href="route('about')" variant="gold" size="md">
                        <span>Explore ROBOTIC INDIA</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </x-frontend::button>
                    <x-frontend::button :href="route('contact')" variant="outline-light" size="md">
                        <span>Contact Us</span>
                    </x-frontend::button>
                </div>
            </div>

            {{-- Clean Brand-Focused Visual --}}
            <div class="lg:col-span-5">
                <div class="rounded-[4px] bg-gradient-to-br from-[#062B59] to-[#02142D] border border-[#D6A529]/30 p-8 sm:p-10 shadow-xl space-y-6">
                    <x-frontend::brand-logo variant="dark" size="lg" :linked="false" />
                    <div class="h-px w-full bg-white/10"></div>
                    <div class="grid grid-cols-2 gap-4 text-xs">
                        <div class="rounded-[4px] bg-white/5 border border-white/10 p-4 space-y-1.5">
                            <i data-lucide="shield-check" class="w-5 h-5 text-[#D6A529]"></i>
                            <p class="font-bold text-white">Quality First</p>
                            <p class="text-slate-300 leading-relaxed">Dependable standards for modern homes.</p>
                        </div>
                        <div class="rounded-[4px] bg-white/5 border border-white/10 p-4 space-y-1.5">
                            <i data-lucide="sparkles" class="w-5 h-5 text-[#D6A529]"></i>
                            <p class="font-bold text-white">Thoughtful Living</p>
                            <p class="text-slate-300 leading-relaxed">Practical convenience every day.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Introduction Section --}}
    <section class="py-16 bg-white border-b border-[#E2E6EE]">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-5">
            <p class="inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-[#062B59]">
                <span class="h-px w-7 bg-[#D6A529]"></span>
                <span>OUR PURPOSE</span>
                <span class="h-px w-7 bg-[#D6A529]"></span>
            </p>
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#111318]">Welcome to ROBOTIC INDIA</h2>
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                ROBOTIC INDIA is dedicated to bringing quality, reliability, and innovation into everyday living. We believe that a better home begins with thoughtful solutions, dependable quality, and a commitment to customer satisfaction.
            </p>
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                Our focus is to create a brand that people can trust through consistent service, responsible business practices, and a vision for better living.
            </p>
        </div>
    </section>

    {{-- 3. Brand Values Section --}}
    <section class="py-16 sm:py-20 bg-[#F7F8FA]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="text-center max-w-2xl mx-auto space-y-2">
                <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#062B59]">Brand Values</p>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#111318]">Our Commitment to Better Living</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ([
                    ['icon' => 'award', 'title' => 'Quality First', 'desc' => 'We believe in maintaining quality and reliability in everything we do.'],
                    ['icon' => 'lightbulb', 'title' => 'Thoughtful Innovation', 'desc' => 'We embrace modern ideas to make everyday living more convenient.'],
                    ['icon' => 'heart-handshake', 'title' => 'Customer Satisfaction', 'desc' => 'Building lasting relationships through trust, care, and dependable support.'],
                    ['icon' => 'headphones', 'title' => 'Reliable Service', 'desc' => 'We value long-term customer relationships and responsible after-sales support.'],
                ] as $val)
                    <x-frontend::feature-card
                        :icon="$val['icon']"
                        :title="$val['title']"
                        :description="$val['desc']"
                    />
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. Why Choose ROBOTIC INDIA? --}}
    <section class="py-16 sm:py-20 bg-white border-t border-[#E2E6EE]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-5 space-y-4">
                <p class="inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-[#062B59]">
                    <span class="h-px w-7 bg-[#D6A529]"></span>
                    <span>OUR PRINCIPLES</span>
                </p>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#111318]">Why Choose ROBOTIC INDIA?</h2>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    Our commitment goes beyond everyday solutions. We focus on quality, trust, customer satisfaction, and building a brand that grows with the needs of modern households.
                </p>
            </div>

            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach ([
                    ['icon' => 'check-circle-2', 'title' => 'Commitment to Quality'],
                    ['icon' => 'users', 'title' => 'Customer-Focused Approach'],
                    ['icon' => 'trending-up', 'title' => 'Continuous Improvement'],
                    ['icon' => 'shield-check', 'title' => 'Trusted Brand Values'],
                ] as $point)
                    <div class="rounded-[4px] bg-[#F7F8FA] border border-[#E2E6EE] p-5 flex items-center gap-3.5">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-[4px] bg-[#062B59] text-[#D6A529] shrink-0">
                            <i data-lucide="{{ $point['icon'] }}" class="w-5 h-5"></i>
                        </span>
                        <h3 class="font-display text-base font-bold text-[#111318]">{{ $point['title'] }}</h3>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. Final CTA Section --}}
    <section class="py-16 bg-[#062B59] text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-5">
            <h2 class="font-display text-3xl sm:text-4xl font-bold">Making Everyday Living Better</h2>
            <p class="text-sm sm:text-base text-slate-200 max-w-2xl mx-auto leading-relaxed">
                We believe in creating meaningful value through quality, innovation, and customer trust. Connect with ROBOTIC INDIA to learn more about our brand and services.
            </p>
            <div class="pt-2 flex flex-wrap justify-center gap-3">
                <x-frontend::button :href="route('contact')" variant="gold" size="md">
                    <span>Contact Us</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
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
