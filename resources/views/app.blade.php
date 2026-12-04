@php
    $seo = $page['props']['seo'] ?? [];
    $site = config('portfolio');
    $title = $seo['title'] ?? $site['name'];
    $description = $seo['description'] ?? 'Laravel web apps that run your business.';
    $canonical = $seo['canonical'] ?? url()->current();
    $image = $seo['image'] ?? asset('images/og-image.png');
    $contact = \App\Support\Site::shared();
    $jsonLd = json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => $site['name'],
        'url' => url('/'),
        'logo' => asset('images/aibtlogo.svg'),
        'email' => $contact['email'],
        'telephone' => $contact['phone'],
        'slogan' => $site['tagline'],
        'founder' => ['@type' => 'Person', 'name' => 'Muhammad Ayaz', 'jobTitle' => 'Founder & CEO'],
        'sameAs' => array_values(array_filter([$contact['github'], $contact['linkedin']])),
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title inertia>{{ $title }}</title>
    <meta inertia="description" name="description" content="{{ $description }}">
    <link inertia="canonical" rel="canonical" href="{{ $canonical }}">
    <meta inertia="og:site_name" property="og:site_name" content="{{ $site['name'] }}">
    <meta inertia="og:type" property="og:type" content="{{ $seo['type'] ?? 'website' }}">
    <meta inertia="og:title" property="og:title" content="{{ $title }}">
    <meta inertia="og:description" property="og:description" content="{{ $description }}">
    <meta inertia="og:url" property="og:url" content="{{ $canonical }}">
    <meta inertia="og:image" property="og:image" content="{{ $image }}">
    <meta inertia="twitter:card" name="twitter:card" content="summary_large_image">
    <meta inertia="twitter:title" name="twitter:title" content="{{ $title }}">
    <meta inertia="twitter:description" name="twitter:description" content="{{ $description }}">
    <meta inertia="twitter:image" name="twitter:image" content="{{ $image }}">
    <meta name="theme-color" content="#011E4D">

    <link rel="icon" href="/favicon.ico" sizes="32x32">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    @if (($page['component'] ?? '') === 'Home')
    <script type="application/ld+json">{!! $jsonLd !!}</script>
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @inertiaHead
</head>
<body>
    @inertia
</body>
</html>
