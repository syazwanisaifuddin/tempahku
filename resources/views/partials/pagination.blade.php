@if ($paginator->hasPages())
    <nav class="flex items-center justify-between text-sm" aria-label="Pagination">
        <p class="text-slate-500">Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}</p>
        <div class="flex gap-2">
            @if ($paginator->onFirstPage())
                <span class="btn-secondary pointer-events-none opacity-50">Previous</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="btn-secondary">Previous</a>
            @endif
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="btn-secondary">Next</a>
            @else
                <span class="btn-secondary pointer-events-none opacity-50">Next</span>
            @endif
        </div>
    </nav>
@endif
