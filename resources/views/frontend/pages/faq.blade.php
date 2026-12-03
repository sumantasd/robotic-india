<x-frontend::layout
    title="Frequently Asked Questions — ROBOTIC INDIA"
    description="Answers to common questions about ROBOTIC INDIA appliances, technologies, warranty, and dealership."
>
    <section class="bg-[#031C3D] text-white py-14 sm:py-18">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <x-frontend::breadcrumb :items="[['label' => 'FAQ']]" />
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Frequently Asked Questions</h1>
            <p class="text-sm sm:text-base text-slate-300 max-w-2xl">
                Everything you might be wondering about ROBOTIC INDIA appliances and services.
            </p>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-frontend::faq-accordion :faqs="$faqs" />
        </div>
    </section>
</x-frontend::layout>
