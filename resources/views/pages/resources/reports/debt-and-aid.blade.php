@extends('layouts.site')

@section('title', 'Debt and Aid Reports | Ministry of Finance Economic Planning and Decentralization')

@section('content')
    @php
        // Placeholder documents mirrored from the live listing. File links stay
        // inert until local copies are supplied through the CMS.
        $documents = [
            ['date' => '11 March 2026', 'title' => 'GOVERNANCE TO ENABLE SERVICE DELIVERY GESD 2 P508024 Final Draft Stakeholder Engagement Plan', 'size' => '6.13 MB', 'type' => 'pdf'],
            ['date' => '11 March 2026', 'title' => 'GOVERNANCE TO ENABLE SERVICE DELIVERY GESD 2 P508024 ENVIRONMENTAL AND SOCIAL COMMITMENT PLAN', 'size' => '345.62 KB', 'type' => 'pdf'],
            ['date' => '19 January 2026', 'title' => 'FY2024 - 2025 Mid-Year Debt Report', 'size' => '276.68 KB', 'type' => 'pdf'],
            ['date' => '14 January 2026', 'title' => '2024-2025 Q1 Debt Bulletin', 'size' => '225.58 KB', 'type' => 'pdf'],
            ['date' => '14 January 2026', 'title' => '2023-24 Annual Debt Report', 'size' => '358.22 KB', 'type' => 'pdf'],
            ['date' => '29 April 2021', 'title' => 'Mid-Year Public Debt Report 2020 - 2021', 'size' => '324.73 KB', 'type' => 'pdf'],
            ['date' => '1 February 2021', 'title' => 'Malawi Annual Public Debt Report 2019- 2020 FY', 'size' => '898.89 KB', 'type' => 'pdf'],
            ['date' => '1 February 2021', 'title' => 'Medium Term Debt Management Strategy 2018 - 2022', 'size' => '570.34 KB', 'type' => 'pdf'],
            ['date' => '1 February 2021', 'title' => 'Disaster Risk and Financing Strategy Implementation plan (2019 - 2024) - The Signed Strategy', 'size' => '776.15 KB', 'type' => 'pdf'],
            ['date' => '1 February 2021', 'title' => 'Disaster Risk Financing Strategy And Implementation Plan (Not Signed) 2019 - 2024', 'size' => '924.58 KB', 'type' => 'pdf'],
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
                                        <span>Debt and Aid Reports</span>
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
                                        <h1 class="title page-title">Debt and Aid Reports</h1>
                                    </div>
                                </div>

                                <div id="block-startupgrowth-content" class="block block-system block-system-main-block">
                                    <div class="content">
                                        <article about="/resources/reports/debt-and-aid" typeof="schema:WebPage" class="node node--type-page node--view-mode-full clearfix">
                                            <div class="node--content-container">
                                                <div class="node--content clearfix">
                                                    <header>
                                                        <span property="schema:name" content="Debt and Aid Reports" class="rdf-meta hidden"></span>
                                                    </header>
                                                    <div class="node__links">
                                                        <ul class="links inline"><li class="statistics-counter">2625 views</li></ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                </div>

                                <div class="views-element-container block block-views block-views-block-debt-and-aid-block-1" id="block-views-block-debt-and-aid-block-1">
                                    <div class="content">
                                        <div class="view view--debt-and-aid view-id-_debt_and_aid view-display-id-block_1">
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
