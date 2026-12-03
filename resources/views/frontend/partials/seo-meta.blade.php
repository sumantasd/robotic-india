@props([
    'title' => null,
    'description' => null,
    'keywords' => null,
    'canonical' => null,
    'ogImage' => null,
    'type' => 'website',
    'seoMeta' => [],
])

@php
    $metaTitle = $title ?: ($seoMeta['title'] ?? 'ROBOTIC INDIA — Kitchen Chimneys');
    $metaDesc = $description ?: ($seoMeta['description'] ?? 'Explore ROBOTIC INDIA Kitchen Chimneys.');
    $metaKeywords = $keywords ?: ($seoMeta['keywords'] ?? null);
    $metaCanonical = $canonical ?: ($seoMeta['canonical'] ?? url()->current());
    $ogTitle = $title ?: ($seoMeta['og_title'] ?? $metaTitle);
    $ogDesc = $description ?: ($seoMeta['og_description'] ?? $metaDesc);
    $resolvedOgImage = $ogImage ? (str_starts_with($ogImage, 'http') ? $ogImage : asset($ogImage)) : ($seoMeta['og_image'] ?? asset(config('robotic.brand.logo_fallback')));
    $robots = $seoMeta['robots'] ?? 'index, follow';
    $twitterCard = $seoMeta['twitter_card'] ?? 'summary_large_image';
    $googleVerify = $seoMeta['google_verification'] ?? null;
    $gaId = $seoMeta['ga_measurement_id'] ?? null;
@endphp

<title>{{ $metaTitle }}</title>
<meta name="description" content="{{ $metaDesc }}">
@if ($metaKeywords)
    <meta name="keywords" content="{{ $metaKeywords }}">
@endif
<meta name="robots" content="{{ $robots }}">
<link rel="canonical" href="{{ $metaCanonical }}">
@if ($googleVerify)
    <meta name="google-site-verification" content="{{ $googleVerify }}">
@endif

<meta property="og:type" content="{{ $type }}">
<meta property="og:title" content="{{ $ogTitle }}">
<meta property="og:description" content="{{ $ogDesc }}">
<meta property="og:url" content="{{ $metaCanonical }}">
<meta property="og:site_name" content="ROBOTIC INDIA">
<meta property="og:image" content="{{ $resolvedOgImage }}">

<meta name="twitter:card" content="{{ $twitterCard }}">
<meta name="twitter:title" content="{{ $ogTitle }}">
<meta name="twitter:description" content="{{ $ogDesc }}">
<meta name="twitter:image" content="{{ $resolvedOgImage }}">

@if ($gaId)
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaId }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '{{ $gaId }}');
    </script>
@endif
