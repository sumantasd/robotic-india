<x-frontend::layout
    title="Kitchen Chimneys — ROBOTIC INDIA"
    description="Explore ROBOTIC INDIA's exclusive Kitchen Chimneys collection: ROBOTIC GALAXY, ROBOTIC NEXON, and ROBOTIC NEXON™."
>
    <section class="bg-[#031C3D] text-white py-14 sm:py-18">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <x-frontend::breadcrumb :items="[['label' => 'Kitchen Chimneys']]" />
            <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight">Kitchen Chimneys Collection</h1>
            <p class="text-sm sm:text-base text-slate-300 max-w-2xl">
                ROBOTIC INDIA exclusively offers AI Autoclean and high-efficiency Kitchen Chimneys designed for modern Indian kitchens.
            </p>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <h2 class="font-display text-2xl font-bold text-[#111318]">Our Kitchen Chimney Models</h2>
                <span class="text-xs font-semibold text-slate-500">{{ count($products) }} Models</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($products as $product)
                    <x-frontend::product-card :product="$product" />
                @endforeach
            </div>
        </div>
    </section>
</x-frontend::layout>
