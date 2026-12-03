<x-frontend::layout
    title="About ROBOTIC INDIA"
    description="Learn about ROBOTIC INDIA, proprietor SAROJ SAMANTA, our product categories, business scope, and ISO 9001:2015 quality commitment."
>
    <section class="bg-[#031C3D] text-white py-14 sm:py-18">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <x-frontend::breadcrumb :items="[['label' => 'About Us']]" />
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight">About ROBOTIC INDIA</h1>
            <p class="text-sm sm:text-base text-slate-300 max-w-2xl">
                Home appliances and kitchen equipment designed for dependable performance, modern convenience, and everyday Indian households.
            </p>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-7 space-y-6">
                <div class="pb-2">
                    <x-frontend::brand-logo variant="light" size="lg" :linked="false" />
                </div>
                <h2 class="font-display text-2xl font-bold text-[#111318]">Company Introduction &amp; Brand Philosophy</h2>
                <p class="text-sm sm:text-base leading-relaxed text-slate-600">
                    ROBOTIC INDIA is committed to delivering reliable, thoughtfully engineered Kitchen Chimneys that bring cleaner air, modern convenience, and dependable service to Indian homes.
                </p>
                <div class="rounded-[4px] bg-[#F7F8FA] border border-slate-200 p-6 space-y-2">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#062B59]">Focused Business Scope</p>
                    <p class="text-sm leading-relaxed text-[#252B35]">
                        {{ config('robotic.brand.business_scope') }}
                    </p>
                </div>

                <div>
                    <h3 class="text-lg font-bold text-[#111318] mb-3">Product Focus</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        @foreach ($categories as $cat)
                            <a href="{{ route('products.category', $cat['slug']) }}" class="rounded-[4px] border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-[#062B59] hover:border-[#0757A6]">
                                {{ $cat['name'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5 space-y-6">
                <div class="rounded-2xl bg-[#062B59] text-white p-6 space-y-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#F1D477]">Business Leadership</p>
                    <h3 class="text-xl font-extrabold">{{ config('robotic.brand.owner') }}</h3>
                    <p class="text-xs text-slate-300">Proprietor / Business Owner — ROBOTIC INDIA</p>
                    <div class="pt-3 border-t border-white/15 space-y-2 text-xs text-slate-200">
                        <p><strong>Phone:</strong> {{ config('robotic.brand.phone') }}</p>
                        <p><strong>Email:</strong> {{ config('robotic.brand.email') }}</p>
                        <p><strong>Registered Address:</strong> {{ config('robotic.brand.address') }}</p>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-[#F7F8FA] p-6 space-y-3">
                    <div class="flex items-center gap-2 text-[#062B59]">
                        <i data-lucide="award" class="w-5 h-5 text-[#D6A529]"></i>
                        <h3 class="text-base font-bold">ISO 9001:2015 Quality Commitment</h3>
                    </div>
                    <p class="text-xs text-slate-600">
                        Certificate No. <strong>{{ config('robotic.iso.certificate_number') }}</strong> — {{ config('robotic.iso.standard') }}.
                    </p>
                    <x-frontend::button :href="route('iso-certification')" variant="outline" size="sm">
                        <span>View ISO Certification</span>
                    </x-frontend::button>
                </div>

                <x-frontend::button :href="route('contact')" variant="primary" class="w-full">
                    <span>Contact ROBOTIC INDIA</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </x-frontend::button>
            </div>
        </div>
    </section>
</x-frontend::layout>
