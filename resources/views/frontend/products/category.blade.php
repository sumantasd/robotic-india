<x-frontend::layout
    :title="$category['name'].' — ROBOTIC INDIA'"
    :description="$category['tagline']"
>
    <section class="bg-[#031C3D] text-white py-14 sm:py-18">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <x-frontend::breadcrumb :items="[['label' => 'Kitchen Chimneys', 'url' => route('products.index')], ['label' => $category['name']]]" />
            <div class="flex items-center gap-4">
                <span class="inline-flex h-14 w-14 items-center justify-center rounded-[4px] bg-white/10 border border-[#D6A529]/40 text-[#F1D477]">
                    <i data-lucide="{{ $category['icon'] }}" class="w-7 h-7"></i>
                </span>
                <div>
                    <h1 class="font-display text-3xl sm:text-4xl font-bold tracking-tight">{{ $category['name'] }}</h1>
                    <p class="mt-1 text-sm sm:text-base text-slate-300">{{ $category['tagline'] }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($products as $product)
                    <x-frontend::product-card :product="$product" />
                @endforeach
            </div>
        </div>
    </section>
</x-frontend::layout>
