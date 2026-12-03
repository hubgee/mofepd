@extends('layouts.site')

@php
    // Hardcoded resources content copied from the Figma design; replaced by the CMS later.
    $categories = [
        'strategic-documents' => 'Strategic Documents',
        'budget-statements' => 'Budget Statements',
        'speeches' => 'Speeches',
        'press-releases' => 'Press Releases',
        'reports' => 'Reports',
        'legislation' => 'Legislation',
        'tenders' => 'Tenders',
        'gallery' => 'Photo & Video Gallery',
    ];

    $activeSlug = request('category', 'strategic-documents');

    if (! array_key_exists($activeSlug, $categories)) {
        $activeSlug = 'strategic-documents';
    }

    $activeName = $categories[$activeSlug];

    // Placeholder document files; links stay inert until real files are supplied.
    $documentsByCategory = [
        'strategic-documents' => [
            ['title' => 'Malawi 2026 SDG Comprehensive Review Final Review.pdf', 'type' => 'pdf', 'url' => '#'],
            ['title' => 'Press Statement.jpg', 'type' => 'image', 'url' => '#'],
            ['title' => 'Malawi 2026 SDG Comprehensive Review Final Review.pdf', 'type' => 'pdf', 'url' => '#'],
            ['title' => 'Malawi 2026 SDG Comprehensive Review Final Review.pdf', 'type' => 'pdf', 'url' => '#'],
            ['title' => 'Malawi 2026 SDG Comprehensive Review Final Review.pdf', 'type' => 'pdf', 'url' => '#'],
            ['title' => 'Malawi 2026 SDG Comprehensive Review Final Review.pdf', 'type' => 'pdf', 'url' => '#'],
            ['title' => 'Malawi 2026 SDG Comprehensive Review Final Review.pdf', 'type' => 'pdf', 'url' => '#'],
            ['title' => 'Malawi Growth and Development Strategy III.pdf', 'type' => 'pdf', 'url' => '#'],
            ['title' => 'Malawi Vision 2063 Implementation Plan.pdf', 'type' => 'pdf', 'url' => '#'],
            ['title' => 'Public Finance Management Act 2022.pdf', 'type' => 'pdf', 'url' => '#'],
            ['title' => 'National Budget Framework Paper 2026-2027.pdf', 'type' => 'pdf', 'url' => '#'],
            ['title' => 'Medium Term Expenditure Framework 2026-2029.pdf', 'type' => 'pdf', 'url' => '#'],
            ['title' => 'Fiscal Policy Statement 2026.pdf', 'type' => 'pdf', 'url' => '#'],
            ['title' => 'Debt Sustainability Analysis 2025.pdf', 'type' => 'pdf', 'url' => '#'],
            ['title' => 'Aid Management Platform Report 2025.pdf', 'type' => 'pdf', 'url' => '#'],
        ],
    ];

    $documents = $documentsByCategory[$activeSlug] ?? [];

    $search = trim((string) request('q', ''));

    if ($search !== '') {
        $documents = array_values(array_filter($documents, function (array $document) use ($search): bool {
            return stripos($document['title'], $search) !== false;
        }));
    }

    $perPage = 7;
    $lastPage = max(1, (int) ceil(count($documents) / $perPage));
    $currentPage = min(max(1, (int) request('page', 1)), $lastPage);
    $documents = array_slice($documents, ($currentPage - 1) * $perPage, $perPage);

    $pagerQuery = array_filter([
        'category' => $activeSlug,
        'q' => $search !== '' ? $search : null,
    ], fn ($value) => $value !== null && $value !== '');

    // Placeholder stories mirrored from the design; they link to the News page for now.
    $newsItems = [
        [
            'title' => 'THE MINISTRY OF FINANCE, BUDGET DIVISION INTRODUCES AN ONLINE SYSTEM FOR MANAGING STRATEGIC ISSUES.',
            'variant' => 'overlay',
            'image' => 'images/content/large/2024-03/treasury.jpg',
            'overlay_title' => 'Budget Division',
            'overlay_label' => 'Ministry of Finance',
            'url' => route('news'),
            'attachment_label' => 'Download Manual',
            'attachment_url' => '#',
        ],
        [
            'title' => 'THE MINISTER OF FINANCE DELIVERING A SPEECH OF THE OFFICIAL LAUNCH OF THE 2024 MALAWI DEMOGRAPHIC & HEALTH SURVEY',
            'variant' => 'photo',
            'image' => 'images/content/large/2026-02/minister-japan-delegation.jpeg',
            'overlay_title' => null,
            'overlay_label' => null,
            'url' => route('news'),
            'attachment_label' => 'Download Speech',
            'attachment_url' => '#',
        ],
        [
            'title' => 'REQUEST FOR EXPRESSION OF INTEREST NLGFC',
            'variant' => 'graphic',
            'image' => null,
            'overlay_title' => null,
            'overlay_label' => null,
            'url' => route('news'),
            'attachment_label' => 'Download EOI',
            'attachment_url' => '#',
        ],
    ];
@endphp

@section('title', $activeName . ' | Ministry of Finance Economic Planning and Decentralization')

@section('content')
    {{-- Internal banner: full-width hero image with breadcrumb strip --}}
    <div id="banner" class="clearfix banner department-banner">
        <div id="banner-inside" class="clearfix banner-inside">
            <div class="banner-area">
                <div class="region region-banner">
                    <div class="block">
                        <div class="department-hero">
                            <img src="{{ asset('images/content/large/2024-03/treasury.jpg') }}" width="1920" height="300" alt="Resources" style="width:100%;height:300px;object-fit:cover;display:block;">
                        </div>
                    </div>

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
                                        <a href="{{ route('resources') }}"><span>Resources</span></a>
                                    </li>
                                    <li>
                                        <span class="breadcrumb-separator fa fa-angle-right"></span>
                                        <span>{{ $activeName }}</span>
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
        <div id="main-content" class="clearfix main-content white-region resources-main">
            <div class="container">
                <div class="row">
                    {{-- LEFT SIDEBAR: Resources category filter --}}
                    <aside class="col-md-3">
                        <div class="res-sidebar-card">
                            <h2 class="res-sidebar-title">Resources</h2>

                            <ul class="res-category-list">
                                @foreach ($categories as $slug => $name)
                                    <li class="{{ $activeSlug === $slug ? 'active' : '' }}">
                                        <a href="{{ route('resources', ['category' => $slug]) }}">{{ $name }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </aside>

                    {{-- CENTER COLUMN: Documents, search & pagination --}}
                    <section class="col-md-5">
                        <h1 class="res-col-heading">{{ $activeName }}</h1>

                        <form action="{{ route('resources') }}" method="GET" class="res-search-form">
                            @if ($activeSlug !== 'strategic-documents')
                                <input type="hidden" name="category" value="{{ $activeSlug }}">
                            @endif
                            <input
                                type="text"
                                name="q"
                                value="{{ $search }}"
                                class="res-search-input"
                                placeholder="Search for documents..."
                                aria-label="Search for documents"
                            >
                            <button type="submit" class="res-search-btn" aria-label="Search">
                                <i class="fa fa-search" aria-hidden="true"></i>
                            </button>
                        </form>

                        <ul class="res-doc-list">
                            @forelse ($documents as $document)
                                <li class="res-doc-item">
                                    <a href="{{ $document['url'] }}" target="_blank" rel="noopener" class="res-doc-link">
                                        @if ($document['type'] === 'image')
                                            <i class="fa fa-file-image-o res-doc-icon-img" aria-hidden="true"></i>
                                        @else
                                            <i class="fa fa-file-pdf-o res-doc-icon-pdf" aria-hidden="true"></i>
                                        @endif
                                        <span>{{ $document['title'] }}</span>
                                    </a>
                                    <a href="{{ $document['url'] }}" download class="res-doc-download" title="Download {{ $document['title'] }}">
                                        <i class="fa fa-download" aria-hidden="true"></i>
                                    </a>
                                </li>
                            @empty
                                <li class="res-doc-item res-doc-item--empty">
                                    <span class="res-doc-empty">No documents found matching your criteria.</span>
                                </li>
                            @endforelse
                        </ul>

                        @if ($lastPage > 1)
                            <nav class="res-pagination" aria-label="Document pagination">
                                @for ($page = 1; $page <= min($lastPage, 5); $page++)
                                    <a href="{{ route('resources', $pagerQuery + ['page' => $page]) }}"
                                       class="res-page-btn {{ $currentPage === $page ? 'active' : '' }}"
                                       @if ($currentPage === $page) aria-current="page" @endif>
                                        {{ $page }}
                                    </a>
                                @endfor

                                @if ($currentPage < $lastPage)
                                    <a href="{{ route('resources', $pagerQuery + ['page' => $currentPage + 1]) }}" class="res-page-btn res-page-btn--next">
                                        <span>Next</span>
                                        <i class="fa fa-step-forward" aria-hidden="true"></i>
                                    </a>
                                @endif
                            </nav>
                        @endif
                    </section>

                    {{-- RIGHT COLUMN: News & featured downloads --}}
                    <aside class="col-md-4 res-news-col">
                        <h2 class="res-col-heading">News</h2>

                        @foreach ($newsItems as $item)
                            <article class="res-news-card">
                                <a href="{{ $item['url'] }}" class="res-news-media res-news-media--{{ $item['variant'] }}">
                                    @if ($item['variant'] === 'overlay')
                                        <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}">
                                        <span class="res-news-overlay">
                                            <span class="res-news-overlay-title">{{ $item['overlay_title'] }}</span>
                                            <i class="fa fa-university res-news-overlay-icon" aria-hidden="true"></i>
                                            <span class="res-news-overlay-label">{{ $item['overlay_label'] }}</span>
                                        </span>
                                    @elseif ($item['variant'] === 'photo')
                                        <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}">
                                    @else
                                        <i class="fa fa-university res-news-graphic-icon" aria-hidden="true"></i>
                                    @endif
                                </a>

                                <p class="res-news-description">
                                    <a href="{{ $item['url'] }}">{{ $item['title'] }}</a>
                                </p>

                                <div class="res-news-actions">
                                    <a href="{{ $item['url'] }}" class="res-news-readmore">Read More &gt;</a>
                                    @if ($item['attachment_label'] && $item['attachment_url'])
                                        <a href="{{ $item['attachment_url'] }}" download class="res-news-download">
                                            <span>{{ $item['attachment_label'] }}</span>
                                            <i class="fa fa-download" aria-hidden="true"></i>
                                        </a>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </aside>
                </div>
            </div>
        </div>
    </div>
@endsection
