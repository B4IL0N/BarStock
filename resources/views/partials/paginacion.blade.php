@if ($paginador->hasPages())
    <nav class="paginacion">
        @if ($paginador->onFirstPage())
            <span class="deshabilitado">&laquo; Anterior</span>
        @else
            <a href="{{ $paginador->previousPageUrl() }}">&laquo; Anterior</a>
        @endif

        <span>Página {{ $paginador->currentPage() }} de {{ $paginador->lastPage() }}</span>

        @if ($paginador->hasMorePages())
            <a href="{{ $paginador->nextPageUrl() }}">Siguiente &raquo;</a>
        @else
            <span class="deshabilitado">Siguiente &raquo;</span>
        @endif
    </nav>
@endif
