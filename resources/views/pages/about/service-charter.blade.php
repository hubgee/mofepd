@extends('layouts.site')

@section('title', 'Service Charter | Ministry of Finance Economic Planning and Decentralization')

@section('content')
    @php
        $columns = [
            'Services Rendered',
            'Client Requirements',
            'Fee (MWK)',
            'Time lines',
        ];

        $rows = [
            [
                'cells' => [
                    ['list' => ['Reception service', 'Switchboard']],
                    ['text' => 'Cooperation from clients'],
                    ['text' => 'Free'],
                    ['text' => '5 minutes ringing not more than 5 times'],
                ],
            ],
            [
                'cells' => [
                    ['text' => 'Provision of public relations services'],
                    ['text' => 'Appointment, letter, call, questionnaire'],
                    ['text' => 'Free'],
                    ['text' => '2 hours to 5 working days'],
                ],
            ],
            [
                'cells' => [
                    ['text' => 'Provision of feedback to clients (correspondence)'],
                    ['text' => 'Relevant documents'],
                    ['text' => 'Free'],
                    ['text' => '5 to 10 working days'],
                ],
            ],
            [
                'cells' => [
                    [
                        'intro' => 'Provision of technical and policy advice on:',
                        'list' => [
                            'Long- and medium-term national development strategies',
                            'Monitoring and Evaluation',
                            'National Budget',
                            'Public enterprises’ financial compliance',
                            'Internal audit',
                            'Best practices on donor financing',
                            'Population',
                            'Financial sector',
                            'Pension',
                            'Public Sector Investment',
                            'National Social Support Programmes',
                            'Financial Management',
                        ],
                    ],
                    ['text' => 'Appointment, letter, call'],
                    ['text' => 'Free'],
                    ['text' => '2 hours to 5 working days'],
                ],
            ],
            [
                'cells' => [
                    [
                        'intro' => 'Provision of information and data on:',
                        'list' => [
                            'Government Finance Statistics',
                            'Budget and expenditure',
                            'Fiscal framework',
                            'Macroeconomic and social data',
                            'National development strategy/reviews',
                            'Risk management and internal controls',
                            'Public expenditure reviews',
                            'National annual food security forecast',
                            'Monitoring and Evaluation',
                            'Public Sector Investment',
                        ],
                    ],
                    ['text' => 'Formal letter, email, phone call'],
                    ['text' => 'Free'],
                    ['text' => '1 working day'],
                ],
            ],
            [
                'cells' => [
                    [
                        'intro' => 'Response to client and service providers on:',
                        'list' => ['Payments', 'Complaints'],
                    ],
                    ['text' => 'All valid documents'],
                    ['text' => 'Free'],
                    ['text' => '5 working days'],
                ],
            ],
            ['group' => 'Provision of Financial Services'],
            [
                'cells' => [
                    ['list' => ['Payment of salaries']],
                    ['text' => 'All relevant documents'],
                    ['text' => 'Free', 'rowspan' => 7],
                    ['html' => '27<sup>th</sup> of every month'],
                ],
            ],
            [
                'cells' => [
                    ['list' => ['Payment of Pensions']],
                    ['text' => 'All relevant documents'],
                    ['html' => '14<sup>th</sup> of every month'],
                ],
            ],
            [
                'cells' => [
                    ['list' => ['Payment of gratuities']],
                    ['text' => 'All relevant documents'],
                    ['text' => '6 months'],
                ],
            ],
            [
                'cells' => [
                    ['list' => ['Opening of Bank Accounts for MDAs']],
                    ['text' => 'All relevant documents'],
                    ['text' => '3 days'],
                ],
            ],
            [
                'cells' => [
                    ['list' => ['Processing payments for MDAs']],
                    ['text' => 'All relevant documents'],
                    ['text' => '3 days'],
                ],
            ],
            [
                'cells' => [
                    ['list' => ['Submission of financial statements']],
                    ['text' => 'All relevant documents'],
                    ['html' => '31<sup>st</sup> October every financial year'],
                ],
            ],
            [
                'cells' => [
                    ['list' => ['Resolution of IFMIS problems']],
                    ['html' => '&mdash;'],
                    ['text' => '5 working days'],
                ],
            ],
            [
                'cells' => [
                    ['text' => 'Provision of budget ceilings to MDAs'],
                    ['text' => 'None'],
                    ['text' => 'Free'],
                    ['text' => 'End of February'],
                ],
            ],
            ['group' => 'Provision of funding to MDAs'],
            [
                'cells' => [
                    ['list' => ['Pensions']],
                    ['text' => 'Cash flows', 'rowspan' => 4],
                    ['text' => 'Free', 'rowspan' => 4],
                    ['html' => '10<sup>th</sup> of every month'],
                ],
            ],
            [
                'cells' => [
                    ['list' => ['ORT']],
                    ['html' => '15<sup>th</sup> of every month'],
                ],
            ],
            [
                'cells' => [
                    ['list' => ['Personal Emoluments']],
                    ['html' => '15<sup>th</sup> of every month'],
                ],
            ],
            [
                'cells' => [
                    ['list' => ['Development part 2']],
                    ['html' => '15<sup>th</sup> of every month'],
                ],
            ],
            [
                'cells' => [
                    ['text' => 'Processing of virement warrants'],
                    ['text' => 'Virement application'],
                    ['text' => 'Free'],
                    ['text' => '10 working days'],
                ],
            ],
            [
                'cells' => [
                    ['text' => 'Project appraisal'],
                    ['text' => 'Project proposal'],
                    ['text' => 'Free'],
                    ['text' => '20 working days'],
                ],
            ],
            [
                'cells' => [
                    ['text' => 'Processing of donor funds withdrawal applications from MDAs'],
                    ['text' => 'Application forms'],
                    ['text' => 'Free'],
                    ['text' => '5 working days'],
                ],
            ],
            [
                'cells' => [
                    ['text' => 'Process payments instruction for external loans'],
                    ['text' => 'Bills'],
                    ['text' => 'Free'],
                    ['text' => '5 working days before due date'],
                ],
            ],
            [
                'cells' => [
                    ['text' => 'Provision of the economic and fiscal policy statement'],
                    ['text' => 'None'],
                    ['text' => 'Free'],
                    ['html' => '1<sup>st</sup> April'],
                ],
            ],
            [
                'cells' => [
                    [
                        'intro' => 'Provision of budget documents',
                        'list' => [
                            'Budget statement',
                            'Economic report',
                            'Financial statement',
                            'Output based/programme based',
                            'Detailed budget',
                        ],
                    ],
                    ['text' => 'None'],
                    ['text' => 'Free'],
                    ['text' => 'May'],
                ],
            ],
            [
                'cells' => [
                    ['text' => 'Processing of concessions'],
                    ['text' => 'Application letter'],
                    ['text' => 'Free'],
                    ['text' => '5 working days'],
                ],
            ],
            [
                'cells' => [
                    ['text' => 'Provision of notification of arrival for technical assistants'],
                    ['text' => 'Application letter'],
                    ['text' => 'Free'],
                    ['text' => '2 working days'],
                ],
            ],
            [
                'cells' => [
                    ['text' => 'Processing of applications for work permits'],
                    ['text' => 'Application letter'],
                    ['text' => 'Free'],
                    ['text' => '2 working days'],
                ],
            ],
        ];

        $renderCell = static function (array $cell): string {
            $html = '';

            if (! empty($cell['intro'])) {
                $html .= '<p>'.e($cell['intro']).'</p>';
            }

            if (! empty($cell['list'])) {
                $html .= '<ul>';

                foreach ($cell['list'] as $item) {
                    $html .= '<li>'.e($item).'</li>';
                }

                $html .= '</ul>';
            } elseif (array_key_exists('html', $cell)) {
                $html .= $cell['html'];
            } else {
                $html .= e($cell['text'] ?? '');
            }

            return $html;
        };
    @endphp

    {{-- Breadcrumb-only banner: the Service Charter page has no hero image. --}}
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
                                        <span>Service Charter</span>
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
                                        <h1 class="title page-title">Service Charter</h1>
                                    </div>
                                </div>

                                <div id="block-startupgrowth-content" class="block block-system block-system-main-block">
                                    <div class="content">
                                        <article about="/about-us/service-charter" typeof="schema:WebPage" class="node node--type-page node--view-mode-full clearfix">
                                            <div class="node--content-container">
                                                <div class="node--content clearfix">
                                                    <header>
                                                        <span property="schema:name" content="Service Charter" class="rdf-meta hidden"></span>
                                                    </header>

                                                    <div property="schema:text" class="clearfix text-formatted field field--name-body field--type-text-with-summary field__item service-charter-document">
                                                        <div class="service-charter-table-wrapper" role="region" aria-label="Service charter table">
                                                            <table class="service-charter-table">
                                                                <caption class="sr-only">Service commitments, client requirements, fees and timelines</caption>
                                                                <colgroup>
                                                                    <col class="charter-col-service">
                                                                    <col class="charter-col-requirements">
                                                                    <col class="charter-col-fee">
                                                                    <col class="charter-col-timeline">
                                                                </colgroup>
                                                                <thead>
                                                                    <tr>
                                                                        @foreach ($columns as $column)
                                                                            <th scope="col">{{ $column }}</th>
                                                                        @endforeach
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach ($rows as $row)
                                                                        @if (isset($row['group']))
                                                                            <tr class="service-group">
                                                                                <th scope="rowgroup" colspan="4">{{ $row['group'] }}</th>
                                                                            </tr>
                                                                            @continue
                                                                        @endif

                                                                        <tr class="charter-row {{ $loop->even ? 'charter-row-even' : 'charter-row-odd' }}">
                                                                            @foreach ($row['cells'] as $index => $cell)
                                                                                @if ($index === 0)
                                                                                    <th scope="row"@if (isset($cell['rowspan'])) rowspan="{{ $cell['rowspan'] }}"@endif @if (isset($cell['colspan'])) colspan="{{ $cell['colspan'] }}"@endif>{!! $renderCell($cell) !!}</th>
                                                                                @else
                                                                                    <td @if (isset($cell['rowspan'])) rowspan="{{ $cell['rowspan'] }}"@endif @if (isset($cell['colspan'])) colspan="{{ $cell['colspan'] }}"@endif>{!! $renderCell($cell) !!}</td>
                                                                                @endif
                                                                            @endforeach
                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>

                                                    <div class="node__links">
                                                        <ul class="links inline"><li class="statistics-counter">1054 views</li></ul>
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
