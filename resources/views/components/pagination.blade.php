@props(['paginator'])

@if ($paginator->hasPages())
    <nav aria-label="Navigasi halaman" class="flex flex-wrap items-center justify-between gap-4 pt-2">
        <p class="font-body text-body-md text-light-on-surface-variant tabular-nums">
            Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}
        </p>

        <div class="flex flex-wrap items-center gap-2">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" class="px-3 py-1.5 rounded border border-light-outline-variant font-label text-label-md text-light-on-surface-variant opacity-50 cursor-not-allowed">Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="px-3 py-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest font-label text-label-md text-light-primary hover:bg-light-surface-container-low transition-colors duration-state-change">Sebelumnya</a>
            @endif

            @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
                @if ($page === $paginator->currentPage())
                    <span aria-current="page" class="px-3 py-1.5 rounded bg-light-primary text-light-on-primary font-label text-label-md tabular-nums">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="px-3 py-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest font-label text-label-md text-light-primary hover:bg-light-surface-container-low transition-colors duration-state-change tabular-nums">{{ $page }}</a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="px-3 py-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest font-label text-label-md text-light-primary hover:bg-light-surface-container-low transition-colors duration-state-change">Berikutnya</a>
            @else
                <span aria-disabled="true" class="px-3 py-1.5 rounded border border-light-outline-variant font-label text-label-md text-light-on-surface-variant opacity-50 cursor-not-allowed">Berikutnya</span>
            @endif
        </div>
    </nav>
@endif
