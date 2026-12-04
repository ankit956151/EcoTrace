<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $metaTitle = trim(strip_tags($__env->yieldContent('title'))) ?: 'EcoTrace — Sustainable E-Waste Management System';
        $metaDescription = trim(strip_tags($__env->yieldContent('meta_description'))) ?: 'EcoTrace connects households and businesses with verified e-waste collection partners for compliant, traceable recycling across India.';
        $metaImage = trim(strip_tags($__env->yieldContent('meta_image'))) ?: asset('images/brand/ecotrace-logo.png');
    @endphp
    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="robots" content="@yield('robots', 'index,follow')">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:site_name" content="EcoTrace">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $metaImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $metaImage }}">

    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => 'EcoTrace',
            'url' => url('/'),
            'logo' => asset('images/brand/ecotrace-logo.png'),
            'description' => 'Certified e-waste collection, tracking and recycling platform.',
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>

    <!-- Favicon & Brand Icons -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('images/brand/ecotrace-icon.svg') }}">

    <!-- Bunny Fonts: Inter + Plus Jakarta Sans + JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|plus-jakarta-sans:500,600,700|jetbrains-mono:400,500,600" rel="stylesheet" />

    <!-- Compiled Tailwind CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @stack('styles')
</head>
<body class="min-h-screen bg-[#F8FAF9] text-[#172B24] font-sans antialiased selection:bg-brand-500 selection:text-white">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:px-4 focus:py-2.5 focus:bg-brand-800 focus:text-white focus:rounded-lg focus:text-sm focus:font-semibold">
        Skip to main content
    </a>

    <!-- Toast notification container -->
    <div id="toast-container" class="fixed top-4 right-4 left-4 sm:left-auto sm:top-5 sm:right-5 sm:w-full sm:max-w-sm z-[90] flex flex-col gap-2 pointer-events-none" aria-live="polite"></div>

    @yield('body')

    <!-- Vanilla JavaScript core application -->
    <script src="{{ asset('js/app.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
