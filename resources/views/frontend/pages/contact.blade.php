@php
    $rawPhone = preg_replace('/\D+/', '', config('robotic.brand.phone'));
    $waNumber = strlen($rawPhone) === 10 ? '91'.$rawPhone : $rawPhone;
    $waText = urlencode('Hello ROBOTIC INDIA, I would like to connect with your team.');
@endphp

<x-frontend::layout
    title="Contact ROBOTIC INDIA | Kitchen Chimney Enquiries"
    description="Contact ROBOTIC INDIA for kitchen chimney product enquiries, dealer opportunities, warranty information and general assistance."
>
    @push('structured-data')
        @php
            $breadcrumbSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Contact Us', 'item' => route('contact')],
                ],
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endpush

    {{-- Hero --}}
    <section class="bg-[#031C3D] text-white py-14 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <x-frontend::breadcrumb :items="[['label' => 'Contact Us']]" />
            <p class="inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-[#D6A529]">
                <span class="h-px w-7 bg-[#D6A529]"></span>
                <span>GET IN TOUCH</span>
            </p>
            <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight">Contact ROBOTIC INDIA</h1>
            <p class="text-sm sm:text-base text-slate-300 max-w-2xl leading-relaxed">
                Welcome to ROBOTIC INDIA. Reach out to our team for kitchen chimney product enquiries, dealer opportunities, warranty and service information, or general assistance.
            </p>
        </div>
    </section>

    {{-- Enquiry Guidance Cards --}}
    <section class="py-12 bg-[#F7F8FA] border-b border-[#E2E6EE]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="rounded-[4px] bg-white border border-[#E2E6EE] p-6 space-y-2">
                <h2 class="font-display text-lg font-bold text-[#111318]">Product Enquiry Information</h2>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Ask about ROBOTIC GALAXY, ROBOTIC NEXON, or our curved-glass kitchen chimney—including verified dimensions, installation planning, and availability.
                </p>
                <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#0757A6] hover:underline pt-1">View Kitchen Chimneys →</a>
            </div>
            <div class="rounded-[4px] bg-white border border-[#E2E6EE] p-6 space-y-2">
                <h2 class="font-display text-lg font-bold text-[#111318]">Dealer Enquiry Information</h2>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Interested in a retail or distribution association with ROBOTIC INDIA? Submit your business details through our dedicated dealer enquiry channel.
                </p>
                <a href="{{ route('dealer-enquiry') }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#0757A6] hover:underline pt-1">Go to Dealer Enquiry →</a>
            </div>
            <div class="rounded-[4px] bg-white border border-[#E2E6EE] p-6 space-y-2">
                <h2 class="font-display text-lg font-bold text-[#111318]">Warranty &amp; Service Information</h2>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Need help confirming warranty terms or submitting a service request? Visit our support page or share your chimney model details below.
                </p>
                <a href="{{ route('warranty-service') }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#0757A6] hover:underline pt-1">Warranty &amp; Service →</a>
            </div>
        </div>
    </section>

    {{-- Contact Details + Form --}}
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-5 space-y-5">
                <div class="rounded-[4px] bg-[#F7F8FA] border border-[#E2E6EE] p-6 space-y-4">
                    <x-frontend::brand-logo variant="light" size="md" :linked="false" />
                    <h2 class="font-display text-lg font-bold text-[#111318]">Official Contact Details</h2>
                    <div class="space-y-3 text-sm">
                        <p><strong>Company:</strong> {{ config('robotic.brand.name') }}</p>
                        <p><strong>Owner:</strong> {{ config('robotic.brand.owner') }}</p>
                        <p><strong>Phone:</strong> <a href="tel:{{ preg_replace('/\s+/', '', config('robotic.brand.phone')) }}" class="text-[#0757A6] font-semibold">{{ config('robotic.brand.phone') }}</a></p>
                        <p><strong>Email:</strong> <a href="mailto:{{ config('robotic.brand.email') }}" class="text-[#0757A6] font-semibold">{{ config('robotic.brand.email') }}</a></p>
                        <p class="text-xs leading-relaxed text-slate-600">
                            <strong class="text-[#111318] block mb-1">Verified Company Address:</strong>
                            {{ config('robotic.brand.address') }}
                        </p>
                    </div>
                    <div class="pt-2">
                        <x-frontend::button :href="'https://wa.me/'.$waNumber.'?text='.$waText" target="_blank" rel="noopener noreferrer" variant="gold" size="sm">
                            <x-frontend::whatsapp-icon color="currentColor" class="w-4 h-4" />
                            <span>WhatsApp Click-to-Chat</span>
                        </x-frontend::button>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 bg-[#F7F8FA] rounded-[4px] border border-[#E2E6EE] p-6 sm:p-8">
                <h2 class="font-display text-xl font-bold text-[#111318] mb-5">Send Us a Message</h2>
                <x-frontend::contact-form />
            </div>
        </div>
    </section>
</x-frontend::layout>
