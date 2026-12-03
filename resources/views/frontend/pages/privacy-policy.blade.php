<x-frontend::layout title="Privacy Policy — ROBOTIC INDIA">
    <section class="bg-[#031C3D] text-white py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3">
            <x-frontend::breadcrumb :items="[['label' => 'Privacy Policy']]" />
            <h1 class="text-3xl font-extrabold">Privacy Policy</h1>
        </div>
    </section>

    <section class="py-12 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5 text-sm leading-relaxed text-slate-600">
            <p>ROBOTIC INDIA respects your privacy and handles personal information submitted through enquiry, dealership, or newsletter forms solely to respond to your request and provide customer or partner support.</p>
            <h2 class="text-lg font-bold text-[#111318]">Information We Collect</h2>
            <p>We collect only the contact and business details you voluntarily submit (such as name, phone number, email address, city, and enquiry message).</p>
            <h2 class="text-lg font-bold text-[#111318]">Contact for Privacy Queries</h2>
            <p>Email: {{ config('robotic.brand.email') }} | Phone: {{ config('robotic.brand.phone') }}</p>
        </div>
    </section>
</x-frontend::layout>
