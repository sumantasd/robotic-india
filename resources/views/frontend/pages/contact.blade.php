@php
    $rawPhone = preg_replace('/\D+/', '', config('robotic.brand.phone'));
    $waNumber = strlen($rawPhone) === 10 ? '91'.$rawPhone : $rawPhone;
    $waText = urlencode('Hello ROBOTIC INDIA, I would like to connect with your team.');
@endphp

<x-frontend::layout
    title="Contact Us — ROBOTIC INDIA"
    description="Contact ROBOTIC INDIA — Owner SAROJ SAMANTA, Phone 99329 08036, Email roboticindia29@gmail.com, Purba Medinipur, West Bengal."
>
    <section class="bg-[#031C3D] text-white py-14 sm:py-18">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <x-frontend::breadcrumb :items="[['label' => 'Contact Us']]" />
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight">Contact ROBOTIC INDIA</h1>
            <p class="text-sm sm:text-base text-slate-300 max-w-2xl">
                Reach out for product enquiries, wholesale orders, dealership opportunities, or customer support.
            </p>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-5 space-y-5">
                <div class="rounded-[4px] bg-[#F7F8FA] border border-slate-200 p-6 space-y-4">
                    <x-frontend::brand-logo variant="light" size="md" :linked="false" />
                    <h2 class="text-lg font-extrabold text-[#111318]">Official Contact Details</h2>
                    <div class="space-y-3 text-sm">
                        <p><strong>Business Name:</strong> {{ config('robotic.brand.name') }}</p>
                        <p><strong>Owner:</strong> {{ config('robotic.brand.owner') }}</p>
                        <p><strong>Phone:</strong> <a href="tel:{{ preg_replace('/\s+/', '', config('robotic.brand.phone')) }}" class="text-[#0757A6] font-semibold">{{ config('robotic.brand.phone') }}</a></p>
                        <p><strong>Email:</strong> <a href="mailto:{{ config('robotic.brand.email') }}" class="text-[#0757A6] font-semibold">{{ config('robotic.brand.email') }}</a></p>
                        <p class="text-xs leading-relaxed text-slate-600">
                            <strong class="text-[#111318] block mb-1">Registered Business Address:</strong>
                            {{ config('robotic.brand.address') }}
                        </p>
                    </div>
                    <div class="pt-2">
                        <x-frontend::button :href="'https://wa.me/'.$waNumber.'?text='.$waText" target="_blank" rel="noopener noreferrer" variant="gold" size="sm">
                            <x-frontend::whatsapp-icon color="currentColor" class="w-4 h-4" />
                            <span>WhatsApp Enquiry</span>
                        </x-frontend::button>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-[#F7F8FA] p-6 space-y-2">
                    <h3 class="text-sm font-bold text-[#111318]">Location Reference</h3>
                    <p class="text-xs text-slate-600">
                        Nandakumar / Nikashi Bazar, Purba Medinipur, West Bengal – 721649, India.
                    </p>
                    <a
                        href="https://maps.google.com/?q=Nandakumar,+Purba+Medinipur,+West+Bengal+721649,+India"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#0757A6] hover:underline pt-1"
                    >
                        <span>Open Area on Google Maps</span>
                        <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-7 bg-[#F7F8FA] rounded-2xl border border-slate-200 p-6 sm:p-8">
                <h2 class="text-xl font-extrabold text-[#111318] mb-5">Send Us a Message</h2>
                <x-frontend::contact-form />
            </div>
        </div>
    </section>
</x-frontend::layout>
