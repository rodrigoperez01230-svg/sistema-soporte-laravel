@if ($paginator->hasPages())
    <nav class="pager" aria-label="Paginación">
        <span class="muted">
            Página {{ $paginator->currentPage() }} de {{ $paginator->lastPage() }}
            · {{ $paginator->total() }} registros
        </span>

        <div class="pager-links">
            @if ($paginator->onFirstPage())
                <span class="pager-link disabled">Anterior</span>
            @else
                <a class="pager-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">Anterior</a>
            @endif

            @if ($paginator->hasMorePages())
                <a class="pager-link" href="{{ $paginator->nextPageUrl() }}" rel="next">Siguiente</a>
            @else
                <span class="pager-link disabled">Siguiente</span>
            @endif
        </div>
    </nav>
@endif
