
@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation">
        <div style="display: flex; justify-content: center; align-items: center; gap: 6px; flex-wrap: wrap;">

            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <span style="padding: 8px 12px; color: #94a3b8;">
                    &laquo; Previous
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}"
                   style="padding: 8px 12px; border-radius: 6px; text-decoration: none;">
                    &laquo; Previous
                </a>
            @endif

            {{-- Nomor halaman --}}
            @foreach ($elements as $element)

                @if (is_string($element))
                    <span style="padding: 8px 10px;">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span style="background: #17365d; color: white; padding: 8px 12px; border-radius: 6px;">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                               style="padding: 8px 12px; border-radius: 6px; text-decoration: none;">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif

            @endforeach

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}"
                   style="padding: 8px 12px; border-radius: 6px; text-decoration: none;">
                    Next &raquo;
                </a>
            @else
                <span style="padding: 8px 12px; color: #94a3b8;">
                    Next &raquo;
                </span>
            @endif

        </div>
    </nav>
@endif
