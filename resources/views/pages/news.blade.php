@extends('layouts.site')

@section('title', 'News | Ministry of Finance Economic Planning and Decentralization')

@section('content')
    @php
        // Hardcoded news feed copied from the live site; replaced by the CMS later.
        $news = [
            [
                'title' => 'GOVERNMENT OF MALAWI GETS K4.4 BILLION FOR LILONGWE ROAD REHABILITATION EQUIPMENT FROM GOVERNMENT AND PEOPLE OF JAPAN',
                'url' => 'https://finance.gov.mw/news',
                'image' => 'images/content/large/2026-10/japan-road-equipment-1.jpeg',
                'document_url' => null,
                'excerpt' => 'The Government of Japan has signed a financial agreement worth 400 million Japanese Yen, equivalent to US$2.7 million (K4.4 billion), with the...',
                'author' => 'dbadmin',
                'published_at' => '2026-10-30',
            ],
            [
                'title' => 'Government welcomes €143 Million EU investment package',
                'url' => 'https://finance.gov.mw/news/government-welcomes-eu143-million-eu-investment-package',
                'image' => 'images/content/large/2026-08/eu-investment.jpg',
                'document_url' => null,
                'excerpt' => 'Government has welcomed the European Union\'s 2026 Annual Action Plan, which will provide a €143 million investment package to support Malawi\'s...',
                'author' => 'dbadmin',
                'published_at' => '2026-08-28',
            ],
            [
                'title' => 'REQUEST FOR EXPRESSIONS OF INTEREST NLGFC',
                'url' => 'https://finance.gov.mw/index.php/news/request-expressions-interest-nlgfc',
                'image' => null,
                'document_url' => 'https://finance.gov.mw/documents/uploads/2026-08/REoI__NLGFC_GESD_2_0-all_Vacancies%20_0.pdf',
                'excerpt' => null,
                'author' => null,
                'published_at' => '2026-08-01',
            ],
            [
                'title' => 'GOVERNANCE TO ENABLE SERVICE DELIVERY GESD 2 P508024 ESCP for Negotiation',
                'url' => 'https://finance.gov.mw/news/governance-enable-service-delivery-gesd-2-p508024-escp-negotiation',
                'image' => null,
                'document_url' => 'https://finance.gov.mw/documents/uploads/2026-03/GOVERNANCE%20TO%20ENABLE%20SERVICE%20DELIVERY%20GESD%202%20P508024%20ESCP%20for%20Negotiation-3.pdf',
                'excerpt' => 'Disclosure of Environmental Social Safeguards Documents for GESD 2.0 Project (P508024) The Government of Malawi intends to continue its commitment to enhancing institutional performance at the local level...',
                'author' => 'dbadmin',
                'published_at' => '2026-03-11',
            ],
            [
                'title' => 'Minister of Finance Economic, Planning and Decentralization Engages Japanese Government Delegation to Strengthen Bilateral Cooperation at Capital Hill',
                'url' => 'https://finance.gov.mw/news/minister-finance-economic-planning-and-decentralization-engages-japanese-government-delegation',
                'image' => 'images/content/large/2026-02/minister-japan-delegation.jpeg',
                'document_url' => null,
                'excerpt' => 'Lilongwe, February 11, 2026 Minister of Finance, Economic Planning and Decentralisation, Honourable Joseph Mathyola Mwanamvekha, on Wednesday met a Japanese Government delegation at Capital Hill in Lilongwe to...',
                'author' => 'KKaipa',
                'published_at' => '2026-02-11',
            ],
            [
                'title' => 'Malawi Macadamia Association and Minister of Finance, Economic Planning and Decentralization talks',
                'url' => 'https://finance.gov.mw/news/malawi-macadamia-association-and-minister-finance-economic-planning-and-decentralization-talks',
                'image' => 'images/content/large/2026-02/macadamia-talks.jpg',
                'document_url' => null,
                'excerpt' => 'Malawi Macadamia Association (MMA) holds talks with the Minister of Finance, Economic Planning and Decentralization. Malawi Macadamia Association (MMA) led by the Chairperson Mr. Dimitri Giannakis on Tuesday...',
                'author' => null,
                'published_at' => '2026-02-10',
            ],
            [
                'title' => 'British High Commissioner to Malawi Pays Courtesy Call to Minister of Finance, Economic Planning and Decentralization',
                'url' => 'https://finance.gov.mw/news/british-high-commissioner-malawi-pays-courtesy-call-minister-finance-economic-planning-and',
                'image' => 'images/content/large/2026-02/british-high-commissioner.jpg',
                'document_url' => null,
                'excerpt' => 'The British High Commissioner to Malawi, Ms. Leigh Kathryn Stubblefield, paid a courtesy call to Minister of Finance, Hon. Joseph Mathyola Mwanamvekha MP, at Capital Hill in Lilongwe yesterday , 4th,Feb,2026...',
                'author' => null,
                'published_at' => '2026-02-05',
            ],
            [
                'title' => 'Minister of Finance, Economic Planning and Decentralization holds Bilateral Talks with the Deputy Prime Minister of the Grand Duchy of Luxembourg',
                'url' => 'https://finance.gov.mw/news/minister-finance-economic-planning-and-decentralization-holds-bilateral-talks-deputy-prime',
                'image' => 'images/content/large/2026-02/luxembourg-talks.jpg',
                'document_url' => null,
                'excerpt' => 'Minister of Finance, Economic Planning and Decentralisation, Joseph Mathyola Mwanamvekha, on Tuesday held bilateral talks with Deputy Prime Minister of the Grand Duchy of Luxembourg, Xavier Bettel at Capital...',
                'author' => null,
                'published_at' => '2026-02-03',
            ],
            [
                'title' => 'The Minister of Finance delivering a speech of the official launch of the 2024 Malawi Demographic and Health Survey Main Report at BICC',
                'url' => 'https://finance.gov.mw/news/minister-finance-delivering-speech-official-launch-2024-malawi-demographic-and-health-survey',
                'image' => 'images/content/large/2026-02/mdhs-launch.jpg',
                'document_url' => null,
                'excerpt' => 'Minister of Finance, Economic Planning and Decentralisation, Joseph Mwanamvekha, has pledged government\'s commitment on strengthening health issuesciting such investments are aligned with national development...',
                'author' => null,
                'published_at' => '2026-02-03',
            ],
            [
                'title' => 'The Minister of Finance Economic Planning and Decentralization and African Development Bank Signing Ceremony',
                'url' => 'https://finance.gov.mw/news/minister-finance-economic-planning-and-decentralization-and-african-development-bank-signing',
                'image' => 'images/content/large/2026-01/afdb-signing.jpg',
                'document_url' => null,
                'excerpt' => 'The Minister of Finance Economic Planning and Decentralization, Hon. Joseph Mwanamvekha shakes hands with the African Development Bank, Country Manager Mr Macmillan Anyanwu. The Ministry received the amount of...',
                'author' => null,
                'published_at' => '2026-01-28',
            ],
            [
                'title' => 'Joint Press Statement Malawi-German Negotiations 2025 Entwurf',
                'url' => 'https://finance.gov.mw/news/joint-press-statement-malawi-german-negotiations-2025-entwurf',
                'image' => 'images/content/large/2025-12/joint-press-germany.jpg',
                'document_url' => null,
                'excerpt' => 'The Federal Republic of Germany and the Government of the Republic of Malawi have successfully concluded intergovernmental negotiations which took place on the 2nd and 3rd of December 2025 in Bonn, Germany....',
                'author' => null,
                'published_at' => '2025-12-03',
            ],
            [
                'title' => 'Official Handover - Office of the Secretary to the Treasury',
                'url' => 'https://finance.gov.mw/news/official-handover-office-secretary-treasury',
                'image' => 'images/content/large/2025-10/st-handover.jpg',
                'document_url' => null,
                'excerpt' => 'A new chapter begins at the Ministry of Finance as the official handover between the outgoing Secretary to the Treasury, Heatherwick Njati, and the incoming Secretary, D.r Cliff Chiunda, took place on...',
                'author' => null,
                'published_at' => '2025-10-22',
            ],
            [
                'title' => 'Treasury backs move to boost RBM capital',
                'url' => 'https://finance.gov.mw/news/treasury-backs-move-boost-rbm-capital',
                'image' => 'images/content/large/2024-03/rbm-capital.jpg',
                'document_url' => null,
                'excerpt' => 'The Ministry of Finance and Economic Affairs has justified proposals to recapitalise the Reserve Bank of Malawi (RBM), saying the central bank also loses money when conducting open market operations. The issue...',
                'author' => null,
                'published_at' => '2024-03-07',
            ],
            [
                'title' => 'Government to recruit 5,000 health workers in 2024-2025 fiscal year',
                'url' => 'https://finance.gov.mw/news/government-recruit-5000-health-workers-2024-2025-fiscal-year',
                'image' => 'images/content/large/2024-03/health-workers.jpg',
                'document_url' => null,
                'excerpt' => 'The Minister of Finance and Economic Affairs, Simplex Chithyola Banda, has disclosed that the government will recruit 5,000 health workers in the 2024-2025 fiscal year. Banda made the revelation when he...',
                'author' => null,
                'published_at' => '2024-02-23',
            ],
            [
                'title' => 'EU hails Malawi for the just released budget, says it gives hope to Malawians',
                'url' => 'https://finance.gov.mw/news/eu-hails-malawi-just-released-budget-says-it-gives-hope-malawians',
                'image' => 'images/content/large/2024-03/eu-ambassador.jpg',
                'document_url' => null,
                'excerpt' => 'The European Union (EU) Ambassador to Malawi Runehas Skinnebach commended the Malawi Government for the 2024 to 2025 describing it as a budget full of hope. Speaking in an interview Skinnebach said while the...',
                'author' => null,
                'published_at' => '2024-02-23',
            ],
            [
                'title' => 'World Bank impressed with Malawi government economic strides',
                'url' => 'https://finance.gov.mw/news/world-bank-impressed-malawi-government-economic-strides',
                'image' => 'images/content/large/2024-03/world-bank-malawi.jpg',
                'document_url' => null,
                'excerpt' => 'The World Bank says Malawi has achieved incredible economic results in the last three months despite concerns on macroeconomic stability and expenditure-side controls. Speaking during a meeting with Minister...',
                'author' => null,
                'published_at' => '2024-02-03',
            ],
            [
                'title' => 'Malawi economy to grow by 3.2%, says Finance Minister',
                'url' => 'https://finance.gov.mw/news/malawi-economy-grow-32-says-finance-minister',
                'image' => 'images/content/large/2024-03/economy-growth.jpg',
                'document_url' => null,
                'excerpt' => 'Finance Minister Simplex Chithyola Banda is predicting that the countrys economy will grow by 3.2 percent this year. Chithyola Banda said this today (Tuesday) in Mzuzu during pre-budget consultations meeting....',
                'author' => null,
                'published_at' => '2024-01-16',
            ],
            [
                'title' => 'Finance minister upbeat on MRA tax collection',
                'url' => 'https://finance.gov.mw/news/finance-minister-upbeat-mra-tax-collection',
                'image' => 'images/content/large/2024-03/mra-tax.jpg',
                'document_url' => null,
                'excerpt' => 'Minister of Finance and Economic Affairs Simplex Chithyola Banda has expressed optimism that Malawi Revenue Authority (MRA) has the capacity to triple its revenue collections if necessary reforms are...',
                'author' => null,
                'published_at' => '2023-10-25',
            ],
        ];

        $perPage = 8;
        $pages = max(1, (int) ceil(count($news) / $perPage));
        $page = min(max(1, (int) request()->query('page', 1)), $pages);
        $articles = array_slice($news, ($page - 1) * $perPage, $perPage);
    @endphp

    <div id="banner" class="clearfix banner department-banner">
        <div id="banner-inside" class="clearfix banner-inside">
            <div class="banner-area">
                <div class="region region-banner">
                    <div class="block">
                        <div class="department-hero">
                            <img src="{{ asset('images/content/2024-03/ministry-headquarters.jpg') }}" width="1920" height="300" alt="Ministry Headquarters" style="width:100%;height:300px;object-fit:cover;display:block;">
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
                                        <span>News</span>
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
                    <section class="col-md-12">
                        <div id="main" class="clearfix main main-area fade in">
                            <div class="region region-content">
                                <div id="block-startupgrowth-page-title" class="block block-core block-page-title-block">
                                    <div class="content">
                                        <h1 class="title page-title">News</h1>
                                    </div>
                                </div>

                                <div id="block-startupgrowth-content" class="block block-system block-system-main-block">
                                    <div class="content">
                                        <div class="news-grid">
                                            @foreach ($articles as $article)
                                                <article class="news-card">
                                                    <a class="news-card-link" href="{{ $article['url'] }}" target="_blank" rel="noopener">
                                                        <div class="news-card-media">
                                                            @if (!empty($article['image']))
                                                                <img src="{{ asset($article['image']) }}" alt="{{ $article['title'] }}" width="750" height="500" loading="lazy">
                                                            @elseif (!empty($article['document_url']))
                                                                <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                                                            @else
                                                                <i class="fa fa-newspaper-o" aria-hidden="true"></i>
                                                            @endif
                                                        </div>
                                                        <div class="news-card-body">
                                                            <h2 class="news-card-title">{{ $article['title'] }}</h2>
                                                            <p class="news-card-meta">
                                                                @if (!empty($article['author'])){{ $article['author'] }} | @endif{{ date('d M Y', strtotime($article['published_at'])) }}
                                                            </p>
                                                            @if (!empty($article['excerpt']))
                                                                <p class="news-card-excerpt">{{ $article['excerpt'] }}</p>
                                                            @endif
                                                        </div>
                                                    </a>
                                                </article>
                                            @endforeach
                                        </div>

                                        @if ($pages > 1)
                                            <nav class="news-pagination" aria-label="Pagination">
                                                @if ($page > 1)
                                                    <a class="news-pagination-item" href="{{ route('news', ['page' => $page - 1]) }}">&laquo; Prev</a>
                                                @endif

                                                @for ($i = 1; $i <= $pages; $i++)
                                                    @if ($i === $page)
                                                        <span class="news-pagination-item is-active" aria-current="page">{{ $i }}</span>
                                                    @else
                                                        <a class="news-pagination-item" href="{{ route('news', ['page' => $i]) }}">{{ $i }}</a>
                                                    @endif
                                                @endfor

                                                @if ($page < $pages)
                                                    <a class="news-pagination-item" href="{{ route('news', ['page' => $page + 1]) }}">Next &raquo;</a>
                                                @endif
                                            </nav>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
@endsection
