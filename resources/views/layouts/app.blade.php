<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Ministry of Finance, Economic Planning and Decentralization - Malawi')</title>
    <meta name="description" content="@yield('meta_description', 'Official portal of the Ministry of Finance, Economic Planning and Decentralization (MoFEPD), Government of Malawi.')">

    <!-- Google Fonts: Inter & Plus Jakarta Sans for clean institutional typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Vite Compiled Tailwind CSS & JS (Subdirectory safe) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine.js for lightweight UI interactivity (dropdowns, mobile nav, poll widget) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-800 antialiased selection:bg-emerald-700 selection:text-white">

    <!-- Accessibility: Skip to main content (Preserved from original portal) -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-4 focus:py-2 focus:bg-emerald-800 focus:text-white focus:rounded-md focus:shadow-lg">
        Skip to main content
    </a>

    <!-- Global Top Utility Bar -->
    <x-layout.topbar />

    <!-- Global Main Navigation -->
    <x-layout.navbar />

    <!-- Main Page Content -->
    <main id="main-content" class="flex-grow">
        @yield('content')
    </main>

    <!-- Global Multi-Column Footer, Stats, Poll & Subfooter -->
    <x-layout.footer />

</body>
</html>