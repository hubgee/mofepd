@extends('layouts.site')

@section('title', 'Leadership | Ministry of Finance Economic Planning and Decentralization')

@section('content')
    @php
        $leaders = [
            [
                'name' => 'Hon. Joseph Mwanamvekha',
                'position' => 'Minister of Finance Economic Planning and Decentralization',
                'image' => asset('images/content/large-portrait/2025-10/minister-joseph-mwanamvekha.jpeg'),
            ],
            [
                'name' => 'D.r Cliff Chiunda',
                'position' => 'Secretary to the Treasury',
                'image' => asset('images/content/large-portrait/2025-10/cliff-chiunda.jpeg'),
            ],
            [
                'name' => 'Patrick Liphava',
                'position' => 'PS Administration',
                'image' => asset('images/content/large-portrait/2026-10/patrick-liphava.jpeg'),
            ],
            [
                'name' => 'Peterson Dzinkambani Ponderani',
                'position' => 'PS Decentralization',
                'image' => asset('images/content/large-portrait/2026-10/peterson-ponderani.jpeg'),
            ],
        ];
    @endphp

    {{-- Breadcrumb-only banner: the Leadership page has no hero image. --}}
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
                                        <span>Leadership</span>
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
                                        <h1 class="title page-title">Leadership</h1>
                                    </div>
                                </div>

                                <div id="block-startupgrowth-content" class="block block-system block-system-main-block">
                                    <div class="content">
                                        <article about="/about-us/leadership" typeof="schema:WebPage" class="node node--type-page node--view-mode-full clearfix">
                                            <div class="node--content-container">
                                                <div class="node--content clearfix">
                                                    <header>
                                                        <span property="schema:name" content="Leadership" class="rdf-meta hidden"></span>
                                                    </header>
                                                    <div class="node__links">
                                                        <ul class="links inline"><li class="statistics-counter">2728 views</li></ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                </div>

                                <div id="block-views-block-leadership-block-1" class="views-element-container block block-views">
                                    <div class="content">
                                        <div class="view view-leadership view-id-leadership view-display-id-block_1 leadership-view">
                                            <div class="view-content">
                                                @foreach ($leaders as $leader)
                                                    <div class="col-md-6 col-sm-6 col-xsm-12 views-row">
                                                        <div class="views-field views-field-field-mt-banner-image-1">
                                                            <div class="field-content">
                                                                <a href="#" hreflang="en">
                                                                    <img src="{{ $leader['image'] }}" width="450" height="400" alt="{{ $leader['name'] }}" class="image-style-large-portrait">
                                                                </a>
                                                            </div>
                                                        </div>
                                                        <div class="views-field views-field-field-name"><div class="field-content"><a href="#" hreflang="en">{{ $leader['name'] }}</a></div></div>
                                                        <div class="views-field views-field-field-position"><div class="field-content">{{ $leader['position'] }}</div></div>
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
