@extends('layouts.site')

@section('title', 'Overview | Ministry of Finance Economic Planning and Decentralization')

@section('content')
    {{-- Internal banner: single full-width image with breadcrumb strip. --}}
    <div id="banner" class="clearfix banner department-banner">
        <div id="banner-inside" class="clearfix banner-inside">
            <div class="banner-area">
                <div class="region region-banner">
                    <div class="block">
                        <div class="department-hero">
                            <img src="{{ asset('images/content/2024-03/malawi-maize.jpg') }}" width="1950" height="500" alt="Overview" style="width:100%;height:300px;object-fit:cover;display:block;">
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
                                        <span>Overview</span>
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
                                        <h1 class="title page-title">Overview</h1>
                                    </div>
                                </div>

                                <div id="block-views-block-mission-and-vision-block-1" class="views-element-container block block-views about-overview-mission-vision">
                                    <div class="content">
                                        <div class="row view-promoted-items view view-mission-and-vision view-id-mission_and_vision view-display-id-block_1">
                                            <div class="view-content">
                                                <div class="col-md-12 col-sm-12 col-xsm-12 views-row">
                                                    <div class="views-field views-field-title"><h2 class="field-content">Vision</h2></div>
                                                    <div class="views-field views-field-body"><div class="field-content"><p>Our vision is to achieve sustainable high economic growth, macroeconomic stability and sound financial management for socio-economic development; and provide reliable statistics.</p></div></div>
                                                </div>
                                                <div class="col-md-12 col-sm-12 col-xsm-12 views-row">
                                                    <div class="views-field views-field-title"><h2 class="field-content">Mission</h2></div>
                                                    <div class="views-field views-field-body"><div class="field-content"><p>Our mission is to provide socio-economic policies based on high quality and timely statistics; mobilize and prudently manage public financial and material resources in order to achieve sustainable economic growth and development.</p></div></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div id="block-startupgrowth-content" class="block block-system block-system-main-block">
                                    <div class="content">
                                        <article about="/about-us/overview" typeof="schema:WebPage" class="node node--type-page node--view-mode-full clearfix">
                                            <div class="node--content-container">
                                                <div class="node--content clearfix">
                                                    <header>
                                                        <span property="schema:name" content="Overview" class="rdf-meta hidden"></span>
                                                    </header>

                                                    <div property="schema:text" class="clearfix text-formatted field field--name-body field--type-text-with-summary field--label-hidden field__item about-overview-body">
                                                        <p>The mandate of the Ministry of Finance Economic Planning and Decentralization is to formulate economic and fiscal policies that seek to manage government financial and material resources and provide strategic guidance on economic and development planning based on accurate and reliable statistics for attainment of socio-economic development</p>

                                                        <p>The Ministry headquarters provides leadership for the whole Ministry and is headed by the Secretary to the Treasury</p>

                                                        <p><strong>Core Values</strong><br>
                                                            The Ministry has come up with a set of guiding principles that will set the behavior standards of its members of staff for internal conduct as well as its relationship with its external stakeholders, these are:</p>

                                                        <ul>
                                                            <li>Professionalism</li>
                                                            <li>Transparency and accountability</li>
                                                            <li>Integrity and scientific independence</li>
                                                            <li>Credibility</li>
                                                            <li>Comparability</li>
                                                            <li>Gender sensitivity</li>
                                                            <li>Responsiveness to user needs</li>
                                                            <li>Impartiality</li>
                                                            <li>Coordination and cooperation</li>
                                                            <li>Teamwork</li>
                                                            <li>Innovativeness</li>
                                                            <li>Efficiency</li>
                                                        </ul>
                                                    </div>

                                                    <div class="node__links">
                                                        <ul class="links inline"><li class="statistics-counter">1931 views</li></ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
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
