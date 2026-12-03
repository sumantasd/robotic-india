@php
    $rawPhone = preg_replace('/\D+/', '', config('robotic.brand.phone'));
    $waNumber = strlen($rawPhone) === 10 ? '91'.$rawPhone : $rawPhone;
    $waText = urlencode('Hello ROBOTIC INDIA, I am interested in becoming an authorized dealer.');
@endphp

<x-frontend::layout
    title="Dealer Enquiry — Become a ROBOTIC INDIA Dealer"
    description="Partner with ROBOTIC INDIA as an authorized dealer, retailer, or wholesale distributor."
>
    <section class="bg-gradient-to-br from-[#031C3D] to-[#062B59] text-white py-14 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
            <x-frontend::breadcrumb :items="[['label' => 'Dealer Enquiry']]" />
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight">BECOME A ROBOTIC INDIA DEALER.</h1>
            <p class="text-sm sm:text-base text-slate-200 max-w-2xl">
                Grow your appliance business with an ISO 9001:2015 certified brand offering 11 high-demand kitchen and home appliance categories.
            </p>
            <div>
                <x-frontend::button :href="'https://wa.me/'.$waNumber.'?text='.$waText" target="_blank" rel="noopener noreferrer" variant="gold">
                    <x-frontend::whatsapp-icon color="currentColor" class="w-4 h-4" />
                    <span>Chat on WhatsApp</span>
                </x-frontend::button>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-5 space-y-6">
                <x-frontend::brand-logo variant="light" size="md" :linked="false" />
                <h2 class="font-display text-2xl font-bold text-[#111318]">Partnership Benefits</h2>
                <div class="space-y-4">
                    <x-frontend::feature-card icon="wind" title="Focused Kitchen Chimney Portfolio" description="Represent our GALAXY and NEXON AI Autoclean kitchen chimney models with clear product positioning." />
                    <x-frontend::feature-card icon="shield-check" title="ISO 9001:2015 Certified Brand" description="Confidence backed by documented quality management standards." />
                    <x-frontend::feature-card icon="trending-up" title="Direct Business Support" description="Responsive order coordination and dedicated dealer assistance." />
                </div>
            </div>

            <div class="lg:col-span-7 bg-[#F7F8FA] rounded-2xl border border-slate-200 p-6 sm:p-8">
                <h2 class="text-xl font-extrabold text-[#111318] mb-5">Dealer Partnership Application</h2>
                <x-frontend::dealer-form :categories="$categories" />
            </div>
        </div>
    </section>
</x-frontend::layout>
