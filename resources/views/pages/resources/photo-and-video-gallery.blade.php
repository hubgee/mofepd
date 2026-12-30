@extends('layouts.site')

@section('title', 'Photo and Video Gallery | Ministry of Finance Economic Planning and Decentralization')

@section('content')
    @php
        // Placeholder gallery items mirrored from the live listing. Links and
        // images stay local placeholders until media copies are supplied.
        $galleryItems = [
            [
                'title' => 'Senior Management Meeting',
                'image' => asset('images/content/large/2024-03/treasury.jpg'),
                'alt' => 'Senior Management Meeting chaired by Hon Minister of Finance',
                'body' => '',
            ],
            [
                'title' => 'Economy Making Headway- Mwanamvekha',
                'image' => asset('images/content/large/2024-03/economy-growth.jpg'),
                'alt' => 'Economy Making Headway 1',
                'body' => '<p>Finance Minister Joseph Mwanamvekha said Malawi\'s economy is stabilising, with inflation dropping.</p>',
            ],
            [
                'title' => "Call for Private Capital to Support Malawi's Infrastructure Development",
                'image' => asset('images/content/large/2024-03/world-bank-malawi.jpg'),
                'alt' => "Malawi's Infrastructure Development",
                'body' => '<p>Minister of Finance, Economic Planning and Decentralization Hon. Joseph Mathyola Mwanamvekha MP has.</p>',
            ],
            [
                'title' => 'Minister Hails EIB-Centenary Bank Partnership',
                'image' => asset('images/content/large/2026-01/afdb-signing.jpg'),
                'alt' => 'EIB-Centenary Bank Partnership',
                'body' => '<p>Minister of Finance, Economic Planning and Decentralization Hon Joseph Mathyola Mwanamvekha MP has.</p>',
            ],
            [
                'title' => 'Hon Minister of Finance Mwanamvekha holds talks with the Korean Deputy Minister of Finance in Seoul.',
                'image' => asset('images/content/large/2026-02/minister-japan-delegation.jpeg'),
                'alt' => 'Seoul - Korea',
                'body' => "<p>Seoul - Korea</p>\n\n<p>Malawi's finance team is working overtime in Seoul-turning the KOAFEC.</p>",
            ],
            [
                'title' => 'MINISTER MWANAMVEKHA COMMENDS MRA STAFF AT DEDZA BORDER FOR DILIGENCE AND MEETING REVENUE TARGETS',
                'image' => asset('images/content/large/2024-03/mra-tax.jpg'),
                'alt' => 'MINISTER MWANAMVEKHA COMMENDS MRA STAFF AT DEDZA BORDER 1',
                'body' => '<p>The Honourable Joseph Mathyola Mwanamvekha, MP, Minister of Finance and Economic Planning, yesterday.</p>',
            ],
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
                                        <span>Photo and Video Gallery</span>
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

    <div id="page" class="clearfix page resources-documents-page resources-gallery-page">
        <div id="main-content" class="clearfix main-content white-region">
            <div class="container">
                <div class="row">
                    <section class="col-md-8">
                        <div id="main" class="clearfix main main-area fade in">
                            <div class="region region-content">
                                <div id="block-startupgrowth-page-title" class="block block-core block-page-title-block">
                                    <div class="content">
                                        <h1 class="title page-title">Photo and Video Gallery</h1>
                                    </div>
                                </div>

                                <div id="block-startupgrowth-content" class="block block-system block-system-main-block">
                                    <div class="content">
                                        <article about="/resources/photo-and-video-gallery" typeof="schema:WebPage" class="node node--type-page node--view-mode-full clearfix">
                                            <div class="node--content-container">
                                                <div class="node--content clearfix">
                                                    <header>
                                                        <span property="schema:name" content="Photo and Video Gallery" class="rdf-meta hidden"></span>
                                                    </header>
                                                    <div class="node__links">
                                                        <ul class="links inline"><li class="statistics-counter">673 views</li></ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                </div>

                                <div class="views-element-container block block-views block-views-blockphoto-and-video-gallery-block-1" id="block-views-block-photo-and-video-gallery-block-1">
                                    <div class="content">
                                        <div class="row view-promoted-items view view-photo-and-video-gallery view-id-photo_and_video_gallery view-display-id-block_1">
                                            <div class="view-content">
                                                @foreach ($galleryItems as $item)
                                                    <div class="col-md-4 col-sm-6 views-row">
                                                        <div class="views-field views-field-field-image">
                                                            <div class="field-content">
                                                                <a class="overlayed image-popup" href="#">
                                                                    <img src="{{ $item['image'] }}" width="750" height="500" alt="{{ $item['alt'] }}" class="image-style-large">
                                                                    <span class="overlay"><i class="fa fa-plus"></i></span>
                                                                </a>
                                                            </div>
                                                        </div>
                                                        <div class="views-field views-field-field-mt-video"><div class="field-content"></div></div>
                                                        <div class="views-field views-field-title">
                                                            <h2 class="field-content"><a href="#" hreflang="en">{{ $item['title'] }}</a></h2>
                                                        </div>
                                                        <div class="views-field views-field-body">
                                                            <div class="field-content">{!! $item['body'] !!}</div>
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
