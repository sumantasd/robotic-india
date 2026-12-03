<x-frontend::layout
    title="Smart Technology — ROBOTIC INDIA"
    description="Explore BLDC Motor, Auto Clean, Filterless Technology, Motion Sensor, Powerful Suction, LED Lighting, and Energy Efficiency across applicable ROBOTIC INDIA models."
>
    <section class="bg-[#031C3D] text-white py-14 sm:py-18">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <x-frontend::breadcrumb :items="[['label' => 'Technology']]" />
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight">Smart Appliance Technology</h1>
            <p class="text-sm sm:text-base text-slate-300 max-w-2xl">
                Every technology below is engineered for practical everyday value and applies strictly to the specific product categories and models where it is listed.
            </p>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($technologies as $tech)
                <x-frontend::feature-card
                    :icon="$tech['icon']"
                    :title="$tech['name']"
                    :description="$tech['description']"
                    :badge="$tech['applicability']"
                />
            @endforeach
        </div>
    </section>
</x-frontend::layout>
