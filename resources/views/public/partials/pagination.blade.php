@if ($paginator->hasPages())
    <nav aria-label="Pages" class="mt-14 flex flex-wrap items-center justify-between gap-4 border-t border-line pt-6">
        @if ($paginator->onFirstPage())<span></span>@else<x-ui.button :href="$paginator->previousPageUrl()" variant="outline" rel="prev">Page précédente</x-ui.button>@endif
        <p class="font-semibold">Page {{ $paginator->currentPage() }} sur {{ $paginator->lastPage() }}</p>
        @if ($paginator->hasMorePages())<x-ui.button :href="$paginator->nextPageUrl()" variant="outline" rel="next">Page suivante</x-ui.button>@else<span></span>@endif
    </nav>
@endif
