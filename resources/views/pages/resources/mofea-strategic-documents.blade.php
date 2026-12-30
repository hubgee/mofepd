@extends('layouts.site')

@section('title', 'MoFEA Strategic Documents | Ministry of Finance Economic Planning and Decentralization')

@section('content')
    @php
        // Placeholder documents mirrored from the live listing. File links stay
        // inert until local copies are supplied through the CMS.
        $documents = [
            ['date' => '12 October 2026', 'title' => 'SOCIAL SPENDING TRACKER 2026-27 -Q1', 'size' => '78 KB', 'type' => 'pdf'],
            ['date' => '8 October 2026', 'title' => 'Malawi 2026 SDG Comprehensive Review Final.pdf', 'size' => '3.89 MB', 'type' => 'pdf'],
            ['date' => '16 September 2026', 'title' => 'Press Statement.jpg', 'size' => '177.88 KB', 'type' => 'image'],
            ['date' => '3 July 2026', 'title' => 'Guidelines for Issuance & Management of Promissory Notes', 'size' => '6.72 MB', 'type' => 'pdf'],
            ['date' => '30 May 2026', 'title' => 'Stakeholder Engagement Plan (SEP)', 'size' => '8.13 MB', 'type' => 'pdf'],
            ['date' => '30 May 2026', 'title' => 'Resettlement Policy Framework (RPF)', 'size' => '481.26 KB', 'type' => 'pdf'],
            ['date' => '30 May 2026', 'title' => 'Environmental and Social Management Framework (ESMF)', 'size' => '7.54 MB', 'type' => 'pdf'],
            ['date' => '29 May 2026', 'title' => 'INSPIRE-O DISCLOSURE DOCUMENT', 'size' => '355.91 KB', 'type' => 'pdf'],
            ['date' => '4 March 2026', 'title' => '2026 Expenditure Control Measures.pdf', 'size' => '2.29 MB', 'type' => 'pdf'],
            ['date' => '13 February 2026', 'title' => '2024 MDHS Full Report Final', 'size' => '7.72 MB', 'type' => 'pdf'],
            ['date' => '3 December 2025', 'title' => 'Joint Press Statement Malawi-German Negotiations 2025 Entwurf 2611_213.pdf', 'size' => '76.84 KB', 'type' => 'pdf'],
            ['date' => '2 December 2025', 'title' => '2026 EFPS FINAL-PRINT VERSION.pdf', 'size' => '659.03 KB', 'type' => 'pdf'],
            ['date' => '20 November 2025', 'title' => 'CERP ESMP_Maize Procurement_Bank Cleared_Clean_18_11_25.pdf', 'size' => '1.57 MB', 'type' => 'pdf'],
            ['date' => '20 November 2025', 'title' => 'CERP Public Disclosure.pdf', 'size' => '141.71 KB', 'type' => 'pdf'],
            ['date' => '23 October 2025', 'title' => 'STRATEGIC PLAN - FINAL DRAFT.pdf', 'size' => '7.3 MB', 'type' => 'pdf'],
            ['date' => '10 April 2024', 'title' => 'Public Finance Management Act 2003', 'size' => '2.78 MB', 'type' => 'pdf'],
            ['date' => '7 November 2023', 'title' => 'RCRP 2 Malawi (P181308) Resettlement Policy Framework', 'size' => '1.03 MB', 'type' => 'pdf'],
            ['date' => '6 October 2023', 'title' => 'Malawi Public Finance Management Strategy 2023-2028', 'size' => '2.14 MB', 'type' => 'pdf'],
            ['date' => '25 August 2023', 'title' => 'Environmental and Social Management Framework (ESMF)', 'size' => '2.39 MB', 'type' => 'pdf'],
            ['date' => '7 December 2021', 'title' => 'Domestic Revenue Mobilization Strategy 2021-2026', 'size' => '824.61 KB', 'type' => 'pdf'],
            ['date' => '1 February 2021', 'title' => 'Medium Term Debt Management Strategy 2018 - 2022', 'size' => '570.34 KB', 'type' => 'pdf'],
            ['date' => '1 February 2021', 'title' => 'Disaster Risk and Financing Strategy Implementation plan (2019 - 2024) - The Signed Strategy', 'size' => '776.15 KB', 'type' => 'pdf'],
            ['date' => '1 February 2021', 'title' => 'Disaster Risk Financing Strategy And Implementation Plan (Not Signed) 2019 - 2024', 'size' => '924.58 KB', 'type' => 'pdf'],
            ['date' => '1 February 2021', 'title' => 'Statement Of Ex - Gratia For The Year Ended 30 June 2019', 'size' => '220.22 KB', 'type' => 'pdf'],
            ['date' => '1 February 2021', 'title' => 'Significant Accounting Policies 30 June 2019', 'size' => '328.83 KB', 'type' => 'pdf'],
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
                                        <span>MoFEA Strategic Documents</span>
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
                                        <h1 class="title page-title">MoFEA Strategic Documents</h1>
                                    </div>
                                </div>

                                <div id="block-startupgrowth-content" class="block block-system block-system-main-block">
                                    <div class="content">
                                        <article about="/resources/strategic-documents/mofea-strategic-documents" typeof="schema:WebPage" class="node node--type-page node--view-mode-full clearfix">
                                            <div class="node--content-container">
                                                <div class="node--content clearfix">
                                                    <header>
                                                        <span property="schema:name" content="MoFEA Strategic Documents" class="rdf-meta hidden"></span>
                                                    </header>
                                                    <div class="node__links">
                                                        <ul class="links inline"><li class="statistics-counter">2054 views</li></ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                </div>

                                <div class="views-element-container block block-views block-views-blockstrategic-documents-block-1" id="block-views-block-strategic-documents-block-1">
                                    <div class="content">
                                        <div class="view view-strategic-documents view-id-strategic_documents view-display-id-block_1">
                                            <div class="view-content">
                                                @foreach ($visibleDocuments as $document)
                                                    <div class="downloadable-documents views-row">
                                                        <div class="views-field views-field-created"><span class="field-content">{{ $document['date'] }}</span></div>
                                                        <div class="views-field views-field-field-mt-document">
                                                            <div class="field-content">
                                                                <table data-striping="1">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Attachment</th>
                                                                            <th>Size</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr class="odd">
                                                                            <td>
                                                                                <span class="file {{ $document['type'] === 'image' ? 'file--mime-image-jpeg file--image' : 'file--mime-application-pdf file--application-pdf' }}">
                                                                                    <a href="#" title="{{ $document['title'] }}">{{ $document['title'] }}</a>
                                                                                </span>
                                                                            </td>
                                                                            <td>{{ $document['size'] }}</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>

                                            <nav class="pager" role="navigation" aria-labelledby="pagination-heading">
                                                <h4 id="pagination-heading" class="visually-hidden">Pagination</h4>
                                                <ul class="pager__items js-pager__items">
                                                    @if ($page > 0)
                                                        <li class="pager__item pager__item--first">
                                                            <a href="{{ route('resources.strategic-documents.mofea-strategic-documents', ['page' => 0]) }}" title="Go to first page">
                                                                <span class="visually-hidden">First page</span>
                                                                <span aria-hidden="true">&laquo; First</span>
                                                            </a>
                                                        </li>
                                                        <li class="pager__item pager__item--previous">
                                                            <a href="{{ route('resources.strategic-documents.mofea-strategic-documents', ['page' => $page - 1]) }}" title="Go to previous page" rel="prev">
                                                                <span class="visually-hidden">Previous page</span>
                                                                <span aria-hidden="true">&lt; Previous</span>
                                                            </a>
                                                        </li>
                                                    @endif

                                                    @for ($p = 0; $p <= $lastPage; $p++)
                                                        <li class="pager__item {{ $p === $page ? 'is-active' : '' }}">
                                                            <a href="{{ route('resources.strategic-documents.mofea-strategic-documents', ['page' => $p]) }}" title="{{ $p === $page ? 'Current page' : 'Go to page ' . ($p + 1) }}">
                                                                <span class="visually-hidden">{{ $p === $page ? 'Current page' : 'Page' }}</span>{{ $p + 1 }}
                                                            </a>
                                                        </li>
                                                    @endfor

                                                    @if ($page < $lastPage)
                                                        <li class="pager__item pager__item--next">
                                                            <a href="{{ route('resources.strategic-documents.mofea-strategic-documents', ['page' => $page + 1]) }}" title="Go to next page" rel="next">
                                                                <span class="visually-hidden">Next page</span>
                                                                <span aria-hidden="true">Next &gt;</span>
                                                            </a>
                                                        </li>
                                                        <li class="pager__item pager__item--last">
                                                            <a href="{{ route('resources.strategic-documents.mofea-strategic-documents', ['page' => $lastPage]) }}" title="Go to last page">
                                                                <span class="visually-hidden">Last page</span>
                                                                <span aria-hidden="true">Last &#187;</span>
                                                            </a>
                                                        </li>
                                                    @endif
                                                </ul>
                                            </nav>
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
