@extends('layouts.site')

@section('title', 'Expenditure Reports | Ministry of Finance Economic Planning and Decentralization')

@section('content')
    @php
        // Placeholder documents mirrored from the live listing. File links stay
        // inert until local copies are supplied through the CMS.
        $documents = [
            ['date' => '12 October 2026', 'title' => 'SOCIAL SPENDING TRACKER 2026-27 -Q1', 'size' => '78 KB', 'type' => 'pdf'],
            ['date' => '29 June 2026', 'title' => 'Tax Expenditure Report June 2026', 'size' => '411.44 KB', 'type' => 'pdf'],
            ['date' => '25 October 2023', 'title' => 'Social Spending Tracker Table 2023- 2024 FY', 'size' => '74.81 KB', 'type' => 'pdf'],
            ['date' => '25 May 2022', 'title' => '2021-22 COVID-19 Related Expenditure', 'size' => '435.23 KB', 'type' => 'pdf'],
            ['date' => '10 November 2021', 'title' => '2019- 2020 Covid-19 Related Expenditures', 'size' => '561.17 KB', 'type' => 'pdf'],
            ['date' => '25 May 2021', 'title' => 'Q3 Social Spending Tracker Table 2020 - 2021 FY', 'size' => '88.32 KB', 'type' => 'pdf'],
            ['date' => '26 April 2021', 'title' => 'Q1, Q2 Social Spending Tracker Table 2020-2021 FY', 'size' => '114.75 KB', 'type' => 'pdf'],
            ['date' => '1 February 2021', 'title' => 'Social Spending Tracker 2022-2023 Q2 FY', 'size' => '115.81 KB', 'type' => 'pdf'],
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
                                        <span>Expenditure Reports</span>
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
                                        <h1 class="title page-title">Expenditure Reports</h1>
                                    </div>
                                </div>

                                <div id="block-startupgrowth-content" class="block block-system block-system-main-block">
                                    <div class="content">
                                        <article about="/resources/reports/expenditure-reports" typeof="schema:WebPage" class="node node--type-page node--view-mode-full clearfix">
                                            <div class="node--content-container">
                                                <div class="node--content clearfix">
                                                    <header>
                                                        <span property="schema:name" content="Expenditure Reports" class="rdf-meta hidden"></span>
                                                    </header>
                                                    <div class="node__links">
                                                        <ul class="links inline"><li class="statistics-counter">1317 views</li></ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                </div>

                                <div class="views-element-container block block-views block-views-blockexpenditure-reports-block-1" id="block-views-block-expenditure-reports-block-1">
                                    <div class="content">
                                        <div class="view view-expenditure-reports view-id-expenditure_reports view-display-id-block_1">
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
