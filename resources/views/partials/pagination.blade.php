@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman arsip" class="flex flex-wrap items-center justify-between gap-3 text-sm">
        <p class="text-muted">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</p>

        <ul class="flex flex-wrap items-center gap-1.5">
            <li>
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true" class="inline-flex min-h-11 min-w-11 cursor-not-allowed items-center justify-center rounded-md border border-rule bg-gray-200 px-3 text-muted" aria-label="Halaman sebelumnya">
                        <span class="sm:hidden" aria-hidden="true">&lsaquo;</span>
                        <span class="hidden sm:inline">Sebelumnya</span>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn btn-secondary min-w-11 px-3" aria-label="Halaman sebelumnya">
                        <span class="sm:hidden" aria-hidden="true">&lsaquo;</span>
                        <span class="hidden sm:inline">Sebelumnya</span>
                    </a>
                @endif
            </li>

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li>
                        <span class="inline-flex min-h-11 min-w-8 items-center justify-center px-1 text-muted" aria-hidden="true">{{ $element }}</span>
                    </li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-md border border-forest bg-forest px-3 font-semibold tabular-nums text-white">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-md border border-rule bg-sheet px-3 tabular-nums text-ink transition-colors hover:border-muted/50 hover:bg-paper" aria-label="Ke halaman {{ $page }}">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn btn-secondary min-w-11 px-3" aria-label="Halaman berikutnya">
                        <span class="sm:hidden" aria-hidden="true">&rsaquo;</span>
                        <span class="hidden sm:inline">Berikutnya</span>
                    </a>
                @else
                    <span aria-disabled="true" class="inline-flex min-h-11 min-w-11 cursor-not-allowed items-center justify-center rounded-md border border-rule bg-gray-200 px-3 text-muted" aria-label="Halaman berikutnya">
                        <span class="sm:hidden" aria-hidden="true">&rsaquo;</span>
                        <span class="hidden sm:inline">Berikutnya</span>
                    </span>
                @endif
            </li>
        </ul>
    </nav>
@endif
