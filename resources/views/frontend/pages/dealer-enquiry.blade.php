@php
    $rawPhone = preg_replace('/\D+/', '', config('robotic.brand.phone'));
    $waNumber = strlen($rawPhone) === 10 ? '91'.$rawPhone : $rawPhone;
    $waText = urlencode('Hello ROBOTIC INDIA, I would like to submit a dealer enquiry.');
@endphp

<x-frontend::layout
    title="Become a ROBOTIC INDIA Dealer | Kitchen Chimney Business Enquiry"
    description="Interested in a business association with ROBOTIC INDIA? Submit a dealer enquiry to discuss kitchen chimney product opportunities and business requirements."
>
    @push('structured-data')
        @php
            $breadcrumbSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Dealer Enquiry', 'item' => route('dealer-enquiry')],
                ],
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endpush

    {{-- Hero --}}
    <section class="bg-gradient-to-br from-[#031C3D] to-[#062B59] text-white py-14 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
            <x-frontend::breadcrumb :items="[['label' => 'Dealer Enquiry']]" />
            <p class="inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-[#D6A529]">
                <span class="h-px w-7 bg-[#D6A529]"></span>
                <span>BUSINESS ENQUIRY</span>
            </p>
            <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight max-w-3xl leading-[1.08]">
                Let's Explore a Business Association.
            </h1>
            <p class="text-sm sm:text-base text-slate-200 max-w-2xl leading-relaxed">
                Interested in discussing a dealer or distribution opportunity with ROBOTIC INDIA? Share your business details with our team.
            </p>
            <div>
                <x-frontend::button :href="'https://wa.me/'.$waNumber.'?text='.$waText" target="_blank" rel="noopener noreferrer" variant="gold">
                    <x-frontend::whatsapp-icon color="currentColor" class="w-4 h-4" />
                    <span>Chat on WhatsApp</span>
                </x-frontend::button>
            </div>
        </div>
    </section>

    {{-- About Opportunity + Form --}}
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-5 space-y-6">
                <x-frontend::brand-logo variant="light" size="md" :linked="false" />

                <div class="space-y-3">
                    <h2 class="font-display text-2xl font-bold text-[#111318]">About the Opportunity</h2>
                    <p class="text-sm leading-relaxed text-slate-600">
                        ROBOTIC INDIA welcomes enquiries from businesses interested in discussing kitchen chimney dealership or distribution opportunities. Submitting an enquiry allows our team to review your business profile and discuss potential association possibilities directly.
                    </p>
                </div>

                <div class="rounded-[4px] bg-[#F7F8FA] border border-[#E2E6EE] p-6 space-y-3">
                    <h3 class="font-display text-lg font-bold text-[#111318]">Who Can Enquire?</h3>
                    <ul class="space-y-2 text-sm text-[#252B35]">
                        @foreach ([
                            'Retail businesses',
                            'Kitchen appliance retailers',
                            'Local business owners',
                            'Potential distribution partners',
                            'Businesses interested in kitchen chimney products',
                        ] as $who)
                            <li class="flex items-start gap-2">
                                <i data-lucide="check-circle-2" class="w-4 h-4 text-[#D6A529] shrink-0 mt-0.5"></i>
                                <span>{{ $who }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="rounded-[4px] bg-[#F7F8FA] border border-[#E2E6EE] p-6 space-y-3">
                    <h3 class="font-display text-lg font-bold text-[#111318]">Why Connect With ROBOTIC INDIA?</h3>
                    <p class="text-sm leading-relaxed text-slate-600">
                        Our product portfolio is focused exclusively on kitchen chimneys—including ROBOTIC GALAXY, ROBOTIC NEXON, and our third approved chimney model—allowing direct conversations around product requirements and regional interest.
                    </p>
                </div>

                <div class="rounded-[4px] bg-[#062B59] text-white p-6 space-y-3">
                    <h3 class="font-display text-lg font-bold text-[#D6A529]">Dealer Enquiry Process</h3>
                    <ol class="space-y-2 text-sm text-slate-200 list-decimal list-inside">
                        <li>Submit your enquiry.</li>
                        <li>Share your business information.</li>
                        <li>The team reviews the submitted details.</li>
                        <li>Discuss possible next steps directly.</li>
                    </ol>
                </div>
            </div>

            <div id="dealer-application-form" class="lg:col-span-7 bg-[#F7F8FA] rounded-[4px] border border-[#E2E6EE] p-6 sm:p-8">
                <h2 class="font-display text-xl font-bold text-[#111318] mb-5">Dealer Enquiry Form</h2>
                <x-frontend::dealer-form :categories="$categories" />
            </div>
        </div>
    </section>

    {{-- Final CTA --}}
    <section class="py-16 bg-[#F7F8FA] border-t border-[#E2E6EE]">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-5">
            <h2 class="font-display text-3xl font-bold text-[#111318]">Start a Conversation With ROBOTIC INDIA.</h2>
            <p class="text-sm sm:text-base text-slate-600 max-w-xl mx-auto">
                Have questions before submitting? Reach us at {{ config('robotic.brand.phone') }} or {{ config('robotic.brand.email') }}.
            </p>
            <div>
                <x-frontend::button href="#dealer-application-form" variant="primary" size="md">
                    <span>SUBMIT DEALER ENQUIRY</span>
                </x-frontend::button>
            </div>
        </div>
    </section>
</x-frontend::layout>
