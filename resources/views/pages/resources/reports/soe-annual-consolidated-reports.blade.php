@extends('layouts.site')

@section('title', 'SOE Annual Consolidated Reports | Ministry of Finance Economic Planning and Decentralization')

@section('content')
    @php
        // Placeholder documents mirrored from the live listing. File links stay
        // inert until local copies are supplied through the CMS.
        $documents = [
            ['date' => '2 February 2026', 'title' => 'SOE_Credit_Risk_Report_2023-2024-FY', 'size' => '3.03 MB', 'type' => 'pdf'],
            ['date' => '19 January 2026', 'title' => '2022-2023 SOE Consolidated Report_report _6-3-2025 - FINAL VERSION', 'size' => '1.54 MB', 'type' => 'pdf'],
            ['date' => '14 January 2026', 'title' => '2021-2022 SOE Consolidated Report_report-FINAL VERSION-6-3-2025', 'size' => '1.4 MB', 'type' => 'pdf'],
            ['date' => '18 December 2025', 'title' => '2024-2025 SOE Consolidated Report.pdf', 'size' => '2.38 MB', 'type' => 'pdf'],
            ['date' => '7 November 2025', 'title' => 'SOE_Credit_Risk_Report_2023-2024-FY.pdf', 'size' => '3.03 MB', 'type' => 'pdf'],
            ['date' => '27 August 2025', 'title' => '2018-19 SOE Consolidated Report.pdf', 'size' => '1.25 MB', 'type' => 'pdf'],
            ['date' => '23 June 2022', 'title' => '2019 - 2020 SOE Consolidated Report', 'size' => '835.52 KB', 'type' => 'pdf'],
            ['date' => '15 January 2022', 'title' => '2020 - 2021 SOE Consolidated Report', 'size' => '2.21 MB', 'type' => 'pdf'],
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
                                        <span>SOE Annual Consolidated Reports</span>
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
                                        <h1 class="title page-title">SOE Annual Consolidated Reports</h1>
                                    </div>
                                </div>

                                <div id="block-startupgrowth-content" class="block block-system block-system-main-block">
                                    <div class="content">
                                        <article about="/resources/reports/soe-annual-consolidated-reports" typeof="schema:WebPage" class="node node--type-page node--view-mode-full clearfix">
                                            <div class="node--content-container">
                                                <div class="node--content clearfix">
                                                    <header>
                                                        <span property="schema:name" content="SOE Annual Consolidated Reports" class="rdf-meta hidden"></span>
                                                    </header>
                                                    <div class="node__links">
                                                        <ul class="links inline"><li class="statistics-counter">1065 views</li></ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                </div>

                                <div class="views-element-container block block-views block-views-block-soe-annual-consolidated-reports-block-1" id="block-views-block-soe-annual-consolidated-reports-block-1">
                                    <div class="content">
                                        <div class="view view--soe-annual-consolidated-reports view-id-_soe_annual_consolidated_reports view-display-id-block_1">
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
