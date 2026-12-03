<x-frontend::layout title="Returns Policy — ROBOTIC INDIA">
    <section class="bg-[#031C3D] text-white py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3">
            <x-frontend::breadcrumb :items="[['label' => 'Returns Policy']]" />
            <h1 class="text-3xl font-extrabold">Returns &amp; Replacement Policy</h1>
        </div>
    </section>

    <section class="py-12 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5 text-sm leading-relaxed text-slate-600">
            <p>Return, replacement, and warranty service requests for ROBOTIC INDIA appliances are processed in accordance with the purchase invoice terms and authorized dealer/service guidelines.</p>
            <p>For assistance with transit damage, manufacturing defects, or service requests, please contact {{ config('robotic.brand.phone') }} or {{ config('robotic.brand.email') }}.</p>
        </div>
    </section>
</x-frontend::layout>
