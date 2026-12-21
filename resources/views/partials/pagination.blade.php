@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-col items-center justify-between gap-4 sm:flex-row">
        <p class="font-body text-body-sm text-on-surface-muted tabular-nums">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} {{ $label ?? 'data' }}
        </p>

        <div class="flex flex-wrap items-center justify-center gap-1">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" class="cursor-not-allowed rounded-lg border border-outline px-3 py-2 font-label text-label-md text-on-surface-muted opacity-50">Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="rounded-lg border border-outline-strong bg-surface-card px-3 py-2 font-label text-label-md text-primary transition-colors duration-150 hover:bg-primary-container">Sebelumnya</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 py-2 font-label text-label-md text-on-surface-muted">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="rounded-lg bg-primary px-3.5 py-2 font-label text-label-md text-on-primary tabular-nums">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="rounded-lg border border-outline bg-surface-card px-3.5 py-2 font-label text-label-md text-on-surface transition-colors duration-150 hover:border-outline-strong hover:text-primary tabular-nums">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="rounded-lg border border-outline-strong bg-surface-card px-3 py-2 font-label text-label-md text-primary transition-colors duration-150 hover:bg-primary-container">Berikutnya</a>
            @else
                <span aria-disabled="true" class="cursor-not-allowed rounded-lg border border-outline px-3 py-2 font-label text-label-md text-on-surface-muted opacity-50">Berikutnya</span>
            @endif
        </div>
    </nav>
@endif
