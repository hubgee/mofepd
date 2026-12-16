@php
    $news = [
        [
            'title' => 'GOVERNMENT OF MALAWI GETS K4.4 BILLION FOR LILONGWE ROAD REHABILITATION EQUIPMENT FROM GOVERNMENT AND PEOPLE OF JAPAN',
            'image' => asset('images/content/large/2026-10/japan-road-equipment-1.jpeg'),
            'date' => 'Fri 30 Oct 2026',
            'body' => 'The Government of Japan has signed a financial agreement worth 400 million Japanese Yen, equivalent to US$2.7 million (K4.4 billion), with the…',
        ],
        [
            'title' => 'Government welcomes €143 Million EU investment package',
            'image' => asset('images/content/large/2026-08/eu-investment.jpg'),
            'date' => 'Fri 28 Aug 2026',
            'body' => 'Government has welcomed the European Union’s 2026 Annual Action Plan, which will provide a €143 million investment package to support Malawi’s…',
        ],
        [
            'title' => 'GOVERNANCE TO ENABLE SERVICE DELIVERY GESD 2 P508024 ESCP for Negotiation',
            'image' => asset('images/content/large/2024-03/economic-planning.jpg'),
            'date' => 'Wed 11 Mar 2026',
            'body' => 'Disclosure of Environmental Social Safeguards Documents for GESD 2.0 Project (P508024)…',
        ],
        [
            'title' => 'Minister of Finance Economic, Planning and Decentralization Engages Japanese Government Delegation to Strengthen Bilateral Cooperation at Capital Hill',
            'image' => asset('images/content/large/2026-02/minister-japan-delegation.jpeg'),
            'date' => 'Wed 11 Feb 2026',
            'body' => 'Lilongwe, February 11, 2026<br>Minister of Finance, Economic Planning and…',
        ],
        [
            'title' => 'Malawi Macadamia Association and Minister of Finance, Economic Planning and Decentralization talks',
            'image' => asset('images/content/large/2026-02/macadamia-talks.jpg'),
            'date' => 'Tue 10 Feb 2026',
            'body' => 'Malawi Macadamia Association (MMA) holds talks with the Minister of Finance, Economic…',
        ],
    ];
@endphp

{{-- Latest news + opinion poll blocks shared by the About Us pages. --}}
<div id="block-views-block-sidebar-latest-news-and-events-block-1" class="views-element-container block block-views">
    <h2 class="title">News</h2>
    <div class="content">
        <div class="view view-latest-items clearfix view view-sidebar-latest-news-and-events view-id-sidebar_latest_news_and_events view-display-id-block_1">
            <div class="view-content">
                @foreach ($news as $article)
                    <div class="col-xs-12 col-md-12 not-highlights views-row">
                        <div class="views-field views-field-field-image">
                            <div class="field-content">
                                <a class="overlayed image-popup" href="{{ route('news') }}">
                                    <img src="{{ $article['image'] }}" width="100" height="60" alt="{{ $article['title'] }}">
                                </a>
                                <span class="overlay"><i class="fa fa-plus"></i></span>
                            </div>
                        </div>
                        <div class="views-field views-field-field-mt-video"><div class="field-content"></div></div>
                        <div class="views-field views-field-title"><h2 class="field-content"><a href="{{ route('news') }}" hreflang="en">{{ $article['title'] }}</a></h2></div>
                        <div class="views-field views-field-nothing"><span class="field-content"><i>{{ $article['date'] }}</i></span></div>
                        <div class="views-field views-field-body"><div class="field-content"><p>{!! $article['body'] !!}</p></div></div>
                    </div>
                @endforeach
            </div>
            <div class="more-link"><a href="{{ route('news') }}">More News</a></div>
        </div>
    </div>
</div>

<div id="block-views-block-poll-list-block-1" class="views-element-container block block-views">
    <h2 class="title">Opinion Polls</h2>
    <div class="content">
        <div class="view view-poll-list view-id-poll_list view-display-id-block_1">
            <div class="view-content">
                <div class="views-row">
                    <div class="poll-view teaser">
                        <div class="poll">
                            <h3 class="poll-question">Poll 2</h3>
                            <dl>
                                @foreach (['Choice 1', 'Choice 2', 'Choice 3'] as $choice)
                                    <dt class="choice-title not-current-selection">{{ $choice }}</dt>
                                    <dd class="choice-result not-current-selection">
                                        <div class="bar" data-max="0" data-min="0" data-choice="{{ $choice }}" data-value="0">
                                            <div style="width: 0%" class="foreground"></div>
                                        </div>
                                        <div class="percent">0% (0 votes)</div>
                                    </dd>
                                @endforeach
                            </dl>
                            <div class="total">Total votes: 0</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="more-link"><a href="{{ route('faqs') }}">More Polls</a></div>
        </div>
    </div>
</div>
