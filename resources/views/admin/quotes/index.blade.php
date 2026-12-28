<x-layouts.admin title="Demandes">
    <nav aria-label="Filtrer par statut" class="mb-4 flex flex-wrap gap-2">
        @foreach ([null, ...\App\Enums\QuoteStatus::cases()] as $case)
            <a href="{{ route('admin.quotes.index', array_filter(['statut' => $case?->value, 'q' => $search])) }}" @if ($case === $status) aria-current="true" @endif
               class="inline-flex min-h-11 items-center gap-2 rounded-sm border border-line bg-white px-3 text-sm font-semibold hover:border-coal aria-[current=true]:border-coal aria-[current=true]:bg-coal aria-[current=true]:text-paper">{{ $case?->label() ?? 'Toutes' }} <span class="tabular-nums opacity-80">{{ $case ? $counts[$case->value] ?? 0 : $counts->sum() }}</span></a>
        @endforeach
    </nav>
    <form method="get" class="mb-4 flex max-w-xl gap-3">
        @if ($status)<input type="hidden" name="statut" value="{{ $status->value }}">@endif
        <label class="flex-1"><span class="sr-only">Rechercher une demande</span><input type="search" name="q" value="{{ $search }}" maxlength="80" placeholder="Nom, téléphone, ville, référence" class="control"></label>
        <x-ui.button type="submit" variant="dark">Rechercher</x-ui.button>
    </form>
    @if ($quotes->isEmpty())
        <p class="border border-line bg-white p-4 text-steel-dark">{{ $status || $search !== '' ? 'Aucune demande ne correspond.' : 'Aucune demande pour le moment.' }}</p>
    @else
        <ul class="divide-y divide-line border border-line bg-white">@foreach ($quotes as $quote)@include('admin.quotes.row')@endforeach</ul>
        {{ $quotes->links('admin.pagination') }}
    @endif
</x-layouts.admin>
