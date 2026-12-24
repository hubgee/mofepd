@extends('layouts.site')

@section('title', 'Privacy Policy | Ministry of Finance Economic Planning and Decentralization')

@section('content')
    {{-- Breadcrumb-only banner: policy page, no hero image. --}}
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
                                        <span>Privacy Policy</span>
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
                                        <h1 class="title page-title">Privacy Policy</h1>
                                    </div>
                                </div>

                                <div id="block-startupgrowth-content" class="block block-system block-system-main-block">
                                    <div class="content">
                                        <article about="/about-us/privacy-policy" typeof="schema:WebPage" class="node node--type-page node--view-mode-full clearfix">
                                            <div class="node--content-container">
                                                <div class="node--content clearfix">
                                                    <header>
                                                        <span property="schema:name" content="Privacy Policy" class="rdf-meta hidden"></span>
                                                    </header>

                                                    <div property="schema:text" class="clearfix text-formatted field field--name-body field--type-text-with-summary field--label-hidden field__item policy-document">
                                                        <p><strong>The Ministry of Finance Economic Planning and Decentralization ("the MoFEPD") is firmly committed to protecting your privacy and ensuring you have a positive experience on our website</strong></p>

                                                        <p><strong><em>Browsing Our Website</em></strong><br>
                                                            We may collect some personal information when you browse our website. We use cookies to make the website work better for you</p>

                                                        <p><strong>Accessing Services through the Website</strong><br>
                                                            When you access some parts of our website you may be required to supply some personal information. This may be simply your name or an email address. When the MoFEPD collects your personal information, we will express our need for the personal data at the point of collection</p>

                                                        <p><strong>Connecting with the Ministry</strong><br>
                                                            The MoFEPD has a presence on social media (Facebook, Twitter, etc) and you can interact with us through your existing social media accounts. You may also share information from our website directly through your social media accounts by clicking on the social media sharing icons on the website</p>

                                                        <p><strong>Changes to the Privacy Policy</strong><br>
                                                            We may change our Privacy Policy from time to time, but we endeavor to treat information we possess solely for the purpose for which it was collected. At times, we may be obliged to share the information with other Malawi government and foreign government agencies in accordance with prevailing laws</p>

                                                        <p><strong>Queries Regarding the Privacy Policy</strong><br>
                                                            If you have any queries about this privacy policy or require further information, feel free to <a href="{{ route('contact-us') }}">contact us</a></p>
                                                    </div>

                                                    <div class="node__links">
                                                        <ul class="links inline"><li class="statistics-counter">672 views</li></ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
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
