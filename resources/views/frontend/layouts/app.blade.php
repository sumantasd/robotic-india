@props([
    'title' => null,
    'description' => null,
    'keywords' => null,
    'canonical' => null,
    'ogImage' => null,
])
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset(config('robotic.brand.favicon')) }}">
    @stack('preload')
    @include('frontend.partials.seo-meta', [
        'title' => $title,
        'description' => $description,
        'keywords' => $keywords,
        'canonical' => $canonical,
        'ogImage' => $ogImage,
        'seoMeta' => $seoMeta ?? [],
    ])
    @php
        $orgSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => config('robotic.brand.name'),
            'url' => config('robotic.brand.website'),
            'logo' => asset(config('robotic.brand.logo_fallback')),
            'email' => config('robotic.brand.email'),
            'telephone' => config('robotic.brand.phone'),
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @stack('structured-data')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="min-h-screen bg-white text-[#252B35] antialiased overflow-x-hidden selection:bg-[#D6A529]/30 selection:text-[#031C3D]"
    x-data="{ mobileMenuOpen: false }"
    @keydown.escape.window="mobileMenuOpen = false"
>
    <x-frontend::announcement-bar />
    <x-frontend::header :categories="$navCategories ?? []" :products="$navProducts ?? []" />
    <x-frontend::mobile-menu :categories="$navCategories ?? []" :products="$navProducts ?? []" />

    <main id="main-content">
        {{ $slot }}
    </main>

    <x-frontend::footer :categories="$navCategories ?? []" :products="$navProducts ?? []" />
    <x-frontend::mobile-bottom-bar />
    <x-frontend::whatsapp-button />
    <x-frontend::back-to-top />
</body>
</html>
