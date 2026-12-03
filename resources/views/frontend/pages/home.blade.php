<x-frontend::layout
    title="ROBOTIC INDIA | Kitchen Chimneys — Smarter Kitchens, Inspired Living"
    description="Explore ROBOTIC INDIA's exclusive Kitchen Chimneys collection: ROBOTIC GALAXY, ROBOTIC NEXON, and ROBOTIC NEXON™."
>
    @push('preload')
        <link rel="preload" as="image" href="{{ asset('images/hero/robotic-galaxy-hero.webp') }}" media="(min-width: 768px)">
        <link rel="preload" as="image" href="{{ asset('images/hero/robotic-galaxy-hero-mobile.webp') }}" media="(max-width: 767px)">
    @endpush

    {{-- 3-Slide Product Hero Slider --}}
    <x-frontend::hero-slider :slides="$heroSlides ?? []" />

    {{-- Advantage Strip --}}
    <section id="brand-advantage" class="bg-[#EEF1F5] border-b border-[#E2E6EE] py-7">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-5">
            @foreach ([
                ['icon' => 'sparkles', 'label' => 'AI Autoclean', 'sub' => 'On selected chimneys'],
                ['icon' => 'wind', 'label' => 'Powerful Suction', 'sub' => 'Built for Indian cooking'],
                ['icon' => 'gem', 'label' => 'Premium Quality', 'sub' => 'Refined glass fascia'],
                ['icon' => 'heart', 'label' => 'Indian at Heart', 'sub' => 'Made for modern kitchens'],
                ['icon' => 'shield-check', 'label' => 'Warranty Support', 'sub' => 'Clear service terms'],
                ['icon' => 'headphones', 'label' => 'Reliable Service', 'sub' => 'Direct assistance'],
            ] as $adv)
                <div class="flex items-start gap-3">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-[4px] bg-white border border-[#E2E6EE] text-[#062B59] shrink-0">
                        <i data-lucide="{{ $adv['icon'] }}" class="w-4 h-4"></i>
                    </span>
                    <div>
                        <p class="text-xs font-bold text-[#111318]">{{ $adv['label'] }}</p>
                        <p class="text-[11px] text-slate-500 mt-0.5">{{ $adv['sub'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Three Featured Kitchen Chimney Products --}}
    <section id="products" class="py-16 sm:py-22 bg-[#FCFCFD]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <p class="inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-[#062B59]">
                    <span class="h-px w-7 bg-[#D6A529]"></span>
                    <span>Kitchen Chimneys</span>
                    <span class="h-px w-7 bg-[#D6A529]"></span>
                </p>
                <h2 class="font-display mt-3 text-3xl sm:text-4xl lg:text-[42px] font-bold tracking-tight text-[#111318] leading-[1.04]">
                    OUR KITCHEN CHIMNEY <span class="text-[#0757A6]">COLLECTION</span>
                </h2>
                <p class="mt-3 text-sm text-slate-600">
                    Explore our three signature kitchen chimney models engineered for Indian cooking.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 reveal">
                @foreach ($featuredProducts as $product)
                    <x-frontend::product-card :product="$product" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Individual Chimney Product Showcases (3 Alternating Editorial Sections) --}}
    <section class="py-16 sm:py-20 bg-white border-t border-[#E2E6EE]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            <div class="text-center max-w-2xl mx-auto">
                <p class="inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-[#062B59]">
                    <span class="h-px w-7 bg-[#D6A529]"></span>
                    <span>In Detail</span>
                    <span class="h-px w-7 bg-[#D6A529]"></span>
                </p>
                <h2 class="font-display mt-3 text-3xl sm:text-4xl font-bold tracking-tight text-[#111318]">
                    THREE SIGNATURE <span class="text-[#0757A6]">KITCHEN CHIMNEYS</span>
                </h2>
            </div>

            @php
                $rawPhone = preg_replace('/\D+/', '', config('robotic.brand.phone'));
                $waNumber = strlen($rawPhone) === 10 ? '91'.$rawPhone : $rawPhone;
            @endphp

            @foreach ($featuredProducts as $idx => $chimney)
                @php
                    $isReversed = $idx % 2 === 1;
                    $waModelMsg = urlencode('Hello ROBOTIC INDIA, I would like to enquire about the '.$chimney['name'].' Kitchen Chimney.');
                @endphp
                <div class="reveal grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center {{ $idx > 0 ? 'pt-12 border-t border-slate-100' : '' }}">
                    <div class="lg:col-span-6 {{ $isReversed ? 'lg:order-2' : '' }}">
                        <div class="relative aspect-[4/5] sm:aspect-[4/4] rounded-[4px] overflow-hidden border border-[#E2E6EE] bg-[#EEF1F5] shadow-sm">
                            <picture>
                                <source srcset="{{ asset($chimney['image']) }}" type="image/webp">
                                <img
                                    src="{{ asset($chimney['image_fallback'] ?? $chimney['image']) }}"
                                    alt="{{ $chimney['name'] }} Kitchen Chimney"
                                    loading="lazy"
                                    class="w-full h-full object-cover object-top"
                                >
                            </picture>
                            <span class="absolute top-4 left-4 rounded-[2px] bg-[#062B59] text-white px-3 py-1 text-[11px] font-bold uppercase tracking-wider">
                                0{{ $idx + 1 }} · {{ $chimney['model'] }}
                            </span>
                        </div>
                    </div>

                    <div class="lg:col-span-6 space-y-5 {{ $isReversed ? 'lg:order-1' : '' }}">
                        <p class="inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-[#D6A529]">
                            <span class="h-px w-7 bg-[#D6A529]"></span>
                            <span>{{ $chimney['category_name'] }}</span>
                        </p>
                        <h3 class="font-display text-2xl sm:text-4xl font-bold tracking-tight text-[#111318]">
                            {{ $chimney['name'] }}
                        </h3>
                        <p class="text-sm sm:text-base leading-relaxed text-slate-600">
                            {{ $chimney['summary'] }}
                        </p>

                        <div class="flex flex-wrap gap-2">
                            @foreach ($chimney['features'] as $feat)
                                <span class="inline-flex items-center gap-1.5 rounded-[2px] bg-[#F7F8FA] border border-[#E2E6EE] px-3 py-1.5 text-xs font-semibold text-[#062B59]">
                                    <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-[#D6A529]"></i>
                                    {{ $feat }}
                                </span>
                            @endforeach
                        </div>

                        <div class="pt-2 flex flex-wrap gap-3">
                            <x-frontend::button :href="route('products.show', $chimney['slug'])" variant="primary" size="sm">
                                <span>Product Details</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </x-frontend::button>
                            <x-frontend::button :href="route('contact', ['product' => $chimney['name']])" variant="outline" size="sm">
                                <span>Enquire Now</span>
                            </x-frontend::button>
                            <x-frontend::button :href="'https://wa.me/'.$waNumber.'?text='.$waModelMsg" target="_blank" rel="noopener noreferrer" variant="gold" size="sm">
                                <x-frontend::whatsapp-icon color="currentColor" class="w-3.5 h-3.5" />
                                <span>WhatsApp</span>
                            </x-frontend::button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Product Comparison Section --}}
    <section class="py-16 bg-[#EEF1F5] border-y border-[#E2E6EE]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <p class="inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-[#062B59]">
                    <span class="h-px w-7 bg-[#D6A529]"></span>
                    <span>Side-by-Side Overview</span>
                    <span class="h-px w-7 bg-[#D6A529]"></span>
                </p>
                <h2 class="font-display mt-3 text-2xl sm:text-4xl font-bold tracking-tight text-[#111318]">
                    COMPARE OUR <span class="text-[#0757A6]">CHIMNEY MODELS</span>
                </h2>
                <p class="mt-2 text-sm text-slate-600">
                    Comparison based on verified visual attributes. Exact sizes, suction ratings, and pricing are editable in the Admin Panel.
                </p>
            </div>

            <div class="overflow-x-auto bg-white rounded-[4px] border border-[#E2E6EE] shadow-xs">
                <table class="w-full text-left border-collapse min-w-[640px]">
                    <thead>
                        <tr class="bg-[#062B59] text-white text-xs uppercase tracking-wider">
                            <th class="p-4 font-bold">Attribute</th>
                            @foreach ($featuredProducts as $prod)
                                <th class="p-4 font-bold">{{ $prod['name'] }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-sm">
                        <tr>
                            <td class="p-4 font-semibold text-slate-600">Model</td>
                            @foreach ($featuredProducts as $prod)
                                <td class="p-4 font-bold text-[#111318]">{{ $prod['model'] }}</td>
                            @endforeach
                        </tr>
                        <tr class="bg-[#F7F8FA]">
                            <td class="p-4 font-semibold text-slate-600">Display &amp; Control</td>
                            @foreach ($featuredProducts as $prod)
                                <td class="p-4 text-slate-700">{{ $prod['specifications']['Display & Control'] ?? 'Configurable' }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="p-4 font-semibold text-slate-600">Filter / Intake</td>
                            @foreach ($featuredProducts as $prod)
                                <td class="p-4 text-slate-700">{{ $prod['specifications']['Filter / Intake'] ?? 'Configurable' }}</td>
                            @endforeach
                        </tr>
                        <tr class="bg-[#F7F8FA]">
                            <td class="p-4 font-semibold text-slate-600">Lighting</td>
                            @foreach ($featuredProducts as $prod)
                                <td class="p-4 text-slate-700">{{ $prod['specifications']['Lighting'] ?? 'Dual LED' }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="p-4 font-semibold text-slate-600">Available Sizes &amp; Price</td>
                            @foreach ($featuredProducts as $prod)
                                <td class="p-4 text-xs text-slate-500">Configurable via Admin Panel</td>
                            @endforeach
                        </tr>
                        <tr class="bg-[#F7F8FA]">
                            <td class="p-4 font-semibold text-slate-600">Action</td>
                            @foreach ($featuredProducts as $prod)
                                <td class="p-4">
                                    <a href="{{ route('products.show', $prod['slug']) }}" class="text-xs font-bold text-[#0757A6] hover:underline inline-flex items-center gap-1">
                                        <span>View Details</span>
                                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                    </a>
                                </td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- Kitchen Chimney Technology & Features --}}
    <section id="technology" class="py-16 sm:py-22 bg-[#031C3D] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-5 space-y-6">
                <p class="inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-[#D6A529]">
                    <span class="h-px w-8 bg-[#D6A529]"></span>
                    <span>Chimney Engineering</span>
                </p>
                <h2 class="font-display text-3xl sm:text-4xl lg:text-[44px] font-bold tracking-tight leading-[1.02]">
                    SMART FEATURES.<br>
                    <span class="text-[#D6A529]">MORE ROOM TO LIVE.</span>
                </h2>
                <p class="text-sm leading-relaxed text-slate-300">
                    Each kitchen chimney feature is clearly mapped to the models where it is available.
                </p>

                <div class="rounded-[4px] overflow-hidden border border-white/15 bg-[#062B59]">
                    <picture>
                        <source srcset="{{ asset('images/products/robotic-nexon-1.webp') }}" type="image/webp">
                        <img
                            src="{{ asset('images/products/robotic-nexon-1.jpg') }}"
                            alt="ROBOTIC NEXON AI Autoclean Kitchen Chimney"
                            loading="lazy"
                            class="w-full aspect-[4/3] object-cover object-top"
                        >
                    </picture>
                </div>

                <div>
                    <a href="{{ route('technology') }}" class="inline-flex items-center gap-2 rounded-[2px] bg-[#D6A529] hover:bg-white text-[#111318] px-6 py-3 text-[11px] font-bold uppercase tracking-[0.14em] transition-colors">
                        <span>Explore Chimney Technology</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach ($technologies as $tech)
                    <div class="rounded-[4px] bg-white/5 border border-white/10 p-5 hover:border-[#D6A529]/60 transition-colors">
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-[4px] bg-[#D6A529]/15 text-[#F1D477]">
                                <i data-lucide="{{ $tech['icon'] }}" class="w-5 h-5"></i>
                            </span>
                            <span class="rounded-[2px] bg-white/10 px-2.5 py-0.5 text-[10px] font-semibold text-[#F1D477]">
                                {{ $tech['applicability'] }}
                            </span>
                        </div>
                        <h3 class="font-display mt-3.5 text-base font-bold text-white">{{ $tech['name'] }}</h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-300">{{ $tech['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Warranty & Service + Brand Story --}}
    <section id="brand-story" class="relative min-h-[440px] sm:min-h-[500px] bg-[#111318] text-[#FCFCFD] overflow-hidden flex items-center" aria-labelledby="story-heading">
        <picture>
            <source srcset="{{ asset('images/products/robotic-nexon-2.webp') }}" type="image/webp">
            <img
                src="{{ asset('images/products/robotic-nexon-2.jpg') }}"
                alt="ROBOTIC NEXON™ Kitchen Chimney in an Indian family kitchen"
                loading="lazy"
                class="absolute inset-0 w-full h-full object-cover object-top"
            >
        </picture>
        <div class="story-shade absolute inset-0"></div>

        <div class="relative z-10 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
            <div class="max-w-xl space-y-5">
                <p class="inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-[#D6A529]">
                    <span class="h-px w-8 bg-[#D6A529]"></span>
                    <span>Warranty &amp; Reliable Service</span>
                </p>
                <h2 id="story-heading" class="font-display text-3xl sm:text-5xl font-bold tracking-tight leading-[1.02]">
                    ENGINEERED FOR<br>
                    <span class="text-[#D6A529]">CLEANER KITCHENS.</span>
                </h2>
                <p class="text-sm sm:text-base text-slate-200">
                    Backed by ISO 9001:2015 quality management and dedicated after-sales service support for every ROBOTIC INDIA kitchen chimney.
                </p>

                <div class="pt-3 flex flex-wrap gap-3">
                    <a href="{{ route('warranty-service') }}" class="inline-flex items-center gap-2 rounded-[2px] bg-[#D6A529] hover:bg-white text-[#111318] px-6 py-3 text-[11px] font-bold uppercase tracking-[0.14em] transition-colors">
                        <span>Warranty &amp; Service</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                    <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 rounded-[2px] border border-white/50 bg-white/10 hover:bg-white/20 text-white px-6 py-3 text-[11px] font-bold uppercase tracking-[0.14em] transition-colors">
                        <span>Product Enquiry</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Dealer Partnership --}}
    <section id="dealer-enquiry" class="py-16 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-[4px] bg-gradient-to-br from-[#031C3D] to-[#062B59] text-white p-8 sm:p-12 lg:p-14 grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                <div class="lg:col-span-5 space-y-5">
                    <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#F1D477]">Partner With Us</p>
                    <h2 class="font-display text-2xl sm:text-4xl font-bold tracking-tight">GROW WITH <span class="text-[#D6A529]">ROBOTIC INDIA.</span></h2>
                    <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                        Partner with ROBOTIC INDIA to bring our GALAXY and NEXON kitchen chimneys to more homes in your region.
                    </p>
                    <div class="pt-2">
                        <x-frontend::button :href="route('dealer-enquiry')" variant="gold">
                            <span>Become a Dealer</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </x-frontend::button>
                    </div>
                </div>
                <div class="lg:col-span-7 bg-white rounded-[4px] p-6 sm:p-8 text-[#252B35]">
                    <x-frontend::dealer-form :categories="$categories" />
                </div>
            </div>
        </div>
    </section>

    {{-- Customer Testimonials --}}
    <section id="testimonials" class="py-16 sm:py-20 bg-[#EEF1F5] border-y border-[#E2E6EE]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <x-frontend::section-heading
                eyebrow="What You Think Matters"
                title="REAL HOMES. REAL VOICES."
                subtitle="Only verified and Admin-approved customer testimonials are published here."
            />
            <x-frontend::testimonial-slider :testimonials="$testimonials ?? []" />
        </div>
    </section>

    {{-- Asymmetric 2-Column FAQ --}}
    <section id="faq" class="py-16 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-4 space-y-4">
                <p class="inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-[#062B59]">
                    <span class="h-px w-7 bg-[#D6A529]"></span>
                    <span>Good to Know</span>
                </p>
                <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-tight text-[#111318] leading-[1.04]">
                    A FEW THINGS<br>
                    <span class="text-[#0757A6]">YOU MIGHT BE WONDERING.</span>
                </h2>
                <p class="text-sm text-slate-600">
                    Clear answers about our kitchen chimneys, features, warranty support, and dealership process.
                </p>
                <a href="{{ route('contact') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#062B59] hover:text-[#0757A6]">
                    <span>Still have a question?</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>
            <div class="lg:col-span-8">
                <x-frontend::faq-accordion :faqs="$faqs" />
            </div>
        </div>
    </section>

    {{-- Blog / Journal --}}
    <section id="journal" class="py-16 sm:py-20 bg-[#EEF1F5] border-y border-[#E2E6EE]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 mb-10">
                <x-frontend::section-heading
                    eyebrow="Notes From The Kitchen"
                    title="LATEST FROM ROBOTIC INDIA."
                    subtitle="Kitchen chimney buying guides and care insights (demonstration articles for Phase 2)."
                    align="left"
                />
                <x-frontend::button :href="route('blog.index')" variant="outline" size="sm">
                    <span>Read Journal</span>
                </x-frontend::button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 reveal">
                @foreach ($latestBlogs as $post)
                    <article class="group bg-white rounded-[4px] border border-[#E2E6EE] overflow-hidden shadow-xs hover:shadow-xl hover:border-[#0757A6]/40 transition-all duration-300 flex flex-col">
                        <a href="{{ route('blog.show', $post['slug']) }}" class="relative aspect-[16/10] bg-[#031C3D] overflow-hidden block">
                            <img
                                src="{{ asset($post['image']) }}"
                                alt="{{ $post['image_alt'] ?? $post['title'] }}"
                                loading="lazy"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                            >
                            <span class="absolute top-3 left-3 rounded-[2px] bg-white/95 backdrop-blur-xs px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-[#062B59] border border-slate-200">
                                {{ $post['category'] }}
                            </span>
                        </a>
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-[#D6A529]">{{ $post['published_at'] }}</p>
                                <h3 class="font-display mt-2 text-base font-bold text-[#111318] leading-snug">
                                    <a href="{{ route('blog.show', $post['slug']) }}" class="hover:text-[#0757A6] transition-colors">
                                        {{ $post['title'] }}
                                    </a>
                                </h3>
                                <p class="mt-2 text-sm text-slate-600 line-clamp-3">{{ $post['excerpt'] }}</p>
                            </div>
                            <a href="{{ route('blog.show', $post['slug']) }}" class="mt-4 inline-flex items-center gap-1.5 text-xs font-bold text-[#062B59] hover:text-[#0757A6]">
                                <span>Read Article</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Contact CTA --}}
    <section id="contact" class="py-16 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-5 space-y-6">
                <x-frontend::section-heading
                    eyebrow="Get In Touch"
                    title="LET'S TALK GOOD KITCHENS."
                    subtitle="Reach out to our team for kitchen chimney recommendations, wholesale orders, or service assistance."
                    align="left"
                />

                <div class="space-y-4 text-sm">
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
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Business Email</p>
                            <a href="mailto:{{ config('robotic.brand.email') }}" class="font-bold text-[#111318] hover:text-[#0757A6]">{{ config('robotic.brand.email') }}</a>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-[4px] bg-[#062B59]/8 text-[#062B59] shrink-0">
                            <i data-lucide="map-pin" class="w-5 h-5"></i>
                        </span>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Registered Address</p>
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

    <x-frontend::newsletter />
</x-frontend::layout>
