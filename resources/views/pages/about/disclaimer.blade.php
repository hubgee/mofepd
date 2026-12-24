@extends('layouts.site')

@section('title', 'Disclaimer | Ministry of Finance Economic Planning and Decentralization')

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
                                        <span>Disclaimer</span>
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
                                        <h1 class="title page-title">Disclaimer</h1>
                                    </div>
                                </div>

                                <div id="block-startupgrowth-content" class="block block-system block-system-main-block">
                                    <div class="content">
                                        <article about="/about-us/disclaimer" typeof="schema:WebPage" class="node node--type-page node--view-mode-full clearfix">
                                            <div class="node--content-container">
                                                <div class="node--content clearfix">
                                                    <header>
                                                        <span property="schema:name" content="Disclaimer" class="rdf-meta hidden"></span>
                                                    </header>

                                                    <div property="schema:text" class="clearfix text-formatted field field--name-body field--type-text-with-summary field--label-hidden field__item policy-document">
                                                        <p><strong>Use of Information</strong><br>
                                                            The information and materials contained in these pages are subject to change, improvement or update without notice. Although the Ministry of Finance Economic Planning and Decentralization ("the MoFEPD") has made every effort in making sure that the information provided on this website is accurate and complete, persons accessing this information assume full responsibility for the use.</p>

                                                        <p><strong>No Warranty</strong><br>
                                                            The information and materials contained in this site, including text, graphics, links or other items - are provided "as is" without warranty of any sort. The MoFEPD does not warrant the accuracy, adequacy or completeness s of this information and materials and expressly disclaims liability for errors or omissions in this information and materials. No warranty of any kind, implied, express or statutory, including but not limited to the warranties of non-infringement of third party rights, title, merchantability, fitness for a particular purpose and freedom from computer virus, is given in conjunction with the information and materials.</p>

                                                        <p><strong>Limitation of Liability</strong><br>
                                                            In no event will the MoFEPD, its employees, website designers and personnel responsible for updating content on this website be liable for any damages, including without limitation direct or indirect, special, incidental, or consequential damages, losses or expenses arising in connection with the accuracy, completeness or usefulness of any information on this website, even if the MoFEPD, or representatives thereof, are advised of the possibility of such damages, losses or expenses. Hyperlinks to other internet resources are at your own risk; the content, accuracy, opinions expressed, and other links provided by these resources are not investigated, verified, monitored, or endorsed by the MoFEPD.</p>

                                                        <p><strong>Linking With Other Sites</strong><br>
                                                            You may link to any page(s) of this website, provided you do so in a way that is fair and legal and does not damage our reputation or take advantage of it. You must not establish a link in such a way as to suggest any form of association, approval or endorsement on our part where none exists. We reserve the right to withdraw linking permission without notice.</p>
                                                    </div>

                                                    <div class="node__links">
                                                        <ul class="links inline"><li class="statistics-counter">708 views</li></ul>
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
