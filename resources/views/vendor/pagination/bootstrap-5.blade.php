@if ($paginator->hasPages())
    <nav class="d-flex justify-items-center justify-content-between tbm-pagination-nav" aria-label="Navigasi Halaman">

        {{-- Mobile: Simple Prev/Next only --}}
        <div class="d-flex justify-content-between flex-fill d-sm-none">
            <ul class="pagination tbm-pagination mb-0">
                @if ($paginator->onFirstPage())
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link">
                            <i class="fa-solid fa-chevron-left" style="font-size:11px;line-height:1;vertical-align:middle;"></i>
                            <span>{{ __('pagination.previous') }}</span>
                        </span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">
                            <i class="fa-solid fa-chevron-left" style="font-size:11px;line-height:1;vertical-align:middle;"></i>
                            <span>{{ __('pagination.previous') }}</span>
                        </a>
                    </li>
                @endif

                @if ($paginator->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">
                            <span>{{ __('pagination.next') }}</span>
                            <i class="fa-solid fa-chevron-right" style="font-size:11px;line-height:1;vertical-align:middle;"></i>
                        </a>
                    </li>
                @else
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link">
                            <span>{{ __('pagination.next') }}</span>
                            <i class="fa-solid fa-chevron-right" style="font-size:11px;line-height:1;vertical-align:middle;"></i>
                        </span>
                    </li>
                @endif
            </ul>
        </div>

        {{-- Desktop: Full Pagination --}}
        <div class="d-none flex-sm-fill d-sm-flex align-items-sm-center justify-content-sm-between">

            {{-- Info teks kiri --}}
            <div>
                <p class="text-secondary mb-0" style="font-size: 0.8rem;">
                    Menampilkan
                    <span class="fw-semibold text-dark">{{ $paginator->firstItem() }}</span>
                    &ndash;
                    <span class="fw-semibold text-dark">{{ $paginator->lastItem() }}</span>
                    dari
                    <span class="fw-semibold text-dark">{{ $paginator->total() }}</span>
                    data
                </p>
            </div>

            {{-- Pagination links kanan --}}
            <div>
                <ul class="pagination tbm-pagination mb-0">

                    {{-- Previous --}}
                    @if ($paginator->onFirstPage())
                        <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                            <span class="page-link" aria-hidden="true">
                                <i class="fa-solid fa-chevron-left" style="font-size:11px;line-height:1;vertical-align:middle;flex-shrink:0;"></i>
                                <span>Sebelumnya</span>
                            </span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')">
                                <i class="fa-solid fa-chevron-left" style="font-size:11px;line-height:1;vertical-align:middle;flex-shrink:0;"></i>
                                <span>Sebelumnya</span>
                            </a>
                        </li>
                    @endif

                    {{-- Page Numbers --}}
                    @foreach ($elements as $element)
                        @if (is_string($element))
                            <li class="page-item disabled" aria-disabled="true">
                                <span class="page-link">{{ $element }}</span>
                            </li>
                        @endif

                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <li class="page-item active" aria-current="page">
                                        <span class="page-link">{{ $page }}</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                    </li>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next --}}
                    @if ($paginator->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')">
                                <span>Selanjutnya</span>
                                <i class="fa-solid fa-chevron-right" style="font-size:11px;line-height:1;vertical-align:middle;flex-shrink:0;"></i>
                            </a>
                        </li>
                    @else
                        <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                            <span class="page-link" aria-hidden="true">
                                <span>Selanjutnya</span>
                                <i class="fa-solid fa-chevron-right" style="font-size:11px;line-height:1;vertical-align:middle;flex-shrink:0;"></i>
                            </span>
                        </li>
                    @endif

                </ul>
            </div>
        </div>

    </nav>
@endif
