<x-frontend::layout title="Terms &amp; Conditions — ROBOTIC INDIA">
    <section class="bg-[#031C3D] text-white py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3">
            <x-frontend::breadcrumb :items="[['label' => 'Terms & Conditions']]" />
            <h1 class="text-3xl font-extrabold">Terms &amp; Conditions</h1>
        </div>
    </section>

    <section class="py-12 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5 text-sm leading-relaxed text-slate-600">
            <p>Welcome to the official website of ROBOTIC INDIA (Proprietor: {{ config('robotic.brand.owner') }}). By accessing this website, you agree to use its content for lawful informational and enquiry purposes.</p>
            <h2 class="text-lg font-bold text-[#111318]">Product Information</h2>
            <p>Product features and specifications vary by model and are subject to official confirmation at the time of purchase or wholesale order.</p>
            <h2 class="text-lg font-bold text-[#111318]">Registered Address</h2>
            <p>{{ config('robotic.brand.address') }}</p>
        </div>
    </section>
</x-frontend::layout>
