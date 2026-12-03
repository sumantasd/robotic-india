<x-frontend::layout
    title="Kitchen Chimney Technology | ROBOTIC INDIA"
    description="Explore the design considerations, product information and technology-related details of ROBOTIC INDIA kitchen chimneys. Make an informed choice for your kitchen."
>
    @push('structured-data')
        @php
            $breadcrumbSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Technology', 'item' => route('technology')],
                ],
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endpush

    {{-- Hero --}}
    <section class="bg-[#031C3D] text-white py-14 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <x-frontend::breadcrumb :items="[['label' => 'Technology']]" />
            <p class="inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-[#D6A529]">
                <span class="h-px w-7 bg-[#D6A529]"></span>
                <span>KITCHEN CHIMNEY DESIGN &amp; TECHNOLOGY</span>
            </p>
            <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight max-w-3xl leading-[1.08]">
                Understanding the Details Behind Your Kitchen Chimney.
            </h1>
            <p class="text-sm sm:text-base text-slate-300 max-w-2xl leading-relaxed">
                Selecting a kitchen chimney is easier when you understand how design, verified specifications, and kitchen compatibility work together in everyday cooking.
            </p>
        </div>
    </section>

    {{-- Role of a Kitchen Chimney & Design Integration --}}
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-10">
            <div class="rounded-[4px] bg-[#F7F8FA] border border-[#E2E6EE] p-7 space-y-4">
                <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#062B59]">Everyday Purpose</p>
                <h2 class="font-display text-2xl font-bold text-[#111318]">The Role of a Kitchen Chimney</h2>
                <p class="text-sm sm:text-base leading-relaxed text-slate-600">
                    Daily cooking—especially sautéing, frying, and tempering spices—releases smoke, steam, airborne grease particles, and lingering cooking aromas. Over time, these vapours can settle on cabinets, walls, and surrounding surfaces.
                </p>
                <p class="text-sm sm:text-base leading-relaxed text-slate-600">
                    A kitchen chimney is positioned above the cooking zone to help capture and vent smoke and vapours away from the worktop, supporting a cleaner-looking, more comfortable kitchen environment.
                </p>
            </div>

            <div class="rounded-[4px] bg-[#F7F8FA] border border-[#E2E6EE] p-7 space-y-4">
                <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#062B59]">Layout &amp; Aesthetics</p>
                <h2 class="font-display text-2xl font-bold text-[#111318]">Design &amp; Kitchen Integration</h2>
                <p class="text-sm sm:text-base leading-relaxed text-slate-600">
                    A modern kitchen chimney is also a visible part of your kitchen cabinetry. Hood width, fascia angle, mounting height, and finish all influence how naturally the appliance integrates with your wall tiles, overhead cabinets, and cooktop lighting.
                </p>
                <p class="text-sm sm:text-base leading-relaxed text-slate-600">
                    Before finalizing a model, consider the available wall width, electrical socket position, and ducting route so the installation looks neat and functions smoothly.
                </p>
            </div>
        </div>
    </section>

    {{-- Understanding Specifications & Maintenance --}}
    <section class="py-16 bg-[#F7F8FA] border-y border-[#E2E6EE]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-6 space-y-4">
                <h2 class="font-display text-2xl sm:text-3xl font-bold text-[#111318]">Understanding Chimney Specifications</h2>
                <p class="text-sm sm:text-base leading-relaxed text-slate-600">
                    When comparing kitchen chimneys, it is helpful to review verified model specifications side by side rather than relying on assumptions. Key parameters customers commonly check include:
                </p>
                <ul class="space-y-2.5 text-sm text-[#252B35]">
                    <li class="flex items-start gap-2.5"><i data-lucide="check-circle-2" class="w-4 h-4 text-[#D6A529] shrink-0 mt-0.5"></i><span><strong>Suction capacity &amp; motor details:</strong> Check official model specifications when provided for the relevant chimney.</span></li>
                    <li class="flex items-start gap-2.5"><i data-lucide="check-circle-2" class="w-4 h-4 text-[#D6A529] shrink-0 mt-0.5"></i><span><strong>Intake &amp; filter style:</strong> Compare slotted baffle-style intakes and perforated grilles based on cleaning preference.</span></li>
                    <li class="flex items-start gap-2.5"><i data-lucide="check-circle-2" class="w-4 h-4 text-[#D6A529] shrink-0 mt-0.5"></i><span><strong>Controls &amp; lighting:</strong> Review front touch panels, digital displays, and dual LED task lighting.</span></li>
                    <li class="flex items-start gap-2.5"><i data-lucide="check-circle-2" class="w-4 h-4 text-[#D6A529] shrink-0 mt-0.5"></i><span><strong>Noise level &amp; dimensions:</strong> Confirm exact acoustic ratings and width options directly for the model you are enquiring about.</span></li>
                </ul>
            </div>

            <div class="lg:col-span-6 space-y-6">
                <div class="rounded-[4px] bg-white border border-[#E2E6EE] p-6 space-y-3">
                    <h3 class="font-display text-xl font-bold text-[#111318]">Everyday Use &amp; Maintenance Considerations</h3>
                    <p class="text-sm leading-relaxed text-slate-600">
                        Regular care helps keep any kitchen chimney operating cleanly. Depending on the model design, routine upkeep typically includes wiping the glass fascia, emptying or cleaning oil collection trays where fitted, and inspecting intake grilles periodically. Always follow the official product instructions for the specific model you purchase.
                    </p>
                </div>

                <div class="rounded-[4px] bg-white border border-[#E2E6EE] p-6 space-y-3">
                    <h3 class="font-display text-xl font-bold text-[#111318]">Choosing According to Your Kitchen</h3>
                    <p class="text-sm leading-relaxed text-slate-600">
                        Your daily cooking style, kitchen size, ventilation layout, and preferred hood profile should guide your final choice. If you would like verified technical details for any ROBOTIC INDIA model, our team is happy to assist.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Explore ROBOTIC INDIA Models --}}
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="text-center max-w-2xl mx-auto">
                <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#062B59]">Approved Collection</p>
                <h2 class="font-display mt-2 text-3xl font-bold text-[#111318]">Explore ROBOTIC INDIA Models</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($products as $product)
                    <x-frontend::product-card :product="$product" />
                @endforeach
            </div>

            <div class="rounded-[4px] bg-[#062B59] text-white p-8 sm:p-10 text-center space-y-4">
                <h2 class="font-display text-2xl sm:text-3xl font-bold">Want to Know More About a Specific Model?</h2>
                <p class="text-sm text-slate-200 max-w-xl mx-auto">
                    Connect with our team for verified dimensions, specification sheets, and installation guidance.
                </p>
                <div class="pt-1">
                    <x-frontend::button :href="route('contact')" variant="gold" size="md">
                        <span>MAKE A PRODUCT ENQUIRY</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </x-frontend::button>
                </div>
            </div>
        </div>
    </section>
</x-frontend::layout>
