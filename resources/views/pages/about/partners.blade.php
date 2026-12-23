@extends('layouts.site')

@section('title', 'Partners | Ministry of Finance Economic Planning and Decentralization')

@section('content')
    @php
        $partnersList = [
            ['name' => 'World Bank', 'alt' => 'World Bank Logo', 'url' => 'https://www.worldbank.org/en/country/malawi', 'image' => 'images/content/2024-03/world-bank.png', 'width' => 750, 'height' => 500],
            ['name' => 'European Union', 'alt' => 'European Union Logo', 'url' => 'https://www.eeas.europa.eu/delegations/malawi_en', 'image' => 'images/content/2024-03/eu-logo.png', 'width' => 153, 'height' => 100],
            ['name' => 'International Monetary Fund', 'alt' => 'IMF Logo', 'url' => 'https://www.imf.org/en/Countries/MWI', 'image' => 'images/content/2025-02/IMF_Logo.png', 'width' => 300, 'height' => 306],
            ['name' => 'African Development Bank (ADB)', 'alt' => 'African Development Bank Logo', 'url' => 'https://www.afdb.org/en/countries/southern-africa/malawi', 'image' => 'images/content/2024-03/ADB.png', 'width' => 750, 'height' => 500],
            ['name' => 'Japan International Cooperation Agency (JICA)', 'alt' => 'JICA Logo', 'url' => 'https://www.jica.go.jp/english/overseas/malawi/office/index.html', 'image' => 'images/content/2024-03/JICA.png', 'width' => 565, 'height' => 461],
            ['name' => "Norwegian People's Aid", 'alt' => "Norwegian People's Aid Logo", 'url' => 'https://www.npaid.org', 'image' => 'images/content/2024-03/NPA.jpg', 'width' => 318, 'height' => 313],
            ['name' => 'United States Agency for International Development (USAID)', 'alt' => 'USAID Logo', 'url' => 'https://www.usaid.gov/malawi', 'image' => 'images/content/2024-03/USAID.png', 'width' => 750, 'height' => 500],
            ['name' => 'United Nations Development Programme (UNDP)', 'alt' => 'UNDP Logo', 'url' => 'https://www.mw.undp.org', 'image' => 'images/content/2024-03/UNDP.png', 'width' => 750, 'height' => 500],
            ['name' => "United Nations Children's Fund (UNICEF)", 'alt' => 'UNICEF Logo', 'url' => 'https://www.unicef.org/malawi', 'image' => 'images/content/2024-03/UNICEF.jpg', 'width' => 750, 'height' => 500],
            ['name' => 'German Agency for Technical Cooperation (GIZ)', 'alt' => 'GIZ Logo', 'url' => 'https://www.giz.de/en/worldwide/341.html', 'image' => 'images/content/2024-03/GIZ_2.png', 'width' => 369, 'height' => 100],
        ];
    @endphp

    {{-- Internal banner: single full-width image with breadcrumb strip. --}}
    <div id="banner" class="clearfix banner">
        <div id="banner-inside" class="clearfix banner-inside">
            <div class="banner-area">
                <div class="region region-banner">
                    <div class="views-element-container block block-views block-views-blockmt-internal-banner-block-1" id="block-views-block-mt-internal-banner-block-1">
                        <div class="content">
                            <div id="slideshow-internal" class="slideshow-internal slider-revolution-wrapper rev_slider_wrapper one-slide">
                                <div class="rev_slider" data-version="5.4.8">
                                    <ul>
                                        <li data-transition="fade" data-slotamount="default" data-masterspeed="default" data-title="">
                                            <img src="{{ asset('images/content/2024-03/partners_0.png') }}" width="1950" height="500" alt="Partners">
                                        </li>
                                    </ul>
                                    <div class="tp-bannertimer tp-top"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="block-startupgrowth-breadcrumbs" class="block block-system block-system-breadcrumb-block">
                        <div class="content">
                            <nav class="breadcrumb" role="navigation" aria-labelledby="system-breadcrumb">
                                <h2 id="system-breadcrumb" class="visually-hidden">Breadcrumb</h2>
                                <ol>
                                    <li>
                                        <span class="breadcrumb-separator fa fa-angle-right"></span>
                                        <a href="{{ route('home') }}"><span class="sr-only">Home</span></a>
                                    </li>
                                    <li>
                                        <span class="breadcrumb-separator fa fa-angle-right"></span>
                                        <span>Partners</span>
                                    </li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="page-start" class="clearfix"></div>

    <div id="page" class="clearfix page">
        <div id="main-content" class="clearfix main-content white-region">
            <div class="container">
                <div class="row">
                    <section class="col-md-8">
                        <div id="main" class="clearfix main main-area fade in">
                            <div class="region region-content">
                                <div id="block-startupgrowth-page-title" class="block block-core block-page-title-block">
                                    <div class="content">
                                        <h1 class="title page-title">Partners</h1>
                                    </div>
                                </div>

                                <div id="block-startupgrowth-content" class="block block-system block-system-main-block">
                                    <div class="content">
                                        <article about="/about-us/partners" typeof="schema:WebPage" class="node node--type-page node--view-mode-full clearfix">
                                            <div class="node--content-container">
                                                <div class="node--content clearfix">
                                                    <header>
                                                        <span property="schema:name" content="Partners" class="rdf-meta hidden"></span>
                                                    </header>

                                                    <div property="schema:text" class="clearfix text-formatted field field--name-body field--type-text-with-summary field--label-hidden field__item">
                                                        <p>There are various partners and development agencies providing support to Malawi through various funding arrangements such as general budget support and project support</p>
                                                    </div>

                                                    <div class="node__links">
                                                        <ul class="links inline"><li class="statistics-counter">1681 views</li></ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                </div>

                                <div class="views-element-container block block-views block-views-blockpartners-block-2" id="block-views-block-partners-block-2">
                                    <div class="content">
                                        <div class="row view-promoted-items view view-partners view-id-partners view-display-id-block_2">
                                            <div class="view-content">
                                                @foreach ($partnersList as $partner)
                                                    <div class="col-md-4 col-sm-6 col-xsm-12 views-row">
                                                        <div class="views-field views-field-field-image">
                                                            <div class="field-content">
                                                                <a href="{{ $partner['url'] }}" target="_blank" rel="noopener">
                                                                    <img src="{{ asset($partner['image']) }}" width="{{ $partner['width'] }}" height="{{ $partner['height'] }}" alt="{{ $partner['alt'] }}">
                                                                </a>
                                                            </div>
                                                        </div>
                                                        <div class="views-field views-field-title">
                                                            <span class="field-content"><a href="{{ $partner['url'] }}" target="_blank" rel="noopener">{{ $partner['name'] }}</a></span>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <aside class="col-md-4">
                        <section id="sidebar-second" class="sidebar sidebar-second clearfix fade in">
                            <div class="region region-sidebar-second">
                                <x-sidebar-news-polls />
                            </div>
                        </section>
                    </aside>
                </div>
            </div>
        </div>

        <x-featured-partners />
    </div>
@endsection
