@if ($paginator->hasPages())
    <nav class="projects-pagination" role="navigation" aria-label="Pagination Navigation">
        <ul class="projects-pagination-list">
            @if ($paginator->onFirstPage())
                <li class="projects-page-item disabled" aria-disabled="true">
                    <span class="projects-page-link" aria-hidden="true"><i class="fas fa-chevron-left"></i></span>
                </li>
            @else
                <li class="projects-page-item">
                    <a class="projects-page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                </li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="projects-page-item disabled" aria-disabled="true"><span class="projects-page-link">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="projects-page-item active" aria-current="page">
                                <span class="projects-page-link">{{ $page }}</span>
                            </li>
                        @else
                            <li class="projects-page-item">
                                <a class="projects-page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li class="projects-page-item">
                    <a class="projects-page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
            @else
                <li class="projects-page-item disabled" aria-disabled="true">
                    <span class="projects-page-link" aria-hidden="true"><i class="fas fa-chevron-right"></i></span>
                </li>
            @endif
        </ul>
    </nav>
@endif
