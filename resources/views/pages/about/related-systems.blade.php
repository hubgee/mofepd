@extends('layouts.site')

@section('title', 'Related Systems | Ministry of Finance Economic Planning and Decentralization')

@section('content')
    @php
        $systems = [
            [
                'title' => 'Public Enterprises and Government Investment Unit',
                'body' => 'Public Enterprises and Government Investment Unit is there to provide financial oversight to public enterprises and other government investments in Malawi through monitoring the performance of public enterprises',
            ],
            [
                'title' => 'Public Sector Investment Program',
                'body' => 'The Public Sector Investment Program (PSIP) is a multifunctional management device that translates development strategies and plans into implementation through approval of development projects for execution in the national budget',
            ],
            [
                'title' => 'Aid Management Platform',
                'body' => 'The Aid Management Platform is an online tool used for the monitoring and disbursement of donor funds',
            ],
            [
                'title' => 'Integrated Financial Management Information System',
                'body' => 'The main purpose of implementing IFMIS is to improve financial management in Government',
            ],
        ];
    @endphp

    {{-- Breadcrumb-only banner: the Related Systems page has no hero image. --}}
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
                                        <span>Related Systems</span>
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
                                        <h1 class="title page-title">Related Systems</h1>
                                    </div>
                                </div>

                                <div id="block-startupgrowth-content" class="block block-system block-system-main-block">
                                    <div class="content">
                                        <article about="/about-us/related-systems" typeof="schema:WebPage" class="node node--type-page node--view-mode-full clearfix">
                                            <div class="node--content-container">
                                                <div class="node--content clearfix">
                                                    <header>
                                                        <span property="schema:name" content="Related Systems" class="rdf-meta hidden"></span>
                                                    </header>
                                                    <div class="node__links">
                                                        <ul class="links inline"><li class="statistics-counter">618 views</li></ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                </div>

                                <div id="related-systems" class="views-element-container block block-views block-views-blockrelated-systems-block-2">
                                    <div class="content">
                                        <div class="row view-promoted-items view view-related-systems view-id-related_systems view-display-id-block_2">
                                            <div class="view-content">
                                                @foreach ($systems as $system)
                                                    <div class="col-md-12 col-sm-12 col-xsm-12 views-row">
                                                        <div class="views-field views-field-nothing">
                                                            <span class="field-content"><h2 class="views-field views-field-title">{{ $system['title'] }}</h2></span>
                                                        </div>
                                                        <div class="views-field views-field-nothing-1">
                                                            <span class="field-content"><p>{{ $system['body'] }}</p></span>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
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
