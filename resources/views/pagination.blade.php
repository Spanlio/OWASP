@if ($paginator->hasPages())
    <nav class="inline" aria-label="Lapas">
        @if (! $paginator->onFirstPage())
            <a href="{{ $paginator->previousPageUrl() }}">« Iepriekšējā</a>
        @endif
        <span class="muted">{{ $paginator->currentPage() }}. lapa</span>
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}">Nākamā »</a>
        @endif
    </nav>
@endif
