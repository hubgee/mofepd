@extends('layouts.site')

@section('title', 'Annual Economic Reports | Ministry of Finance Economic Planning and Decentralization')

@section('content')
    @php
        // Placeholder documents mirrored from the live listing. File links stay
        // inert until local copies are supplied through the CMS.
        $documents = [
            ['date' => '2 December 2026', 'title' => 'ECONOMIC AND FISCAL POLICY STATEMENT 2027', 'size' => '891.86 KB', 'type' => 'pdf'],
            ['date' => '19 January 2026', 'title' => 'Annual Economic Report 2025', 'size' => '3.55 MB', 'type' => 'pdf'],
            ['date' => '19 January 2026', 'title' => '2025 Economic and Fiscal Policy Statement', 'size' => '463.01 KB', 'type' => 'pdf'],
            ['date' => '31 December 2024', 'title' => 'Annual Economic Report 2024', 'size' => '2.66 MB', 'type' => 'pdf'],
            ['date' => '23 December 2022', 'title' => 'Revised Final CUCI Report', 'size' => '1.01 MB', 'type' => 'pdf'],
            ['date' => '23 June 2022', 'title' => '2019 - 2020 SOE Consolidated Report', 'size' => '835.52 KB', 'type' => 'pdf'],
            ['date' => '22 January 2022', 'title' => '2022 Annual Economic Report', 'size' => '2.14 MB', 'type' => 'pdf'],
            ['date' => '22 January 2022', 'title' => '2023 Annual Economic Report', 'size' => '2.54 MB', 'type' => 'pdf'],
            ['date' => '15 January 2022', 'title' => '2020 - 2021 SOE Consolidated Report', 'size' => '2.21 MB', 'type' => 'pdf'],
            ['date' => '30 November 2021', 'title' => '2020- 2021 Annual Public Debt Report', 'size' => '633.45 KB', 'type' => 'pdf'],
            ['date' => '7 July 2021', 'title' => '2021 Annual Economic Report', 'size' => '1.98 MB', 'type' => 'pdf'],
            ['date' => '26 April 2021', 'title' => '2021 Economic and Fiscal Policy Statement', 'size' => '398.47 KB', 'type' => 'pdf'],
            ['date' => '1 February 2021', 'title' => '2019 Annual Economic Report', 'size' => '2.1 MB', 'type' => 'pdf'],
            ['date' => '1 February 2021', 'title' => 'Bank Reconciliation Compliance Report Summary for 2019 - 2020 FY', 'size' => '1.29 MB', 'type' => 'pdf'],
        ];

        $perPage = 10;
        $lastPage = (int) ceil(count($documents) / $perPage) - 1;
        $page = max(0, min($lastPage, (int) request()->query('page', 0)));
        $visibleDocuments = array_slice($documents, $page * $perPage, $perPage);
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
                                        <span>Annual Economic Reports</span>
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
                                        <h1 class="title page-title">Annual Economic Reports</h1>
                                    </div>
                                </div>

                                <div id="block-startupgrowth-content" class="block block-system block-system-main-block">
                                    <div class="content">
                                        <article about="/resources/reports/annual-economic-reports" typeof="schema:WebPage" class="node node--type-page node--view-mode-full clearfix">
                                            <div class="node--content-container">
                                                <div class="node--content clearfix">
                                                    <header>
                                                        <span property="schema:name" content="Annual Economic Reports" class="rdf-meta hidden"></span>
                                                    </header>
                                                    <div class="node__links">
                                                        <ul class="links inline"><li class="statistics-counter">3814 views</li></ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                </div>

                                <div class="views-element-container block block-views block-views-block-annual-economic-reports-block-1" id="block-views-block-annual-economic-reports-block-1">
                                    <div class="content">
                                        <div class="view view--annual-economic-reports view-id-_annual_economic_reports view-display-id-block_1">
                                            <x-resource-document-list
                                                :documents="$visibleDocuments"
                                                routeName="resources.reports.annual-economic-reports"
                                                :page="$page"
                                                :lastPage="$lastPage"
                                            />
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
