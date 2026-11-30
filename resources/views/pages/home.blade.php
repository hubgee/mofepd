@extends('layouts.site')

@section('title', 'Ministry of Finance Economic Planning and Decentralization')

@section('content')
    @php
        $slides = [
            ['title' => 'Malawi Parliament', 'alt' => 'Malawi Parliament', 'image' => asset('images/content/2024-03/malawi-parliament.png'), 'description' => 'Malawi Parliament is the supreme legislative body in Malawi', 'url' => route('resources')],
            ['title' => 'Malawi Economy', 'alt' => 'Malawi maize production', 'image' => asset('images/content/2024-03/malawi-maize.jpg'), 'description' => "Malawi's economy largely depends on agriculture which accounts for 1⁄3 of the country's GDP and 80% of export revenue", 'url' => route('resources')],
            ['title' => 'Ministry Headquarters', 'alt' => 'Ministry Headquarters', 'image' => asset('images/content/2024-03/ministry-headquarters.jpg'), 'description' => 'Located at Capital Hill, the Ministry Headquarters provides leadership for the whole Ministry', 'url' => route('about')],
        ];

        $latestResources = [
            ['title' => 'Malawi 2026 SDG Comprehensive Review Final.pdf', 'size' => '3.89 MB', 'url' => 'https://finance.gov.mw/documents/uploads/2026-10/Malawi%202026%20SDG%20Comprehensive%20Review%20Final.pdf'],
            ['title' => 'Press Statement.jpg', 'size' => '177.88 KB', 'url' => 'https://finance.gov.mw/documents/uploads/2026-09/Press%20Statement.jpg'],
            ['title' => 'PFM (Cash mgt_PPP_IFMIS, TSA) Regulations 2023', 'size' => '276.81 KB', 'url' => 'https://finance.gov.mw/documents/uploads/2026-08/PFM%20%28Cash%20mgt_PPP_IFMIS%2C%20TSA%29%20Regulations%202023.pdf'],
            ['title' => 'National Budget Regulations.', 'size' => '2.06 MB', 'url' => 'https://finance.gov.mw/documents/uploads/2026-08/National%20Budget%20Regulations.pdf'],
            ['title' => 'PFM(TR_1)', 'size' => '84.17 KB', 'url' => 'https://finance.gov.mw/documents/uploads/2026-08/PFM%28TR_1%29.PDF'],
        ];

        $departments = [
            ['name' => 'Treasury', 'url' => route('departments.treasury'), 'image' => asset('images/content/large/2024-03/treasury.jpg'), 'body' => '<p>Treasury comprises five divisions namely Economic Affairs, Revenue Policy, Debt &amp; Aid, Administration and Budget:</p><ol><li>…</li></ol>'],
            ['name' => 'Economic Planning and Decentralization', 'url' => route('departments.economic-planning-and-decentralization'), 'image' => asset('images/content/large/2024-03/economic-planning.jpg'), 'body' => '<p><strong>Monitoring and Evaluation</strong><br>The Monitoring and Evaluation Division is mandated to monitor and evaluate projects and…</p>'],
            ['name' => 'Accountant General', 'url' => route('departments.accountant-general'), 'image' => asset('images/content/large/2024-03/accountant-general.jpg'), 'body' => '<p><strong>Core Values</strong></p><ul><li>Excellent customer care</li><li>Efficiency and Effectiveness</li><li>Team work</li><li>…</li></ul>'],
            ['name' => 'National Statistical Office', 'url' => route('departments.national-statistical-office'), 'image' => asset('images/content/large/2024-03/national-statistical-office.jpg'), 'body' => '<p>The <a href="http://www.nsomalawi.mw" target="_blank" rel="noopener">National Statistical Office</a> operates under the Statistics Act of 2013 as the main…</p>'],
        ];

        $relatedSystems = [
            ['id' => 648, 'name' => 'Public Enterprises and Government Investment Unit', 'description' => 'Public Enterprises and Government Investment Unit is there to provide financial oversight to public enterprises and other government investments in Malawi through monitoring the performance of public enterprises'],
            ['id' => 651, 'name' => 'Public Sector Investment Program', 'description' => 'The Public Sector Investment Program (PSIP) is a multifunctional management device that translates development strategies and plans into implementation through approval of development projects for execution in the national budget'],
            ['id' => 649, 'name' => 'Aid Management Platform', 'description' => 'The Aid Management Platform is an online tool used for the monitoring and disbursement of donor funds'],
            ['id' => 650, 'name' => 'Integrated Financial Management Information System', 'description' => 'The main purpose of implementing IFMIS is to improve financial management in Government'],
        ];

        $news = [
            [
                'title' => 'GOVERNMENT OF MALAWI GETS K4.4 BILLION FOR LILONGWE ROAD REHABILITATION EQUIPMENT FROM GOVERNMENT AND PEOPLE OF JAPAN',
                'url' => route('news'),
                'image' => asset('images/content/large/2026-10/japan-road-equipment-1.jpeg'),
                'meta' => 'dbadmin | 30 Oct 2026<br>0 comments',
                'body' => 'The Government of Japan has signed a financial agreement worth 400 million Japanese Yen, equivalent to US$2.7 million (K4.4 billion), with the…',
            ],
            [
                'title' => 'Government welcomes €143 Million EU investment package',
                'url' => route('news'),
                'image' => asset('images/content/large/2026-08/eu-investment.jpg'),
                'meta' => 'dbadmin | 28 Aug 2026<br>0 comments',
                'body' => 'Government has welcomed the European Union’s 2026 Annual Action Plan, which will provide a €143 million investment package to support Malawi’s…',
            ],
            [
                'title' => 'GOVERNANCE TO ENABLE SERVICE DELIVERY GESD 2 P508024 ESCP for Negotiation',
                'url' => route('news'),
                'image' => asset('images/content/large/2024-03/economic-planning.jpg'),
                'meta' => 'dbadmin | 11 Mar 2026<br>0 comments',
                'body' => 'Disclosure of Environmental Social Safeguards Documents for GESD 2.0 Project (P508024)<br>The Government of Malawi intends to continue its…',
            ],
            [
                'title' => 'Minister of Finance Economic, Planning and Decentralization Engages Japanese Government Delegation to Strengthen Bilateral Cooperation at Capital Hill',
                'url' => route('news'),
                'image' => asset('images/content/large/2026-02/minister-japan-delegation.jpeg'),
                'meta' => 'KKaipa | 11 Feb 2026<br>0 comments',
                'body' => 'Lilongwe, February 11, 2026<br>Minister of Finance, Economic Planning and Decentralization, Honourable Joseph Mathyola Mwanamvekha, on…',
            ],
        ];

        $partners = [
            ['name' => 'World Bank Logo', 'url' => 'https://www.worldbank.org/en/country/malawi', 'image' => asset('images/content/2024-03/world-bank.png')],
            ['name' => 'European Union Logo', 'url' => 'https://www.eeas.europa.eu/delegations/malawi_en', 'image' => asset('images/content/2024-03/european-union.png')],
            ['name' => 'IMF Logo', 'url' => 'https://www.imf.org/en/Countries/MWI', 'image' => asset('images/content/2025-02/imf.png')],
            ['name' => 'African Development Bank Logo', 'url' => 'https://www.afdb.org/en/countries/southern-africa/malawi', 'image' => asset('images/content/2024-03/adb.png')],
            ['name' => 'JICA Logo', 'url' => 'https://www.jica.go.jp/english/overseas/malawi/office/index.html', 'image' => asset('images/content/2024-03/jica.png')],
            ['name' => "Norwegian People's Aid Logo", 'url' => 'https://www.npaid.org', 'image' => asset('images/content/2024-03/npa.jpg')],
            ['name' => 'USAID Logo', 'url' => 'https://www.usaid.gov/malawi', 'image' => asset('images/content/2024-03/usaid.png')],
            ['name' => 'UNDP Logo', 'url' => 'https://www.mw.undp.org', 'image' => asset('images/content/2024-03/undp.png')],
            ['name' => 'UNICEF Logo', 'url' => 'https://www.unicef.org/malawi', 'image' => asset('images/content/2024-03/unicef.jpg')],
            ['name' => 'GIZ Logo', 'url' => 'https://www.giz.de/en/worldwide/341.html', 'image' => asset('images/content/2024-03/giz.png')],
        ];
    @endphp

    <x-slideshow :slides="$slides" />

    <div id="page-start" class="clearfix"></div>

    <div id="page" class="clearfix page">
        <div id="main-content" class="clearfix main-content white-region">
            <div class="container">
                <div class="row">
                    <section class="col-md-6 col-md-push-3">
                        <div id="main" class="clearfix main main-area fade in">
                            <div class="region region-content">
                                <div id="site-content" class="block block-system block-system-main-block">
                                    <div class="content">
                                        <article about="/home" class="node node--type-page node--view-mode-full clearfix">
                                            <div class="node--content-container">
                                                <div class="node--content clearfix">
                                                    <header></header>
                                                    <div class="node__links">
                                                        <ul class="links inline"><li class="statistics-counter">33712 views</li></ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                </div>

                                <div id="block-introduction" class="block block-block-content">
                                    <div class="content">
                                        <div class="clearfix text-formatted field field--name-body field--type-text-with-summary field--label-hidden field__item">
                                            <p>The Ministry of Finance Economic Planning and Decentralization (MoFEPD) has the mandate to formulate economic and fiscal policies that seek to manage <a href="https://www.malawi.gov.mw" target="_blank" rel="noopener">Government of Malawi</a> financial and material resources and provide strategic guidance on economic and development planning based on accurate and reliable statistics for attainment of socio-economic development</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <aside class="col-md-3 col-md-pull-6">
                        <section id="sidebar-first" class="sidebar sidebar-first clearfix fade in">
                            <div class="region region-sidebar-first">
                                <div class="views-element-container block block-views" id="block-views-block-minister-block-1">
                                    <div class="content">
                                        <div class="view view-minister view-id-minister view-display-id-block_1">
                                            <div class="view-content">
                                                <div class="col-md-12 col-sm-12 col-xsm-12 views-row">
                                                    <div class="views-field views-field-field-mt-banner-image-1">
                                                        <div class="field-content">
                                                            <a href="{{ route('about') }}#leadership" hreflang="en">
                                                                <img src="{{ asset('images/content/large-portrait/2025-10/minister-joseph-mwanamvekha.jpeg') }}" width="450" height="400" alt="Hon. Joseph Mwanamvekha" title="Minister of Finance, Economic Planning and Decentralization" class="image-style-large-portrait">
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <div class="views-field views-field-nothing">
                                                        <span class="field-content"><a href="{{ route('about') }}#leadership" hreflang="en">Hon. Joseph Mwanamvekha</a><br>Minister of Finance Economic Planning and Decentralization</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </aside>

                    <aside class="col-md-3">
                        <section id="sidebar-second" class="sidebar sidebar-second clearfix fade in">
                            <div class="region region-sidebar-second">
                                <div class="views-element-container block block-views" id="block-views-block-resources-latest-block-1">
                                    <h2 class="title">Latest Resources</h2>
                                    <div class="content">
                                        <div class="view view-resources-latest view-id-resources_latest view-display-id-block_1">
                                            <div class="view-content">
                                                @foreach ($latestResources as $resource)
                                                    <div class="downloadable-documents views-row">
                                                        <div class="views-field views-field-field-mt-document">
                                                            <div class="field-content">
                                                                <table>
                                                                    <thead><tr><th>Attachment</th><th>Size</th></tr></thead>
                                                                    <tbody>
                                                                        <tr class="odd">
                                                                            <td><span class="file file--mime-application-pdf file--application-pdf"><a href="{{ $resource['url'] }}" target="_blank" rel="noopener">{{ $resource['title'] }}</a></span></td>
                                                                            <td>{{ $resource['size'] }}</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </aside>
                </div>
            </div>
        </div>

        <div id="highlighted" class="clearfix highlighted colored-region">
            <div class="container">
                <div id="highlighted-inside" class="clearfix highlighted-inside fade in">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="highlighted-area">
                                <div class="region region-highlighted">
                                    <div class="views-element-container block block-views" id="block-views-block-departments-block-1">
                                        <h2 class="title">Departments</h2>
                                        <div class="content">
                                            <div class="row view-promoted-items view view-departments view-id-departments view-display-id-block_1">
                                                <div class="view-content">
                                                    @foreach ($departments as $department)
                                                        <div class="col-md-3 col-sm-6 col-xsm-12 views-row">
                                                            <div class="views-field views-field-field-mt-banner-image">
                                                                <div class="field-content"><a href="{{ $department['url'] }}" hreflang="en"><img src="{{ $department['image'] }}" width="750" height="500" alt="{{ $department['name'] }}" class="image-style-large"></a></div>
                                                            </div>
                                                            <div class="views-field views-field-title"><span class="field-content"><a href="{{ $department['url'] }}" hreflang="en">{{ $department['name'] }}</a></span></div>
                                                            <div class="views-field views-field-body"><div class="field-content">{!! $department['body'] !!}</div></div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="highlighted-bottom" class="clearfix highlighted-bottom colored-region black">
            <div id="highlighted-bottom-transparent-bg" class="highlighted-bottom-transparent-bg"></div>
            <div class="container">
                <div id="highlighted-bottom-inside" class="clearfix highlighted-bottom-inside fade in">
                    <div class="row">
                        <div class="col-md-8">
                            <div id="highlighted-bottom-first" class="highlighted-bottom-first">
                                <div class="highlighted-bottom-area clearfix">
                                    <div class="region region-highlighted-bottom-first">
                                        <div class="views-element-container block block-views" id="block-views-block-related-systems-block-1" x-data="{ open: null }">
                                            <h2 class="title">Related Systems</h2>
                                            <div class="content">
                                                <div class="row view-promoted-items view view-related-systems view-id-related_systems view-display-id-block_1">
                                                    <div class="view-content">
                                                        @foreach ($relatedSystems as $system)
                                                            <div class="col-md-12 col-sm-12 col-xsm-12 views-row">
                                                                <div class="views-field views-field-nothing">
                                                                    <span class="field-content">
                                                                        <h2 class="views-field views-field-title related-system-title"
                                                                            @click="open === {{ $system['id'] }} ? open = null : open = {{ $system['id'] }}">{{ $system['name'] }}</h2>
                                                                    </span>
                                                                </div>
                                                                <div class="views-field views-field-nothing-1">
                                                                    <span class="field-content">
                                                                        <div id="related-system-details-{{ $system['id'] }}" class="collapse related-system-details" x-show="open === {{ $system['id'] }}" style="display: none;">
                                                                            <p>{{ $system['description'] }}</p>
                                                                        </div>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                    <div class="more-link"><a href="{{ route('systems') }}">More Related Systems</a></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div id="highlighted-bottom-second" class="highlighted-bottom-second">
                                <div class="highlighted-bottom-area clearfix">
                                    <div class="region region-highlighted-bottom-second">
                                        <div id="block-faqintro" class="block block-block-content">
                                            <h2 class="title">Frequently Asked Questions</h2>
                                            <div class="content">
                                                <div class="clearfix text-formatted field field--name-body field--type-text-with-summary field--label-hidden field__item">
                                                    <p>Want to know more?<br>Visit the <a href="{{ route('faqs') }}">FAQ section</a></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="featured-top" class="clearfix featured-top white-region">
            <div class="container">
                <div id="featured-top-inside" class="clearfix featured-top-inside fade in">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="featured-top-area">
                                <div class="region region-featured-top">
                                    <div class="views-element-container block block-views" id="block-views-block-news-block-1-2">
                                        <h2 class="title">News Highlights</h2>
                                        <div class="content">
                                            <div class="view view-news">
                                                <div class="view-content">
                                                    @foreach ($news as $article)
                                                        <div class="col-md-3 col-sm-6 col-xsm-12 views-row">
                                                            <span class="views-field views-field-field-image">
                                                                <span class="field-content">
                                                                    <a class="overlayed image-popup" href="{{ $article['url'] }}">
                                                                        <img src="{{ $article['image'] }}" width="750" height="500" alt="{{ $article['title'] }}" class="image-style-large">
                                                                    </a>
                                                                </span>
                                                            </span>
                                                            <div class="news-card-content">
                                                                <span class="views-field views-field-title"><span class="field-content"><a href="{{ $article['url'] }}" hreflang="en">{{ $article['title'] }}</a></span></span>
                                                                <div class="views-field views-field-nothing"><span class="field-content">{!! $article['meta'] !!}</span></div>
                                                                <span class="views-field views-field-body"><span class="field-content"><p>{!! $article['body'] !!}</p></span></span>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <div class="more-link"><a href="{{ route('news') }}">More News</a></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="featured" class="clearfix featured white-region">
            <div class="container">
                <div id="featured-inside" class="clearfix featured-inside fade in">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="featured-area">
                                <div class="region region-featured">
                                    <div class="views-element-container block block-views" id="block-views-block-partners-block-1">
                                        <h2 class="title">Partners</h2>
                                        <div class="content">
<div class="partners-strip-wrap">
    <div class="partners-strip" id="partnersStrip">
        @foreach ($partners as $partner)
            <div><a href="{{ $partner['url'] }}" target="_blank" rel="noopener"><img src="{{ $partner['image'] }}" alt="{{ $partner['name'] }}"></a></div>
        @endforeach
    </div>
    <div class="partners-dots" id="partnersDots"></div>
</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<script>
(function () {
    var strip = document.getElementById('partnersStrip');
    var dots = document.getElementById('partnersDots');
    if (!strip || !dots) return;
    function buildDots() {
        dots.innerHTML = '';
        var items = strip.children.length;
        var perView = Math.max(1, Math.floor(strip.clientWidth / 200));
        var pages = Math.ceil(items / perView);
        for (var i = 0; i < pages; i++) {
            var b = document.createElement('button');
            b.className = 'dot' + (i === 0 ? ' active' : '');
            b.type = 'button';
            b.addEventListener('click', function (idx) {
                return function () {
                    strip.scrollTo({ left: idx * strip.clientWidth, behavior: 'smooth' });
                };
            }(i));
            dots.appendChild(b);
        }
    }
    buildDots();
    window.addEventListener('resize', buildDots);
    strip.addEventListener('scroll', function () {
        var idx = Math.round(strip.scrollLeft / strip.clientWidth);
        dots.querySelectorAll('.dot').forEach(function (d, i) { d.classList.toggle('active', i === idx); });
    });
})();
</script>
@endsection
 