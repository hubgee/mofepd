@extends('layouts.site')

@section('title', 'Budget Statements | Ministry of Finance Economic Planning and Decentralization')

@section('content')
    @php
        // Placeholder documents mirrored from the live listing. File links stay
        // inert until local copies are supplied through the CMS.
        $documents = [
            ['date' => '30 June 2026', 'title' => 'Doc_5 2026-27 Program Based budget Document - Subvented Organizations', 'size' => '6.76 MB', 'type' => 'pdf'],
            ['date' => '30 June 2026', 'title' => 'Approved Program Based Budget Document', 'size' => '11.8 MB', 'type' => 'pdf'],
            ['date' => '29 June 2026', 'title' => 'Doc_4 2026-27 Approved Detailed Document - Vol. III', 'size' => '4.84 MB', 'type' => 'pdf'],
            ['date' => '29 June 2026', 'title' => 'Doc_4 2026-27 Approved Detailed Document - Vol. II', 'size' => '6.11 MB', 'type' => 'pdf'],
            ['date' => '29 June 2026', 'title' => 'Doc_4 2026-27 Approved Detailed Document - Vol. I', 'size' => '3.54 MB', 'type' => 'pdf'],
            ['date' => '29 June 2026', 'title' => 'Doc 3_ 2026-27 Approved Financial Statement', 'size' => '2.56 MB', 'type' => 'pdf'],
            ['date' => '11 June 2026', 'title' => 'Approved Estimates of Expenditure on Recurrent and Capital Budget for the Financial Year 2024/2025 Detailed EstimatesVotes 010 -', 'size' => '2.23 MB', 'type' => 'pdf'],
            ['date' => '5 June 2026', 'title' => '2024-25 Approved Program Based Budget Document - Subvented Organizations', 'size' => '6.09 MB', 'type' => 'pdf'],
            ['date' => '5 June 2026', 'title' => '2024-25 Approved Program Based Budget Document', 'size' => '11.9 MB', 'type' => 'pdf'],
            ['date' => '5 June 2026', 'title' => 'Doc 4_2024_25 Approved Detailed Estimates Vol. 3', 'size' => '2.86 MB', 'type' => 'pdf'],
            ['date' => '5 June 2026', 'title' => 'Doc 4_2024_25 Approved Detailed Estimates Vol. 2', 'size' => '3.17 MB', 'type' => 'pdf'],
            ['date' => '11 March 2026', 'title' => 'Doc 5_2026-27 Program Based Budget - Central Ministries and Departments.pdf', 'size' => '11.25 MB', 'type' => 'pdf'],
            ['date' => '11 March 2026', 'title' => 'Doc 6_2026-27 Public Sector Investment Program', 'size' => '2.72 MB', 'type' => 'pdf'],
            ['date' => '11 March 2026', 'title' => 'Doc 3_2026-27 Financial Statement', 'size' => '2.39 MB', 'type' => 'pdf'],
            ['date' => '11 March 2026', 'title' => 'Doc 2_2026 Annual Economic Report', 'size' => '4.08 MB', 'type' => 'pdf'],
            ['date' => '11 March 2026', 'title' => 'Doc 1_2026-27 Budget Policy Statement', 'size' => '505.33 KB', 'type' => 'pdf'],
            ['date' => '11 February 2026', 'title' => '2025-26 Approved- Malawi_Citizens_Budget_English', 'size' => '1.52 MB', 'type' => 'pdf'],
            ['date' => '11 February 2026', 'title' => '2025-26 Approved- Malawi_Citizens_Budget_Chichewa', 'size' => '1.55 MB', 'type' => 'pdf'],
            ['date' => '11 February 2026', 'title' => 'Doc 4_ 2025-26 Approved- Detailed Vol 1', 'size' => '3.89 MB', 'type' => 'pdf'],
            ['date' => '11 February 2026', 'title' => 'Doc 3_2025-26 Approved Financial Statement', 'size' => '1.25 MB', 'type' => 'pdf'],
            ['date' => '11 February 2026', 'title' => 'Doc 5_ 2025-26 Approved- Program Based Budget- Subvented', 'size' => '5.73 MB', 'type' => 'pdf'],
            ['date' => '11 February 2026', 'title' => 'Doc 4_2025-26 Approved- Detailed Vol 2', 'size' => '4.29 MB', 'type' => 'pdf'],
            ['date' => '11 February 2026', 'title' => 'Doc 4_2025-26 Approved- Detailed Vol 3', 'size' => '5.95 MB', 'type' => 'pdf'],
            ['date' => '28 January 2026', 'title' => 'Doc 2_Annual Economic Report 2024', 'size' => '4.67 MB', 'type' => 'pdf'],
            ['date' => '19 January 2026', 'title' => 'Financial Statement 2025-26', 'size' => '1.17 MB', 'type' => 'pdf'],
            ['date' => '19 January 2026', 'title' => 'REVISED FINAL EFPS DRAFT 2025', 'size' => '463.01 KB', 'type' => 'pdf'],
            ['date' => '19 January 2026', 'title' => 'Budget Policy Statement 2025-26', 'size' => '301.02 KB', 'type' => 'pdf'],
            ['date' => '14 January 2026', 'title' => 'Doc 1_Budget Policy Statement 2024-25', 'size' => '399.93 KB', 'type' => 'pdf'],
            ['date' => '14 January 2026', 'title' => 'APPROPRIATION BILL- 2024', 'size' => '29.09 KB', 'type' => 'pdf'],
            ['date' => '14 January 2026', 'title' => '2024-25 Approved Financial Statement', 'size' => '1.62 MB', 'type' => 'pdf'],
            ['date' => '21 November 2025', 'title' => 'Mid year Budget Statement 20.11.2025 10.49pm.pdf', 'size' => '238.42 KB', 'type' => 'pdf'],
            ['date' => '21 November 2025', 'title' => '2025-26 Mid-Year Document.pdf', 'size' => '1.48 MB', 'type' => 'pdf'],
            ['date' => '9 March 2024', 'title' => 'Annual Economic Report 2024', 'size' => '2.66 MB', 'type' => 'pdf'],
            ['date' => '9 March 2024', 'title' => '2023-24 Citizens Budget', 'size' => '1.95 MB', 'type' => 'pdf'],
            ['date' => '31 January 2024', 'title' => '2024-25 Budget Policy Statement', 'size' => '399.93 KB', 'type' => 'pdf'],
            ['date' => '14 January 2024', 'title' => 'APPROPRIATION (AMENDMENT) BILL, 2024', 'size' => '396.07 KB', 'type' => 'pdf'],
            ['date' => '31 December 2023', 'title' => '2023-24 Mid Year Budget Review', 'size' => '1.29 MB', 'type' => 'pdf'],
            ['date' => '11 February 2022', 'title' => 'Monthly Vote-Wise Expenditures by Economic Classification (Cash Basis)', 'size' => '463.51 KB', 'type' => 'pdf'],
            ['date' => '31 January 2022', 'title' => 'Draft Financial Statement 2020-2021', 'size' => '2.58 MB', 'type' => 'pdf'],
            ['date' => '31 January 2022', 'title' => 'GoM Citizens Budget 2023-2024 A4 Brochure', 'size' => '1.95 MB', 'type' => 'pdf'],
            ['date' => '31 January 2022', 'title' => '2023-24 Citizens Budget', 'size' => '1.95 MB', 'type' => 'pdf'],
            ['date' => '18 May 2021', 'title' => 'Monthly Vote-Wise Expenditures by Economic Classification (Cash Basis)-March 2021 Report', 'size' => '352.15 KB', 'type' => 'pdf'],
            ['date' => '26 April 2021', 'title' => 'Monthly Vote-Wise Expenditures by Economic Classification-December 2020 Report', 'size' => '388.1 KB', 'type' => 'pdf'],
            ['date' => '26 April 2021', 'title' => 'Monthly Vote-Wise Expenditures by Economic Classification-January 2021 Report', 'size' => '350.83 KB', 'type' => 'pdf'],
            ['date' => '31 January 2021', 'title' => 'Monthly Vote-Wise Expenditures by Economic Classification-February 2019 Based on Mid Year figure', 'size' => '362.48 KB', 'type' => 'pdf'],
            ['date' => '31 January 2021', 'title' => 'Draft 2019-2020 Financial Statement', 'size' => '1.76 MB', 'type' => 'pdf'],
            ['date' => '31 January 2021', 'title' => '2019 - 2020 Budget Statement (Final Executive)', 'size' => '476.84 KB', 'type' => 'pdf'],
            ['date' => '31 January 2021', 'title' => '2019-2020 Consolidated Commitments', 'size' => '417.02 KB', 'type' => 'pdf'],
            ['date' => '30 July 2020', 'title' => 'Monthly Vote-Wise Expenditures by Economic Classification-Amended June 2020- Based on Mid Year figure', 'size' => '150.12 KB', 'type' => 'pdf'],
            ['date' => '31 May 2020', 'title' => 'Monthly Vote-Wise Expenditures by Economic Classification-Amended April 2020- Based on Mid Year figure', 'size' => '152.93 KB', 'type' => 'pdf'],
            ['date' => '30 April 2020', 'title' => 'Monthly Vote-Wise Expenditures by Economic Classification-Amended March 2020 Based on Mid Year figure', 'size' => '155.04 KB', 'type' => 'pdf'],
            ['date' => '31 March 2020', 'title' => 'Monthly Vote-Wise Expenditures by Economic Classification-Amended February 2020 Based on Mid Year figure', 'size' => '169.54 KB', 'type' => 'pdf'],
            ['date' => '28 February 2020', 'title' => 'Monthly Vote-Wise Expenditures by Economic Classification for January 2020 Based on Mid Year figure', 'size' => '178.91 KB', 'type' => 'pdf'],
            ['date' => '31 January 2020', 'title' => 'Monthly Vote-Wise Expenditures by Economic Classification for December 2019 Based on Mid Year figure', 'size' => '176.28 KB', 'type' => 'pdf'],
            ['date' => '31 January 2020', 'title' => 'Budget Statement 2021-2022 FY', 'size' => '642.18 KB', 'type' => 'pdf'],
            ['date' => '31 January 2020', 'title' => '2019-2020 Mid Year Review Budget Statement', 'size' => '178.86 KB', 'type' => 'pdf'],
            ['date' => '31 January 2020', 'title' => '2019-2020 Mid-Year Budget Review', 'size' => '1.48 MB', 'type' => 'pdf'],
            ['date' => '31 December 2019', 'title' => 'Provisional Budget Statement 2020- 2021 FY', 'size' => '262.32 KB', 'type' => 'pdf'],
            ['date' => '31 December 2018', 'title' => 'Provisional Budget Statement Presentation 2019', 'size' => '362.32 KB', 'type' => 'pdf'],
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
                                        <span>Budget Statements</span>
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
                                        <h1 class="title page-title">Budget Statements</h1>
                                    </div>
                                </div>

                                <div id="block-startupgrowth-content" class="block block-system block-system-main-block">
                                    <div class="content">
                                        <article about="/resources/budget-statements" typeof="schema:WebPage" class="node node--type-page node--view-mode-full clearfix">
                                            <div class="node--content-container">
                                                <div class="node--content clearfix">
                                                    <header>
                                                        <span property="schema:name" content="Budget Statements" class="rdf-meta hidden"></span>
                                                    </header>
                                                    <div class="node__links">
                                                        <ul class="links inline"><li class="statistics-counter">15663 views</li></ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                </div>

                                <div class="views-element-container block block-views block-views-blockbudget-statements-block-1" id="block-views-block-budget-statements-block-1">
                                    <div class="content">
                                        <div class="view view-budget-statements view-id-budget_statements view-display-id-block_1">
                                            <x-resource-document-list
                                                :documents="$visibleDocuments"
                                                routeName="resources.budget-statements"
                                                :page="$page"
                                                :lastPage="$lastPage"
                                                dateField="views-field-nothing"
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
