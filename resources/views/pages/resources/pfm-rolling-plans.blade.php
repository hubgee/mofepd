@extends('layouts.site')

@section('title', 'PFM Rolling Plans | Ministry of Finance Economic Planning and Decentralization')

@section('content')
    @php
        // Placeholder documents mirrored from the live listing. File links stay
        // inert until local copies are supplied through the CMS.
        $documents = [
            ['date' => '6 August 2026', 'title' => 'PFM (Cash mgt_PPP_IFMIS, TSA) Regulations 2023', 'size' => '276.81 KB', 'type' => 'pdf'],
            ['date' => '6 August 2026', 'title' => 'National Budget Regulations.', 'size' => '2.06 MB', 'type' => 'pdf'],
            ['date' => '6 August 2026', 'title' => 'PFM(TR_1)', 'size' => '84.17 KB', 'type' => 'pdf'],
            ['date' => '6 August 2026', 'title' => 'PFM (Debt and Aid Management) Regulation 2023', 'size' => '41.51 KB', 'type' => 'pdf'],
            ['date' => '6 August 2026', 'title' => 'Malawi Public Finance Management Act 2022 accented', 'size' => '396.3 KB', 'type' => 'pdf'],
            ['date' => '10 April 2024', 'title' => 'Public Finance Management Act 2003', 'size' => '2.78 MB', 'type' => 'pdf'],
            ['date' => '4 February 2021', 'title' => 'Financial Discussion Analysis', 'size' => '602.84 KB', 'type' => 'pdf'],
        ];
    @endphp

    {{-- Breadcrumb-only banner: resources pages have no hero image. --}}
    <div id="banner" class="clearfix banner breadcrumb-banner">
        <div id="banner-inside" class="clearfix banner-inside">
            <div class="banner-area">
                <div class="region region-banner">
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
                                        <span>PFM Rolling Plans</span>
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

    <div id="page" class="clearfix page resources-documents-page">
        <div id="main-content" class="clearfix main-content white-region">
            <div class="container">
                <div class="row">
                    <section class="col-md-8">
                        <div id="main" class="clearfix main main-area fade in">
                            <div class="region region-content">
                                <div id="block-startupgrowth-page-title" class="block block-core block-page-title-block">
                                    <div class="content">
                                        <h1 class="title page-title">PFM Rolling Plans</h1>
                                    </div>
                                </div>

                                <div id="block-startupgrowth-content" class="block block-system block-system-main-block">
                                    <div class="content">
                                        <article about="/resources/strategic-documents/pfm-rolling-plans" typeof="schema:WebPage" class="node node--type-page node--view-mode-full clearfix">
                                            <div class="node--content-container">
                                                <div class="node--content clearfix">
                                                    <header>
                                                        <span property="schema:name" content="PFM Rolling Plans" class="rdf-meta hidden"></span>
                                                    </header>
                                                    <div class="node__links">
                                                        <ul class="links inline"><li class="statistics-counter">689 views</li></ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                </div>

                                <div class="views-element-container block block-views block-views-blockrolling-plans-block-1" id="block-views-block-rolling-plans-block-1">
                                    <div class="content">
                                        <div class="view view-rolling-plans view-id-rolling_plans view-display-id-block_1">
                                            <x-resource-document-list :documents="$documents" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <aside class="col-md-4 fix-sidebar-second">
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
