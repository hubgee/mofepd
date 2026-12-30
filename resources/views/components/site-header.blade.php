{{-- Site header: utility bar, branding, search and navigation. --}}
<div id="header-container" class="header-container white-region">
    <div id="header-utility" class="clearfix header-utility">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <nav class="header-utility-links" aria-label="Legal links">
                        <a href="{{ route('about.disclaimer') }}">Disclaimer</a>
                        <a href="{{ route('about.privacy-policy') }}">Privacy Policy</a>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div id="header-top" class="clearfix header-top">
        <div class="container">
            <div id="header-top-inside" class="clearfix header-top-inside">
                <div class="row">
                    <div class="col-md-12">
                        <div class="header-top-area">
                            <div class="region region-header-top">
                                <div id="block-contactdetailstop" class="block block-block-content">
                                    <div class="content">
                                        <div class="clearfix text-formatted field field--name-body field--type-text-with-summary field--label-hidden field__item">
                                            <ul class="icons-list text-right">
                                                <li class="facebook"><a href="https://www.facebook.com/malawiministryoffinance" target="_blank" rel="noopener"><i class="fa fa-facebook"><span class="sr-only">facebook</span></i></a></li>
                                                <li class="twitter"><a href="https://www.twitter.com/#" target="_blank" rel="noopener"><i class="fa fa-twitter"><span class="sr-only">x twitter</span></i></a></li>
                                                <li class="linkedin"><a href="https://www.linkedin.com/#" target="_blank" rel="noopener"><i class="fa fa-linkedin"><span class="sr-only">linkedin</span></i></a></li>
                                                <li class="youtube"><a href="https://www.youtube.com/#" target="_blank" rel="noopener"><i class="fa fa-youtube-play"><span class="sr-only">youtube</span></i></a></li>
                                            </ul>
                                            <ul class="icons-list text-left contact-us">
                                                <li class="first"><i class="fa fa-phone"><span class="sr-only">phone</span></i>+265 1 789 355</li>
                                                <li><a href="https://mail.boma.gov.mw" target="_blank" rel="noopener"><i class="fa fa-envelope-o"><span class="sr-only">government email</span></i>Boma Mail</a></li>
                                            </ul>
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

    <header id="header" role="banner" class="clearfix header fixed-width two-columns">
        <div class="container">
            <div id="header-inside" class="clearfix header-inside">
                <div class="row">
                    <div class="col-md-2">
                        <div class="header-area">
                            <div id="header-inside-first" class="clearfix header-inside-first">
                                <div class="region region-header-first">
                                    <div id="site-branding" class="clearfix site-branding block block-system block-system-branding-block">
                                        <div class="logo-and-site-name-wrapper clearfix">
                                            <div class="logo">
                                                <a href="{{ route('home') }}" title="Home" rel="home" class="site-branding__logo">
                                                    <img src="{{ asset('images/logo.png') }}" alt="Home">
                                                </a>
                                            </div>
                                            <div class="site-name site-branding__name">
                                                <a href="{{ route('home') }}" title="Home" rel="home">Ministry of Finance Economic Planning and Decentralization</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="block-otherlogo" class="block block-block-content">
                                        <div class="content">
                                            <div class="clearfix text-formatted field field--name-body field--type-text-with-summary field--label-hidden field__item">
                                                <a class="logo-other" href="{{ route('home') }}"></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-10">
                        <div class="header-area">
                            <div id="header-inside-third" class="clearfix header-inside-third">
                                <div id="search-area" class="clearfix search-area">
                                    <div class="region region-search-area">
                                        <div class="search-block-form block block-search container-inline" id="site-search" role="search">
                                            <form action="{{ route('resources') }}" method="get" id="search-block-form" accept-charset="UTF-8">
                                                <div class="js-form-item form-item js-form-type-search form-type-search js-form-item-keys form-item-keys form-no-label">
                                                    <label for="edit-keys" class="visually-hidden">Search</label>
                                                    <input title="Enter the terms you wish to search for." placeholder="Search..." type="search" id="edit-keys" name="keys" value="" size="15" maxlength="128" class="form-search">
                                                </div>
                                                <div class="form-actions js-form-wrapper form-wrapper" id="edit-actions">
                                                    <input class="search-form__submit button js-form-submit form-submit" type="submit" id="edit-submit" value="Search">
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <div id="main-navigation" class="clearfix main-navigation with-search-bar">
                                    <nav role="navigation">
                                        <div class="region region-navigation">
                                            <div id="block-mainnavigation" class="block block-superfish block-superfishmain">
                                                <div class="content">
                                                    <ul id="superfish-main" class="menu sf-menu sf-main sf-horizontal sf-style-none">
                                                        <li class="sf-depth-1 menuparent">
                                                            <span class="sf-depth-1 menuparent nolink">About Us</span>
                                                            <ul>
                                                                <li class="sf-depth-2 sf-no-children"><a href="{{ route('about.overview') }}" class="sf-depth-2">Overview</a></li>
                                                                <li class="sf-depth-2 sf-no-children"><a href="{{ route('about.leadership') }}" class="sf-depth-2">Leadership</a></li>
                                                                <li class="sf-depth-2 sf-no-children"><a href="{{ route('about.service-charter') }}" class="sf-depth-2">Service Charter</a></li>
                                                                <li class="sf-depth-2 sf-no-children"><a href="{{ route('about.partners') }}" class="sf-depth-2">Partners</a></li>
                                                                <li class="sf-depth-2 sf-no-children"><a href="{{ route('about.related-systems') }}" class="sf-depth-2">Related Systems</a></li>
                                                                <li class="sf-depth-2 sf-no-children"><a href="{{ route('polls') }}" class="sf-depth-2">Opinion Polls</a></li>
                                                                <li class="sf-depth-2 sf-no-children"><a href="{{ route('about.frequently-asked-questions') }}" class="sf-depth-2">Frequently Asked Questions</a></li>
                                                                <li class="sf-depth-2 sf-no-children"><a href="{{ route('about.archives') }}" class="sf-depth-2">Archives</a></li>
                                                                <li class="sf-depth-2 sf-no-children"><a href="{{ route('about.disclaimer') }}" class="sf-depth-2">Disclaimer</a></li>
                                                                <li class="sf-depth-2 sf-no-children"><a href="{{ route('about.privacy-policy') }}" class="sf-depth-2">Privacy Policy</a></li>
                                                                <li class="sf-depth-2 sf-no-children"><a href="{{ route('contact-us') }}" class="sf-depth-2">Contact Us</a></li>
                                                            </ul>
                                                        </li>
                                                        <li class="sf-depth-1 menuparent">
                                                            <span class="sf-depth-1 menuparent nolink">Departments</span>
                                                            <ul>
                                                                <li class="sf-depth-2 sf-no-children"><a href="{{ route('departments.treasury') }}" class="sf-depth-2">Treasury</a></li>
                                                                <li class="sf-depth-2 sf-no-children"><a href="{{ route('departments.economic-planning-and-decentralization') }}" class="sf-depth-2">Economic Planning and Decentralization</a></li>
                                                                <li class="sf-depth-2 sf-no-children"><a href="{{ route('departments.accountant-general') }}" class="sf-depth-2">Accountant General</a></li>
                                                                <li class="sf-depth-2 sf-no-children"><a href="{{ route('departments.national-statistical-office') }}" class="sf-depth-2">National Statistical Office</a></li>
                                                            </ul>
                                                        </li>
                                                        <li class="sf-depth-1 sf-no-children"><a href="{{ route('news') }}" class="sf-depth-1">News</a></li>
                                                        <li class="sf-depth-1 menuparent">
                                                            <span class="sf-depth-1 menuparent nolink">Resources</span>
                                                            <ul>
                                                                <li class="sf-depth-2 menuparent">
                                                                    <span class="sf-depth-2 menuparent nolink">Strategic Documents</span>
                                                                    <ul>
                                                                        <li class="sf-depth-3 menuparent"><a href="{{ route('resources.strategic-documents.mofea-strategic-documents') }}" class="sf-depth-3 menuparent">MoFEA Strategic Documents</a></li>
                                                                        <li class="sf-depth-3 sf-no-children"><a href="{{ route('resources.strategic-documents.pfm-rolling-plans') }}" class="sf-depth-3">PFM Rolling Plans</a></li>
                                                                    </ul>
                                                                </li>
                                                                <li class="sf-depth-2 sf-no-children"><a href="{{ route('resources.budget-statements') }}" class="sf-depth-2">Budget Statements</a></li>
                                                                <li class="sf-depth-2 sf-no-children"><a href="{{ route('resources.speeches') }}" class="sf-depth-2">Speeches</a></li>
                                                                <li class="sf-depth-2 sf-no-children"><a href="{{ route('resources.press-releases') }}" class="sf-depth-2">Press Releases</a></li>
                                                                <li class="sf-depth-2 menuparent">
                                                                    <span class="sf-depth-2 menuparent nolink">Reports</span>
                                                                    <ul>
                                                                        <li class="sf-depth-3 sf-no-children"><a href="{{ route('resources.reports.revenue-returns') }}" class="sf-depth-3">Revenue Returns</a></li>
                                                                        <li class="sf-depth-3 sf-no-children"><a href="{{ route('resources.reports.budget-performance-quarterly-reports') }}" class="sf-depth-3">Budget Performance Quarterly Reports</a></li>
                                                                        <li class="sf-depth-3 sf-no-children"><a href="{{ route('resources.reports.annual-economic-reports') }}" class="sf-depth-3">Annual Economic Reports</a></li>
                                                                        <li class="sf-depth-3 sf-no-children"><a href="{{ route('resources.reports.soe-annual-consolidated-reports') }}" class="sf-depth-3">SOE Annual Consolidated Reports</a></li>
                                                                        <li class="sf-depth-3 sf-no-children"><a href="{{ route('resources.reports.debt-and-aid') }}" class="sf-depth-3">Debt and Aid</a></li>
                                                                        <li class="sf-depth-3 sf-no-children"><a href="{{ route('resources.reports.expenditure-reports') }}" class="sf-depth-3">Expenditure Reports</a></li>
                                                                    </ul>
                                                                </li>
                                                                <li class="sf-depth-2 sf-no-children"><a href="{{ route('resources.legislation') }}" class="sf-depth-2">Legislation</a></li>
                                                                <li class="sf-depth-2 sf-no-children"><a href="{{ route('resources.tenders') }}" class="sf-depth-2">Tenders</a></li>
                                                                <li class="sf-depth-2 sf-no-children"><a href="{{ route('resources.photo-and-video-gallery') }}" class="sf-depth-2">Photo and Video Gallery</a></li>
                                                            </ul>
                                                        </li>
                                                        <li class="sf-depth-1 sf-no-children"><a href="{{ route('contact-us') }}" class="sf-depth-1">Contact Us</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
</div>
