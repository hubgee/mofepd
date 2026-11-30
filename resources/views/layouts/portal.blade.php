<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr" prefix="content: http://purl.org/rss/1.0/modules/content/  dc: http://purl.org/dc/terms/  foaf: http://xmlns.com/foaf/0.1/  og: http://ogp.me/ns#  rdfs: http://www.w3.org/2000/01/rdf-schema#  schema: http://schema.org/  sioc: http://rdfs.org/sioc/ns#  sioct: http://rdfs.org/sioc/types#  skos: http://www.w3.org/2004/02/skos/core#  xsd: http://www.w3.org/2001/XMLSchema# ">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'The Ministry of Finance and Economic Affairs has the mandate to formulate economic and fiscal policies that seek to manage government financial and material resources and provide strategic guidance on economic and development planning')">
    <meta name="keywords" content="Ministry of Finance and Economic Affairs, Malawi, MoFEA, economic policies, fiscal policies, economic growth, economic development, macroeconomic stability, financial management, socio-economic development, Malawi, Malawi Government">
    <meta name="Generator" content="Drupal 8 (https://www.drupal.org)">
    <meta name="MobileOptimized" content="width">
    <meta name="HandheldFriendly" content="true">
    <link rel="shortlink" href="{{ route('home') }}">
    <link rel="canonical" href="{{ route('home') }}">
    <link rel="shortcut icon" href="{{ asset('themes/custom/startupgrowth/images/favicon.png') }}" type="image/png">
    <title>@yield('title', 'Ministry of Finance Economic Planning and Decentralization')</title>

    {{-- Original Drupal / Startup Growth styles, vendored locally for a faithful reproduction. --}}
    <link rel="stylesheet" href="{{ asset('documents/uploads/css/css_VwSLl-7heuT7iFDidGIUvzTLo9R2EhFwQQAKMzvTdqc.css') }}">
    <link rel="stylesheet" href="{{ asset('documents/uploads/css/css_ylwFMWhElqlavdinOT4dvjDe4jXriHJX1O879yk5HhQ.css') }}">
    <link rel="stylesheet" href="{{ asset('themes/custom/startupgrowth/css/components/messages.css') }}">
    <link rel="stylesheet" href="{{ asset('documents/uploads/css/css_uRVKwVUPl3S3U9Y9NDYcgd6UY5usR_uJnw3ZpPsE0RQ.css') }}">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.3/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Arimo:400,400italic,700,700italic&amp;subset=latin,greek,cyrillic">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Cinzel:400,700,900&amp;subset=latin-ext,latin,greek">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Code+Pro&amp;subset=latin,latin-ext">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=PT+Serif:400,700,400italic,700italic&amp;subset=latin,latin-ext">
    <link rel="stylesheet" href="{{ asset('documents/uploads/css/css_8veqHEKKvNhvgap6lzDZy-CuAegVE-Hr7gGsJqum4fA.css') }}">
    <link rel="stylesheet" href="{{ asset('themes/custom/startupgrowth/css/theme/color-gray-blue.css') }}">
    <link rel="stylesheet" href="{{ asset('documents/uploads/css/css_AbpHGcgLb-kRsJGnwFEktk7uzpZOCcBY74-YBdrKVGs.css') }}">
    <link rel="stylesheet" href="{{ asset('css/drupal-home.css') }}">

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="layout-two-sidebars wide form-style-2 hff-42 pff-42 sff-16 slff-42 fixed-header-enabled parallax-active path-frontpage">
    <a href="#main-content" class="visually-hidden focusable">Skip to main content</a>

    <div class="dialog-off-canvas-main-canvas" data-off-canvas-main-canvas>
        <div id="page-container" class="page-container">
            <x-portal.site-header />

            @yield('content')

            <x-portal.site-footer />

            <div id="toTop" class="to-top" role="button" aria-label="Back to top" tabindex="0">
                <i class="fa fa-angle-up"></i>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var body = document.body;
            var toTop = document.getElementById('toTop');

            function updateScrollState() {
                if (window.scrollY > 50) {
                    body.classList.add('onscroll');
                    if (toTop) {
                        toTop.classList.add('show');
                    }
                } else {
                    body.classList.remove('onscroll');
                    if (toTop) {
                        toTop.classList.remove('show');
                    }
                }
            }

            window.addEventListener('scroll', updateScrollState, { passive: true });
            updateScrollState();

            if (toTop) {
                toTop.addEventListener('click', function () {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
                toTop.addEventListener('keydown', function (event) {
                    if (event.key === 'Enter' || event.key === ' ') {
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                });
            }
        });
    </script>
</body>
</html>
