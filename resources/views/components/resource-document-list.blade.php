@props([
    'documents' => [],
    'routeName' => null,
    'page' => 0,
    'lastPage' => 0,
    'dateField' => 'views-field-created',
])

{{-- Live-style downloadable document listing shared by Resources subpages. --}}
<div class="view-content">
    @foreach ($documents as $document)
        @php
            $fileClass = match ($document['type'] ?? 'pdf') {
                'image' => 'file--mime-image-jpeg file--image',
                'docx' => 'file--mime-application-vnd-openxmlformats-officedocument-wordprocessingml-document file--x-office-document',
                default => 'file--mime-application-pdf file--application-pdf',
            };
        @endphp
        <div class="downloadable-documents views-row">
            <div class="views-field {{ $dateField }}"><span class="field-content">{{ $document['date'] }}</span></div>
            <div class="views-field views-field-field-mt-document">
                <div class="field-content">
                    <table data-striping="1">
                        <thead>
                            <tr>
                                <th>Attachment</th>
                                <th>Size</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="odd">
                                <td>
                                    <span class="file {{ $fileClass }}">
                                        <a href="#" title="{{ $document['title'] }}">{{ $document['title'] }}</a>
                                    </span>
                                </td>
                                <td>{{ $document['size'] }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endforeach
</div>

@if ($routeName && $lastPage > 0)
    <nav class="pager" role="navigation" aria-labelledby="pagination-heading">
        <h4 id="pagination-heading" class="visually-hidden">Pagination</h4>
        <ul class="pager__items js-pager__items">
            @if ($page > 0)
                <li class="pager__item pager__item--first">
                    <a href="{{ route($routeName, ['page' => 0]) }}" title="Go to first page">
                        <span class="visually-hidden">First page</span>
                        <span aria-hidden="true">&laquo; First</span>
                    </a>
                </li>
                <li class="pager__item pager__item--previous">
                    <a href="{{ route($routeName, ['page' => $page - 1]) }}" title="Go to previous page" rel="prev">
                        <span class="visually-hidden">Previous page</span>
                        <span aria-hidden="true">&lt; Previous</span>
                    </a>
                </li>
            @endif

            @for ($p = 0; $p <= $lastPage; $p++)
                <li class="pager__item {{ $p === $page ? 'is-active' : '' }}">
                    <a href="{{ route($routeName, ['page' => $p]) }}" title="{{ $p === $page ? 'Current page' : 'Go to page ' . ($p + 1) }}">
                        <span class="visually-hidden">{{ $p === $page ? 'Current page' : 'Page' }}</span>{{ $p + 1 }}
                    </a>
                </li>
            @endfor

            @if ($page < $lastPage)
                <li class="pager__item pager__item--next">
                    <a href="{{ route($routeName, ['page' => $page + 1]) }}" title="Go to next page" rel="next">
                        <span class="visually-hidden">Next page</span>
                        <span aria-hidden="true">Next &gt;</span>
                    </a>
                </li>
                <li class="pager__item pager__item--last">
                    <a href="{{ route($routeName, ['page' => $lastPage]) }}" title="Go to last page">
                        <span class="visually-hidden">Last page</span>
                        <span aria-hidden="true">Last &#187;</span>
                    </a>
                </li>
            @endif
        </ul>
    </nav>
@endif
