@extends('layouts.site')

@section('title', 'Archives | Ministry of Finance Economic Planning and Decentralization')

@section('content')
    @php
        $archives = [
            ['period' => '201606', 'label' => 'June 2016', 'count' => 1],
            ['period' => '201812', 'label' => 'December 2018', 'count' => 1],
            ['period' => '201912', 'label' => 'December 2019', 'count' => 1],
            ['period' => '202001', 'label' => 'January 2020', 'count' => 4],
            ['period' => '202002', 'label' => 'February 2020', 'count' => 1],
            ['period' => '202003', 'label' => 'March 2020', 'count' => 1],
            ['period' => '202004', 'label' => 'April 2020', 'count' => 1],
            ['period' => '202005', 'label' => 'May 2020', 'count' => 1],
            ['period' => '202007', 'label' => 'July 2020', 'count' => 1],
            ['period' => '202101', 'label' => 'January 2021', 'count' => 5],
            ['period' => '202102', 'label' => 'February 2021', 'count' => 11],
            ['period' => '202104', 'label' => 'April 2021', 'count' => 6],
            ['period' => '202105', 'label' => 'May 2021', 'count' => 5],
            ['period' => '202106', 'label' => 'June 2021', 'count' => 3],
            ['period' => '202107', 'label' => 'July 2021', 'count' => 1],
            ['period' => '202109', 'label' => 'September 2021', 'count' => 4],
            ['period' => '202110', 'label' => 'October 2021', 'count' => 2],
            ['period' => '202111', 'label' => 'November 2021', 'count' => 2],
            ['period' => '202112', 'label' => 'December 2021', 'count' => 1],
            ['period' => '202201', 'label' => 'January 2022', 'count' => 6],
            ['period' => '202202', 'label' => 'February 2022', 'count' => 2],
            ['period' => '202204', 'label' => 'April 2022', 'count' => 1],
            ['period' => '202205', 'label' => 'May 2022', 'count' => 1],
            ['period' => '202206', 'label' => 'June 2022', 'count' => 1],
            ['period' => '202212', 'label' => 'December 2022', 'count' => 1],
            ['period' => '202301', 'label' => 'January 2023', 'count' => 5],
            ['period' => '202305', 'label' => 'May 2023', 'count' => 8],
            ['period' => '202308', 'label' => 'August 2023', 'count' => 1],
            ['period' => '202310', 'label' => 'October 2023', 'count' => 2],
            ['period' => '202311', 'label' => 'November 2023', 'count' => 1],
            ['period' => '202312', 'label' => 'December 2023', 'count' => 1],
            ['period' => '202401', 'label' => 'January 2024', 'count' => 2],
            ['period' => '202402', 'label' => 'February 2024', 'count' => 1],
            ['period' => '202403', 'label' => 'March 2024', 'count' => 29],
            ['period' => '202404', 'label' => 'April 2024', 'count' => 3],
            ['period' => '202406', 'label' => 'June 2024', 'count' => 1],
            ['period' => '202407', 'label' => 'July 2024', 'count' => 1],
            ['period' => '202408', 'label' => 'August 2024', 'count' => 1],
            ['period' => '202411', 'label' => 'November 2024', 'count' => 1],
            ['period' => '202412', 'label' => 'December 2024', 'count' => 1],
            ['period' => '202502', 'label' => 'February 2025', 'count' => 18],
            ['period' => '202508', 'label' => 'August 2025', 'count' => 2],
            ['period' => '202509', 'label' => 'September 2025', 'count' => 1],
            ['period' => '202510', 'label' => 'October 2025', 'count' => 3],
            ['period' => '202511', 'label' => 'November 2025', 'count' => 5],
            ['period' => '202512', 'label' => 'December 2025', 'count' => 4],
            ['period' => '202601', 'label' => 'January 2026', 'count' => 17],
            ['period' => '202602', 'label' => 'February 2026', 'count' => 21],
            ['period' => '202603', 'label' => 'March 2026', 'count' => 9],
            ['period' => '202605', 'label' => 'May 2026', 'count' => 4],
            ['period' => '202606', 'label' => 'June 2026', 'count' => 12],
            ['period' => '202607', 'label' => 'July 2026', 'count' => 4],
            ['period' => '202608', 'label' => 'August 2026', 'count' => 6],
            ['period' => '202609', 'label' => 'September 2026', 'count' => 6],
            ['period' => '202610', 'label' => 'October 2026', 'count' => 5],
            ['period' => '202611', 'label' => 'November 2026', 'count' => 1],
            ['period' => '202612', 'label' => 'December 2026', 'count' => 2],
        ];

        $perPage = 10;
        $lastPage = (int) ceil(count($archives) / $perPage) - 1;
        $page = max(0, min($lastPage, (int) request()->query('page', 0)));
        $visibleArchives = array_slice($archives, $page * $perPage, $perPage);
    @endphp

    {{-- Breadcrumb-only banner: the Archives page has no hero image. --}}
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
                                        <span>Archives</span>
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
                                        <h1 class="title page-title">Archives</h1>
                                    </div>
                                </div>

                                <div id="block-startupgrowth-content" class="block block-system block-system-main-block">
                                    <div class="content">
                                        <article about="/about-us/archives" typeof="schema:WebPage" class="node node--type-page node--view-mode-full clearfix">
                                            <div class="node--content-container">
                                                <div class="node--content clearfix">
                                                    <header>
                                                        <span property="schema:name" content="Archives" class="rdf-meta hidden"></span>
                                                    </header>

                                                    <div class="node__links">
                                                        <ul class="links inline"><li class="statistics-counter">1896 views</li></ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                </div>

                                <div class="views-element-container block block-views block-views-blockarchives-block-1" id="block-views-block-archives-block-1">
                                    <div class="content">
                                        <div class="view view-archives view-id-archives view-display-id-block_1">
                                            <div class="view-content">
                                                <div class="item-list">
                                                    <ul class="views-summary">
                                                        @foreach ($visibleArchives as $archive)
                                                            <li>
                                                                <a href="{{ url('/resources/archives/' . $archive['period']) }}">{{ $archive['label'] }}</a>
                                                                ({{ $archive['count'] }})
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>

                                            <nav class="pager" role="navigation" aria-labelledby="pagination-heading">
                                                <h4 id="pagination-heading" class="visually-hidden">Pagination</h4>
                                                <ul class="pager__items js-pager__items">
                                                    @for ($p = 0; $p <= $lastPage; $p++)
                                                        <li class="pager__item {{ $p === $page ? 'is-active' : '' }}">
                                                            <a href="{{ route('about.archives', ['page' => $p]) }}" title="{{ $p === $page ? 'Current page' : 'Go to page ' . ($p + 1) }}">
                                                                <span class="visually-hidden">{{ $p === $page ? 'Current page' : 'Page' }}</span>{{ $p + 1 }}
                                                            </a>
                                                        </li>
                                                    @endfor

                                                    @if ($page < $lastPage)
                                                        <li class="pager__item pager__item--next">
                                                            <a href="{{ route('about.archives', ['page' => $page + 1]) }}" title="Go to next page" rel="next">
                                                                <span class="visually-hidden">Next page</span>
                                                                <span aria-hidden="true">Next &gt;</span>
                                                            </a>
                                                        </li>
                                                        <li class="pager__item pager__item--last">
                                                            <a href="{{ route('about.archives', ['page' => $lastPage]) }}" title="Go to last page">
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
