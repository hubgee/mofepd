@extends('layouts.site')

@section('title', 'Press Releases | Ministry of Finance Economic Planning and Decentralization')

@section('content')
    @php
        // Placeholder documents mirrored from the live listing. File links stay
        // inert until local copies are supplied through the CMS.
        $documents = [
            ['date' => '21 October 2021', 'title' => 'Rapid Credit Facility Press Release', 'size' => '327.59 KB', 'type' => 'pdf'],
            ['date' => '11 October 2021', 'title' => '27th Session of the Intergovernmental Committee of Senior Officials and Experts', 'size' => '113.63 KB', 'type' => 'pdf'],
            ['date' => '24 September 2021', 'title' => "Migrating from the use of Cheques to Electronic Funds Transfer (EFT) by the Accountant General's Department", 'size' => '89.35 KB', 'type' => 'pdf'],
            ['date' => '21 September 2021', 'title' => 'Update on the Issuance of Infrastructure Development Bond(s)', 'size' => '387.38 KB', 'type' => 'pdf'],
            ['date' => '7 September 2021', 'title' => 'Update on the Status of the COVID 19 Funds Utilization Audits', 'size' => '30.65 KB', 'type' => 'docx'],
            ['date' => '7 September 2021', 'title' => 'Results of the Food Security Vulnerability Assessment', 'size' => '164.71 KB', 'type' => 'pdf'],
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
                                        <span>Press Releases</span>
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
                                        <h1 class="title page-title">Press Releases</h1>
                                    </div>
                                </div>

                                <div id="block-startupgrowth-content" class="block block-system block-system-main-block">
                                    <div class="content">
                                        <article about="/resources/press-releases" typeof="schema:WebPage" class="node node--type-page node--view-mode-full clearfix">
                                            <div class="node--content-container">
                                                <div class="node--content clearfix">
                                                    <header>
                                                        <span property="schema:name" content="Press Releases" class="rdf-meta hidden"></span>
                                                    </header>
                                                    <div class="node__links">
                                                        <ul class="links inline"><li class="statistics-counter">2171 views</li></ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                </div>

                                <div class="views-element-container block block-views block-views-blockpress-releases-block-1" id="block-views-block-press-releases-block-1">
                                    <div class="content">
                                        <div class="view view-press-releases view-id-press_releases view-display-id-block_1">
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
