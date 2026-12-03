<x-frontend::layout
    title="Warranty &amp; Service — ROBOTIC INDIA"
    description="Warranty coverage, installation guidance, and after-sales service support for ROBOTIC INDIA appliances."
>
    <section class="bg-[#031C3D] text-white py-14 sm:py-18">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <x-frontend::breadcrumb :items="[['label' => 'Warranty & Service']]" />
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Warranty &amp; Service Support</h1>
            <p class="text-sm sm:text-base text-slate-300 max-w-2xl">
                Dependable after-sales support and clear warranty guidance for every ROBOTIC INDIA appliance.
            </p>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-5 space-y-6">
                <h2 class="text-2xl font-extrabold text-[#111318]">How We Support You</h2>
                <p class="text-sm leading-relaxed text-slate-600">
                    Warranty terms vary by product category and model. Keep your purchase invoice handy when submitting a service or warranty request.
                </p>
                <div class="rounded-2xl bg-[#F7F8FA] border border-slate-200 p-5 space-y-2 text-sm">
                    <p><strong>Support Phone:</strong> {{ config('robotic.brand.phone') }}</p>
                    <p><strong>Support Email:</strong> {{ config('robotic.brand.email') }}</p>
                </div>
            </div>
            <div class="lg:col-span-7 bg-[#F7F8FA] rounded-2xl border border-slate-200 p-6 sm:p-8">
                <h3 class="text-lg font-bold text-[#111318] mb-4">Submit a Service / Warranty Request</h3>
                <x-frontend::contact-form productInterest="Warranty / Service Support" />
            </div>
        </div>
    </section>
</x-frontend::layout>
