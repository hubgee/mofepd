@extends('layouts.site')

@section('title', 'Opinion Polls | Ministry of Finance Economic Planning and Decentralization')

@section('content')
    @php
        $polls = [
            [
                'form_id' => 'poll-view-form-4',
                'form_build_id' => 'form-rJRBhv-TT-ltuAaetYpyvYnSaoX0g5ABh0iYhewk2LQ',
                'question' => 'Poll 2',
                'total' => 0,
                'choices' => [
                    ['label' => 'Choice 1', 'value' => 0, 'percent' => 0, 'votes' => 0],
                    ['label' => 'Choice 2', 'value' => 0, 'percent' => 0, 'votes' => 0],
                    ['label' => 'Choice 3', 'value' => 0, 'percent' => 0, 'votes' => 0],
                ],
            ],
            [
                'form_id' => 'poll-view-form-3',
                'form_build_id' => 'form-B6VRHg8SJBVLYv9xZpGmMXr_W1FrWmTdNv3OQkzDG0o',
                'question' => 'How do you rate the 2024/25 Malawi national budget?',
                'total' => 23,
                'choices' => [
                    ['label' => 'Very good', 'value' => 8, 'percent' => 35, 'votes' => 8],
                    ['label' => 'Good', 'value' => 4, 'percent' => 17, 'votes' => 4],
                    ['label' => 'Average', 'value' => 6, 'percent' => 26, 'votes' => 6],
                    ['label' => 'Bad', 'value' => 5, 'percent' => 22, 'votes' => 5],
                ],
            ],
        ];
    @endphp

    {{-- Breadcrumb-only banner: the Opinion Polls page has no hero image. --}}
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
                                        <span>Opinion Polls</span>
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
                                        <h1 class="title page-title">Opinion Polls</h1>
                                    </div>
                                </div>

                                <div id="block-startupgrowth-content" class="block block-system block-system-main-block">
                                    <div class="content">
                                        <div class="views-element-container">
                                            <div class="view view-poll-list view-id-poll_list view-display-id-page_1">
                                                <div class="view-content">
                                                    @foreach ($polls as $poll)
                                                        <div class="views-row">
                                                            <div class="poll-view teaser">
                                                                <form class="{{ $poll['form_id'] }} poll-view-form" action="{{ route('polls') }}" method="post" id="{{ $poll['form_id'] }}" accept-charset="UTF-8">
                                                                    <div class="poll">
                                                                        <h3 class="poll-question">{{ $poll['question'] }}</h3>
                                                                        <dl>
                                                                            @foreach ($poll['choices'] as $choice)
                                                                                <dt class="choice-title not-current-selection">{{ $choice['label'] }}</dt>
                                                                                <dd class="choice-result not-current-selection">
                                                                                    <div class="bar" data-max="{{ $poll['total'] }}" data-min="0" data-choice="{{ $choice['label'] }}" data-value="{{ $choice['value'] }}">
                                                                                        <div style="width: {{ $choice['percent'] }}%" class="foreground"></div>
                                                                                    </div>
                                                                                    <div class="percent">{{ $choice['percent'] }}% ({{ $choice['votes'] }} votes)</div>
                                                                                </dd>
                                                                            @endforeach
                                                                        </dl>
                                                                        <div class="total">Total votes: {{ $poll['total'] }}</div>
                                                                    </div>
                                                                    <input type="hidden" name="form_build_id" value="{{ $poll['form_build_id'] }}">
                                                                    <input type="hidden" name="form_id" value="{{ $poll['form_id'] }}">
                                                                </form>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <aside class="col-md-4">
                        <section id="sidebar-second" class="sidebar sidebar-second clearfix fade in">
                            <div class="region region-sidebar-second">
                                <x-sidebar-news-polls />
                            </div>
                        </section>
                    </aside>
                </div>
            </div>
        </div>
    </div>
@endsection
