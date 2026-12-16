{{-- Site footer: multi-column links, visitor statistics, poll and subfooter. --}}
<footer id="footer" class="clearfix footer colored-region">
    <div class="container">
        <div class="row">
            <div class="col-sm-6 col-md-3">
                <div class="footer-area fade in">
                    <div class="region region-footer-first">
                        <div id="block-getintouch" class="block block-block-content">
                            <h2 class="title">Contact Us</h2>
                            <div class="content">
                                <div class="clearfix text-formatted field field--name-body field--type-text-with-summary field--label-hidden field__item">
                                    <div class="contact-info">
                                        <ul>
                                            <li><i class="fa fa-institution"><span class="sr-only">address</span></i> Secretary to the Treasury<br>Ministry of Finance and Economic Affairs</li>
                                            <li><i class="fa fa-phone"><span class="sr-only">phone</span></i> +265 1 789 355</li>
                                            <li><i class="fa fa-map-marker"><span class="sr-only">physical address</span></i>Capital Hill<br>Lilongwe, MALAWI</li>
                                            <li><i class="fa fa-envelope-o"><span class="sr-only">postal address</span></i> P.O. Box 30049, Capital City<br>Lilongwe 3, MALAWI</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-md-3">
                <div class="footer-area fade in">
                    <div class="region region-footer-second">
                        <nav role="navigation" aria-labelledby="block-aboutus-menu" id="block-aboutus" class="block block-menu navigation menu--about-us">
                            <h2 id="block-aboutus-menu">About Us</h2>
                            <ul class="clearfix menu">
                                <li class="menu-item"><a href="{{ route('about.overview') }}">Overview</a></li>
                                <li class="menu-item"><a href="{{ route('about.leadership') }}">Leadership</a></li>
                                <li class="menu-item"><a href="{{ route('about') }}#service-charter">Service Charter</a></li>
                                <li class="menu-item"><a href="{{ route('about') }}#partners">Partners</a></li>
                                <li class="menu-item"><a href="{{ route('faqs') }}">Frequently Asked Questions</a></li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-md-3">
                <div class="footer-area fade in">
                    <div class="region region-footer-third">
                        <nav role="navigation" aria-labelledby="block-relatedlinks-menu" id="block-relatedlinks" class="block block-menu navigation menu--related-links">
                            <h2 id="block-relatedlinks-menu">Related Links</h2>
                            <ul class="clearfix menu">
                                <li class="menu-item"><a href="https://www.malawi.gov.mw" target="_blank" rel="noopener">Malawi Government</a></li>
                                <li class="menu-item"><a href="https://www.ict.gov.mw" target="_blank" rel="noopener">Ministry of Information</a></li>
                                <li class="menu-item"><a href="https://www.agriculture.gov.mw" target="_blank" rel="noopener">Ministry of Agriculture</a></li>
                                <li class="menu-item"><a href="https://www.transport.gov.mw" target="_blank" rel="noopener">Ministry of Transport</a></li>
                                <li class="menu-item"><a href="https://www.rbm.mw" target="_blank" rel="noopener">Reserve Bank of Malawi (RBM)</a></li>
                                <li class="menu-item"><a href="http://www.nsomalawi.mw" target="_blank" rel="noopener">National Statistical Office (NSO)</a></li>
                                <li class="menu-item"><a href="https://www.mra.mw" target="_blank" rel="noopener">Malawi Revenue Authority (MRA)</a></li>
                                <li class="menu-item"><a href="https://www.fia.gov.mw" target="_blank" rel="noopener"> Financial Intelligence Authority (FIA)</a></li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-md-3">
                <div class="footer-area fade in">
                    <div class="region region-footer-fourth">
                        <div id="block-visitors" class="block block-visitors block-visitors-block">
                            <h2 class="title">Visitor Statistics</h2>
                            <div class="content">
                                <div class="item-list">
                                    <ul>
                                        <li>Total Visitors: <em class="placeholder">2883284</em></li>
                                        <li>Unique Visitors: <em class="placeholder">231961</em></li>
                                        <li>Registered Users: <em class="placeholder">35</em></li>
                                        <li>Last Registered User: KKaipa</li>
                                        <li>Published Nodes: <em class="placeholder">239</em></li>
                                        <li>Your IP: <em class="placeholder">{{ request()->ip() }}</em></li>
                                        <li>Since: <em class="placeholder">01/27/2021 - 23:20</em></li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="views-element-container block block-views" id="block-views-block-poll-list-block-1">
                            <div class="content">
                                <div class="view-content">
                                    <div class="views-row">
                                        <div class="poll-view teaser">
                                            <div class="poll">
                                                <h3 class="poll-question">Poll 2</h3>
                                                <dl>
                                                    @foreach (['Choice 1', 'Choice 2', 'Choice 3'] as $choice)
                                                        <dt class="choice-title not-current-selection">{{ $choice }}</dt>
                                                        <dd class="choice-result not-current-selection">
                                                            <div class="bar" data-choice="{{ $choice }}">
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

                        <div id="block-morestatistics" class="block block-block-content">
                            <div class="content">
                                <div class="clearfix text-formatted field field--name-body field--type-text-with-summary field--label-hidden field__item">
                                    <div class="more-link"><a href="#">More Statistics</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<div id="subfooter" class="clearfix subfooter colored-region">
    <div class="container">
        <div id="subfooter-inside" class="clearfix subfooter-inside">
            <div class="row">
                <div class="col-md-6">
                    <div class="subfooter-area first">
                        <div class="region region-sub-footer-first">
                            <nav role="navigation" aria-labelledby="block-subfooter-menu" id="block-subfooter" class="block block-menu navigation menu--mt-subfooter-menu">
                                <h2 class="visually-hidden" id="block-subfooter-menu">Subfooter</h2>
                                <ul class="clearfix menu">
                                    <li class="menu-item"><a href="{{ route('home') }}" class="is-active">Home</a></li>
                                    <li class="menu-item"><a href="{{ route('faqs') }}">FAQs</a></li>
                                    <li class="menu-item"><a href="{{ route('resources') }}?archive=1">Archives</a></li>
                                    <li class="menu-item"><a href="{{ route('about.privacy-policy') }}">Privacy Policy</a></li>
                                    <li class="menu-item"><a href="{{ route('about.disclaimer') }}">Disclaimer</a></li>
                                    <li class="menu-item"><a href="{{ route('contact') }}">Contact Us</a></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="subfooter-area second">
                        <div class="region region-footer">
                            <div id="block-copyright" class="block block-block-content">
                                <div class="content">
                                    <div class="clearfix text-formatted field field--name-body field--type-text-with-summary field--label-hidden field__item">
                                        <p>&copy; MoFEPD. Site developed by <a href="http://egov.gov.mw" target="_blank" rel="noopener">The Department of E-Government</a></p>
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
