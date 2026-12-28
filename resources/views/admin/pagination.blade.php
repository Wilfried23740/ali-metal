@if ($paginator->hasPages())
    <nav aria-label="Pages" class="mt-6 flex flex-wrap items-center justify-between gap-4">
        @if ($paginator->onFirstPage())<span></span>@else<x-ui.button size="sm" :href="$paginator->previousPageUrl()" variant="outline" rel="prev">Page précédente</x-ui.button>@endif
        <p class="font-semibold">Page {{ $paginator->currentPage() }} sur {{ $paginator->lastPage() }}</p>
        @if ($paginator->hasMorePages())<x-ui.button size="sm" :href="$paginator->nextPageUrl()" variant="outline" rel="next">Page suivante</x-ui.button>@else<span></span>@endif
    </nav>
@endif
