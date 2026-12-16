@extends('layouts.site')

@php
    // Hardcoded resources content; shaped like rows a Filament-managed "resources"
    // table will provide later (category, published_at, file type, storage path).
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

    // Placeholder files; links stay inert until real files are supplied.
    // Keep this as a flat, table-shaped list so the CMS swap is a query change.
    $documents = [
        ['title' => 'Malawi 2026 SDG Comprehensive Review Final Review.pdf', 'category' => 'strategic-documents', 'type' => 'pdf', 'published_at' => '2026-10-15', 'url' => '#'],
        ['title' => 'National Budget Framework Paper 2026-2027.pdf', 'category' => 'strategic-documents', 'type' => 'pdf', 'published_at' => '2026-05-20', 'url' => '#'],
        ['title' => 'Medium Term Expenditure Framework 2026-2029.pdf', 'category' => 'strategic-documents', 'type' => 'pdf', 'published_at' => '2026-04-10', 'url' => '#'],
        ['title' => 'Fiscal Policy Statement 2026.pdf', 'category' => 'strategic-documents', 'type' => 'pdf', 'published_at' => '2026-02-28', 'url' => '#'],
        ['title' => 'Debt Sustainability Analysis 2025.pdf', 'category' => 'strategic-documents', 'type' => 'pdf', 'published_at' => '2025-11-14', 'url' => '#'],
        ['title' => 'Aid Management Platform Report 2025.pdf', 'category' => 'strategic-documents', 'type' => 'pdf', 'published_at' => '2025-08-05', 'url' => '#'],
        ['title' => 'Public Finance Management Strategy 2023-2028.pdf', 'category' => 'strategic-documents', 'type' => 'pdf', 'published_at' => '2024-03-18', 'url' => '#'],
        ['title' => 'Malawi Growth and Development Strategy III.pdf', 'category' => 'strategic-documents', 'type' => 'pdf', 'published_at' => '2023-06-01', 'url' => '#'],
        ['title' => 'Malawi Vision 2063 Implementation Plan.pdf', 'category' => 'strategic-documents', 'type' => 'pdf', 'published_at' => '2021-01-19', 'url' => '#'],
        ['title' => 'Press Statement.jpg', 'category' => 'strategic-documents', 'type' => 'image', 'published_at' => '2024-07-09', 'url' => '#'],
    ];

    $yearOf = static function (array $document): string {
        $publishedAt = (string) ($document['published_at'] ?? '');

        return $publishedAt !== '' ? substr($publishedAt, 0, 4) : '';
    };

    $documents = array_values(array_filter($documents, static function (array $document) use ($activeSlug): bool {
        return ($document['category'] ?? '') === $activeSlug;
    }));

    $years = collect($documents)
        ->map(fn (array $document): string => $yearOf($document))
        ->filter()
        ->countBy()
        ->sortKeysDesc()
        ->all();

    $activeYear = (string) request('year', '');

    if ($activeYear !== '' && ! array_key_exists($activeYear, $years)) {
        $activeYear = '';
    }

    if ($activeYear !== '') {
        $documents = array_values(array_filter($documents, static function (array $document) use ($activeYear, $yearOf): bool {
            return $yearOf($document) === $activeYear;
        }));
    }

    $search = trim((string) request('q', ''));

    if ($search !== '') {
        $documents = array_values(array_filter($documents, static function (array $document) use ($search): bool {
            return stripos($document['title'], $search) !== false;
        }));
    }

    $perPage = 7;
    $filteredTotal = count($documents);
    $lastPage = max(1, (int) ceil($filteredTotal / $perPage));
    $currentPage = min(max(1, (int) request('page', 1)), $lastPage);
    $documents = array_slice($documents, ($currentPage - 1) * $perPage, $perPage);

    $baseQuery = array_filter([
        'category' => $activeSlug,
        'year' => $activeYear !== '' ? $activeYear : null,
        'q' => $search !== '' ? $search : null,
    ], static fn ($value) => $value !== null && $value !== '');

    $pagerQuery = $baseQuery;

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

                            @if (count($years) > 0)
                                <div class="res-year-filter">
                                    <h3 class="res-year-filter-title">Filter by year</h3>
                                    <div class="res-year-chips" aria-label="Filter by year">
                                        <a
                                            href="{{ route('resources', array_filter(['category' => $activeSlug, 'q' => $search !== '' ? $search : null])) }}"
                                            class="res-year-chip {{ $activeYear === '' ? 'active' : '' }}"
                                            @if ($activeYear === '') aria-current="true" @endif
                                        >
                                            <span>All</span>
                                        </a>
                                        @foreach ($years as $year => $count)
                                            <a
                                                href="{{ route('resources', array_filter(['category' => $activeSlug, 'year' => $year, 'q' => $search !== '' ? $search : null])) }}"
                                                class="res-year-chip {{ $activeYear === (string) $year ? 'active' : '' }}"
                                                @if ($activeYear === (string) $year) aria-current="true" @endif
                                            >
                                                <span>{{ $year }}</span>
                                                <span class="res-year-chip-count">{{ $count }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </aside>

                    {{-- CENTER COLUMN: Documents, search & pagination --}}
                    <section class="col-md-5">
                        <h1 class="res-col-heading">{{ $activeName }}</h1>

                        <form action="{{ route('resources') }}" method="GET" class="res-search-form">
                            @if ($activeSlug !== 'strategic-documents')
                                <input type="hidden" name="category" value="{{ $activeSlug }}">
                            @endif
                            @if ($activeYear !== '')
                                <input type="hidden" name="year" value="{{ $activeYear }}">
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

                        @if (count($years) > 0)
                            <p class="res-results-summary">
                                Showing {{ count($documents) }} of {{ $filteredTotal }} document{{ $filteredTotal === 1 ? '' : 's' }}
                                @if ($activeYear !== '')
                                    in {{ $activeYear }}
                                @endif
                                @if ($search !== '')
                                    matching "{{ $search }}"
                                @endif
                            </p>
                        @endif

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
