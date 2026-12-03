<x-frontend::layout
    title="Customer Stories — ROBOTIC INDIA"
    description="Verified customer stories and reviews from ROBOTIC INDIA households."
>
    <section class="bg-[#031C3D] text-white py-14 sm:py-18">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <x-frontend::breadcrumb :items="[['label' => 'Customer Stories']]" />
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Customer Stories</h1>
            <p class="text-sm sm:text-base text-slate-300 max-w-2xl">
                Real feedback from verified ROBOTIC INDIA customers.
            </p>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-frontend::testimonial-slider :testimonials="$testimonials ?? []" />
        </div>
    </section>
</x-frontend::layout>
