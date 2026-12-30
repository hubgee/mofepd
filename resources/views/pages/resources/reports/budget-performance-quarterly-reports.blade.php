@extends('layouts.site')

@section('title', 'Budget Performance Quarterly Reports | Ministry of Finance Economic Planning and Decentralization')

@section('content')
    @php
        // Placeholder documents mirrored from the live listing. File links stay
        // inert until local copies are supplied through the CMS.
        $documents = [
            ['date' => '12 October 2026', 'title' => 'SOCIAL SPENDING TRACKER 2026-27 -Q1', 'size' => '78 KB', 'type' => 'pdf'],
            ['date' => '19 January 2026', 'title' => 'IFB_ Public Auction of Office Equipment', 'size' => '146.64 KB', 'type' => 'pdf'],
            ['date' => '14 January 2026', 'title' => 'Fiscal Dashboard July 2025', 'size' => '734.3 KB', 'type' => 'pdf'],
            ['date' => '23 October 2025', 'title' => 'Fiscal Dashboard August 2025.pdf', 'size' => '738.26 KB', 'type' => 'pdf'],
            ['date' => '27 August 2025', 'title' => 'IFB_ Public Auction of Office Equipment.pdf', 'size' => '146.64 KB', 'type' => 'pdf'],
            ['date' => '6 November 2024', 'title' => 'Fiscal Dashboard November 2024.pdf', 'size' => '762.31 KB', 'type' => 'pdf'],
            ['date' => '6 August 2024', 'title' => 'Fiscal Dashboard August 2024_0.pdf', 'size' => '391.16 KB', 'type' => 'pdf'],
            ['date' => '6 July 2024', 'title' => 'Fiscal Dashboard July 2024.pdf', 'size' => '389.85 KB', 'type' => 'pdf'],
            ['date' => '6 June 2024', 'title' => 'Fiscal Dashboard June 2024.pdf', 'size' => '390.01 KB', 'type' => 'pdf'],
            ['date' => '25 October 2023', 'title' => 'Social Spending Tracker Table 2023- 2024 FY', 'size' => '74.81 KB', 'type' => 'pdf'],
            ['date' => '18 April 2022', 'title' => '2021-2022 Budget Performance Quarterly Report (Q1)', 'size' => '585.6 KB', 'type' => 'pdf'],
            ['date' => '18 June 2021', 'title' => 'Payroll Performance Report for February, March and April 2020- 2021 Financial Year', 'size' => '111.07 KB', 'type' => 'pdf'],
            ['date' => '18 June 2021', 'title' => 'Consolidated Commitments and Arrears for April 2020 - 2021', 'size' => '227.15 KB', 'type' => 'pdf'],
            ['date' => '18 June 2021', 'title' => 'Payroll Performance Report for March, April and May 2020 -2021 Financial Year', 'size' => '110.33 KB', 'type' => 'pdf'],
            ['date' => '27 May 2021', 'title' => 'Q3 Payroll Performance Report for 2020 - 2021 Financial Year', 'size' => '111.15 KB', 'type' => 'pdf'],
            ['date' => '27 May 2021', 'title' => 'Q3 Consolidated Commitment Arrears for 2020 - 2021', 'size' => '228.41 KB', 'type' => 'pdf'],
            ['date' => '25 May 2021', 'title' => 'Q3 Social Spending Tracker Table 2020 - 2021 FY', 'size' => '88.32 KB', 'type' => 'pdf'],
            ['date' => '18 May 2021', 'title' => '2020-2021 Consolidated Commitment Arrears For December January and February', 'size' => '227.76 KB', 'type' => 'pdf'],
            ['date' => '26 April 2021', 'title' => 'Q1, Q2 Social Spending Tracker Table 2020-2021 FY', 'size' => '114.75 KB', 'type' => 'pdf'],
            ['date' => '26 April 2021', 'title' => 'November, December and January Payroll Performance Report For 2020-2021 Financial Year', 'size' => '109.48 KB', 'type' => 'pdf'],
            ['date' => '1 February 2021', 'title' => 'Quarter 1 Payroll Performance For 2020 - 2021 FY', 'size' => '369.29 KB', 'type' => 'pdf'],
            ['date' => '1 February 2021', 'title' => 'Social Spending Tracker 2022-2023 Q2 FY', 'size' => '115.81 KB', 'type' => 'pdf'],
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
                                        <span>Budget Performance Quarterly Reports</span>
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
                                        <h1 class="title page-title">Budget Performance Quarterly Reports</h1>
                                    </div>
                                </div>

                                <div id="block-startupgrowth-content" class="block block-system block-system-main-block">
                                    <div class="content">
                                        <article about="/resources/reports/budget-performance-quarterly-reports" typeof="schema:WebPage" class="node node--type-page node--view-mode-full clearfix">
                                            <div class="node--content-container">
                                                <div class="node--content clearfix">
                                                    <header>
                                                        <span property="schema:name" content="Budget Performance Quarterly Reports" class="rdf-meta hidden"></span>
                                                    </header>
                                                    <div class="node__links">
                                                        <ul class="links inline"><li class="statistics-counter">1932 views</li></ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                </div>

                                <div class="views-element-container block block-views block-views-block-budget-performance-quarterly-reports-block-1" id="block-views-block-budget-performance-quarterly-reports-block-1">
                                    <div class="content">
                                        <div class="view view--budget-performance-quarterly-reports view-id-_budget_performance_quarterly_reports view-display-id-block_1">
                                            <x-resource-document-list
                                                :documents="$visibleDocuments"
                                                routeName="resources.reports.budget-performance-quarterly-reports"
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
