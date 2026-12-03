@props([
    'title' => 'ROBOTIC INDIA — Powerful Performance. Smarter Kitchens.',
    'description' => 'Thoughtful design meets modern technology with ROBOTIC INDIA home appliances and kitchen equipment.',
])

@component('frontend.layouts.app', ['title' => $title, 'description' => $description])
    {{ $slot }}
@endcomponent
