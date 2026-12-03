<x-frontend::layout
    title="Why Robotic — ROBOTIC INDIA"
    description="Discover why Indian households and dealers choose ROBOTIC INDIA for kitchen and home appliances."
>
    <section class="bg-[#031C3D] text-white py-14 sm:py-18">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <x-frontend::breadcrumb :items="[['label' => 'Why Robotic']]" />
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight">Why Choose ROBOTIC INDIA</h1>
            <p class="text-sm sm:text-base text-slate-300 max-w-2xl">
                Thoughtful design, ISO 9001:2015 quality management, and a multi-category range built for Indian homes.
            </p>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <x-frontend::feature-card icon="award" title="ISO 9001:2015 Quality Focus" description="Structured quality management practices backed by Certificate No. QMS0261971." />
            <x-frontend::feature-card icon="wind" title="Specialized Kitchen Chimneys" description="Dedicated focus on AI Autoclean and high-efficiency Kitchen Chimneys (GALAXY & NEXON)." />
            <x-frontend::feature-card icon="handshake" title="Dedicated Dealer Support" description="Transparent wholesale and retail partnership opportunities across India." />
        </div>
    </section>
</x-frontend::layout>
