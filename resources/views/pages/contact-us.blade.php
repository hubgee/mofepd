@extends('layouts.site')

@section('title', 'Contact Us | Ministry of Finance Economic Planning and Decentralization')

@section('meta_description', 'For more information and enquiries about the Ministry of Finance Economic and Decentralization, please contact us using the contact details below:')

@section('content')
    {{-- Breadcrumb-only banner: the Contact Us page has no hero image. --}}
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
                                        <span>Contact Us</span>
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
        @if (session('status'))
            <div class="system-messages">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="region region-system-messages">
                                <div class="messages messages--status" role="status">
                                    {{ session('status') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div id="main-content" class="clearfix main-content white-region">
            <div class="container">
                <div class="row">
                    <section class="col-md-8">
                        <div id="main" class="clearfix main main-area fade in">
                            <div class="region region-content">
                                <div id="block-startupgrowth-page-title" class="block block-core block-page-title-block">
                                    <div class="content">
                                        <h1 class="title page-title">Contact Us</h1>
                                    </div>
                                </div>

                                <div id="block-startupgrowth-content" class="block block-system block-system-main-block">
                                    <div class="content">
                                        <article about="{{ route('contact-us') }}" typeof="schema:WebPage" class="node node--type-page node--sticky node--view-mode-full clearfix">
                                            <div class="node--content-container">
                                                <div class="node--content clearfix">
                                                    <header>
                                                        <span property="schema:name" content="Contact Us" class="rdf-meta hidden"></span>
                                                    </header>

                                                    <div property="schema:text" class="clearfix text-formatted field field--name-body field--type-text-with-summary field--label-hidden field__item">
                                                        <p>For more information and enquiries about the Ministry of Finance Economic and Decentralization, please contact us using the contact details below:</p>
                                                    </div>

                                                    <div class="node__links">
                                                        <ul class="links inline"><li class="statistics-counter">4065 views</li></ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                </div>

                                <div id="block-contactblock" class="contact-message-feedback-form contact-message-form contact-form block block-contact-block">
                                    <div class="content">
                                        @if ($preview ?? false)
                                            <div class="contact-preview">
                                                <h2 class="contact-preview-title">Message preview</h2>
                                                <p><strong>Your name:</strong> {{ $preview['name'] }}</p>
                                                <p><strong>Your email address:</strong> {{ $preview['email'] }}</p>
                                                <p><strong>Subject:</strong> {{ $preview['subject'] }}</p>
                                                <div class="contact-preview-message">{!! nl2br(e($preview['message'])) !!}</div>
                                            </div>
                                        @endif

                                        <form action="{{ route('contact-us.send') }}" method="post" id="contact-message-feedback-form" accept-charset="UTF-8">
                                            @csrf
                                            <div class="js-form-item form-item js-form-type-textfield form-type-textfield js-form-item-name form-item-name">
                                                <label for="edit-name" class="js-form-required form-required">Your name</label>
                                                <input type="text" id="edit-name" name="name" value="{{ old('name', $preview['name'] ?? '') }}" size="60" maxlength="255" class="form-text required @error('name') error @enderror" required aria-required="true">
                                                @error('name')
                                                    <div class="form-item--error-message">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="js-form-item form-item js-form-type-email form-type-email js-form-item-mail form-item-mail">
                                                <label for="edit-mail" class="js-form-required form-required">Your email address</label>
                                                <input type="email" id="edit-mail" name="email" value="{{ old('email', $preview['email'] ?? '') }}" size="60" maxlength="254" class="form-email required @error('email') error @enderror" required aria-required="true">
                                                @error('email')
                                                    <div class="form-item--error-message">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="field--type-string field--name-subject field--widget-string-textfield js-form-wrapper form-wrapper">
                                                <div class="js-form-item form-item js-form-type-textfield form-type-textfield js-form-item-subject-0-value form-item-subject-0-value">
                                                    <label for="edit-subject-0-value" class="js-form-required form-required">Subject</label>
                                                    <input type="text" id="edit-subject-0-value" name="subject" value="{{ old('subject', $preview['subject'] ?? '') }}" size="60" maxlength="100" class="js-text-full text-full form-text required @error('subject') error @enderror" required aria-required="true">
                                                    @error('subject')
                                                        <div class="form-item--error-message">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="field--type-string-long field--name-message field--widget-string-textarea js-form-wrapper form-wrapper">
                                                <div class="js-form-item form-item js-form-type-textarea form-type-textarea js-form-item-message-0-value form-item-message-0-value">
                                                    <label for="edit-message-0-value" class="js-form-required form-required">Message</label>
                                                    <div class="form-textarea-wrapper">
                                                        <textarea id="edit-message-0-value" name="message" rows="5" cols="60" class="js-text-full text-full form-textarea required resize-vertical @error('message') error @enderror" required aria-required="true">{{ old('message', $preview['message'] ?? '') }}</textarea>
                                                    </div>
                                                    @error('message')
                                                        <div class="form-item--error-message">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="form-actions js-form-wrapper form-wrapper" id="edit-actions">
                                                <input type="submit" id="edit-submit" name="action" value="Send message" class="button button--primary js-form-submit form-submit">
                                                <input type="submit" id="edit-preview" name="action" value="Preview" class="button js-form-submit form-submit">
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <aside class="col-md-4 fix-sidebar-second">
                        <section id="sidebar-second" class="sidebar sidebar-second clearfix fade in">
                            <div class="region region-sidebar-second">
                                <div id="block-talktous" class="block block-block-content">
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

                                <x-sidebar-news-polls />
                            </div>
                        </section>
                    </aside>
                </div>
            </div>
        </div>
    </div>
@endsection
