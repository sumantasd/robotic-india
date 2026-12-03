<x-frontend::layout
    title="Kitchen Chimney Warranty & Service Information | ROBOTIC INDIA"
    description="Find warranty and service enquiry information for ROBOTIC INDIA kitchen chimneys. Contact our team for applicable product terms and assistance."
>
    @push('structured-data')
        @php
            $breadcrumbSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Warranty & Service', 'item' => route('warranty-service')],
                ],
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endpush

    {{-- Hero --}}
    <section class="bg-[#031C3D] text-white py-14 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <x-frontend::breadcrumb :items="[['label' => 'Warranty & Service']]" />
            <p class="inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-[#D6A529]">
                <span class="h-px w-7 bg-[#D6A529]"></span>
                <span>WARRANTY &amp; SERVICE ENQUIRIES</span>
            </p>
            <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight max-w-3xl leading-[1.08]">
                Product Support Starts With Clear Information.
            </h1>
            <p class="text-sm sm:text-base text-slate-300 max-w-2xl leading-relaxed">
                Find out how to contact ROBOTIC INDIA for warranty-related questions, product assistance and service enquiries.
            </p>
        </div>
    </section>

    {{-- Support Approach & Understanding Product Warranty --}}
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-5 space-y-6">
                <div class="space-y-3">
                    <h2 class="font-display text-2xl font-bold text-[#111318]">Our Support Approach</h2>
                    <p class="text-sm leading-relaxed text-slate-600">
                        Clear communication is essential when you need assistance with a kitchen chimney. Our team provides direct enquiry channels so customers can ask about product terms, installation requirements, or service support without confusion.
                    </p>
                </div>

                <div class="rounded-[4px] bg-[#F7F8FA] border border-[#E2E6EE] p-6 space-y-3">
                    <h2 class="font-display text-xl font-bold text-[#111318]">Understanding Product Warranty</h2>
                    <p class="text-sm leading-relaxed text-slate-600">
                        Warranty coverage, duration, exclusions, and applicable terms may vary by product model and must be confirmed using the official product warranty documentation provided with your purchase or by contacting our team directly.
                    </p>
                </div>

                <div class="rounded-[4px] bg-[#F7F8FA] border border-[#E2E6EE] p-6 space-y-3">
                    <h3 class="font-display text-lg font-bold text-[#111318]">Before Requesting Service</h3>
                    <p class="text-xs text-slate-500">Keep these details ready so we can review your enquiry smoothly:</p>
                    <ul class="space-y-2 text-sm text-[#252B35]">
                        @foreach ([
                            'Product model name',
                            'Purchase invoice or proof of purchase',
                            'Product serial number, if available',
                            'Purchase date',
                            'Description of the issue',
                            'Customer contact information',
                        ] as $check)
                            <li class="flex items-start gap-2">
                                <i data-lucide="check-circle-2" class="w-4 h-4 text-[#D6A529] shrink-0 mt-0.5"></i>
                                <span>{{ $check }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="rounded-[4px] bg-[#062B59] text-white p-6 space-y-2 text-sm">
                    <h3 class="font-display text-base font-bold text-[#D6A529]">How to Submit a Service Enquiry</h3>
                    <p class="text-xs text-slate-200 leading-relaxed">
                        Submit your details using the form alongside, or reach out directly via phone or email so our team can assist you.
                    </p>
                    <p class="pt-1"><strong>Phone:</strong> <a href="tel:{{ preg_replace('/\s+/', '', config('robotic.brand.phone')) }}" class="hover:text-[#D6A529]">{{ config('robotic.brand.phone') }}</a></p>
                    <p><strong>Email:</strong> <a href="mailto:{{ config('robotic.brand.email') }}" class="hover:text-[#D6A529]">{{ config('robotic.brand.email') }}</a></p>
                </div>
            </div>

            <div id="service-enquiry-form" class="lg:col-span-7 bg-[#F7F8FA] rounded-[4px] border border-[#E2E6EE] p-6 sm:p-8">
                <h2 class="font-display text-xl font-bold text-[#111318] mb-2">Service &amp; Warranty Enquiry Form</h2>
                <p class="text-xs text-slate-600 mb-5">
                    Please mention your kitchen chimney model, purchase date (optional), and issue type in your message so our team can review your request.
                </p>
                <x-frontend::contact-form productInterest="Warranty / Service Support" />
            </div>
        </div>
    </section>

    {{-- FAQ Section --}}
    <section class="py-16 bg-[#F7F8FA] border-y border-[#E2E6EE]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="text-center max-w-2xl mx-auto">
                <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#062B59]">Common Questions</p>
                <h2 class="font-display mt-2 text-2xl sm:text-3xl font-bold text-[#111318]">Frequently Asked Questions</h2>
            </div>

            <x-frontend::faq-accordion :faqs="[
                [
                    'category' => 'Warranty',
                    'question' => 'How can I enquire about product warranty?',
                    'answer' => 'You can submit a warranty enquiry using the form above or contact our team on 99329 08036 / roboticindia29@gmail.com with your model name and purchase details.',
                ],
                [
                    'category' => 'Service',
                    'question' => 'What information should I provide for service assistance?',
                    'answer' => 'Please share your product model name, purchase invoice or proof of purchase, serial number (if available), purchase date, a brief description of the issue, and your contact information.',
                ],
                [
                    'category' => 'Product Info',
                    'question' => 'Where can I find my product model details?',
                    'answer' => 'Your chimney model name appears on the product fascia or packaging, on your purchase invoice, and in your product documentation.',
                ],
                [
                    'category' => 'Coverage',
                    'question' => 'Does warranty coverage vary by model?',
                    'answer' => 'Yes. Warranty coverage, duration, and exclusions can vary by product model and should always be confirmed using the official product warranty documentation.',
                ],
                [
                    'category' => 'Contact',
                    'question' => 'How can I contact ROBOTIC INDIA?',
                    'answer' => 'You can call us on 99329 08036, email roboticindia29@gmail.com, or submit a message through our Contact Us or Warranty & Service pages.',
                ],
            ]" />
        </div>
    </section>

    {{-- Final CTA --}}
    <section class="py-16 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-5">
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#111318]">Need Help With Your ROBOTIC INDIA Chimney?</h2>
            <p class="text-sm sm:text-base text-slate-600 max-w-xl mx-auto">
                Share your enquiry with our team or visit our Contact Us page for direct phone and email details.
            </p>
            <div class="flex flex-wrap justify-center gap-3 pt-1">
                <x-frontend::button href="#service-enquiry-form" variant="primary" size="md">
                    <span>SUBMIT SERVICE ENQUIRY</span>
                </x-frontend::button>
                <x-frontend::button :href="route('contact')" variant="outline" size="md">
                    <span>CONTACT US</span>
                </x-frontend::button>
            </div>
        </div>
    </section>
</x-frontend::layout>
