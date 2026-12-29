@php
    $canonical = route('products.index', array_filter(['famille' => $current?->slug, 'page' => $products->currentPage() > 1 ? $products->currentPage() : null]));
@endphp

<x-layouts.public :title="$current ? 'Matériaux : '.$current->name : 'Matériaux et prix'" :description="$current?->description ?: 'Profilés aluminium, vitrages, miroirs, accessoires et joints vendus en boutique. Consultez les prix et préparez votre liste.'" :$canonical
    :noindex="$search !== '' || $products->isEmpty() || $products->every('is_demo')">
    <x-public.page-header title="Matériaux" motif="aluminium">Consultez les articles de la boutique, préparez votre liste et envoyez-la nous. Le paiement se fait en boutique.
        <x-slot:actions>
            <form method="get" action="{{ route('products.index') }}" role="search" class="flex max-w-xl gap-2">
                @if ($current)<input type="hidden" name="famille" value="{{ $current->slug }}">@endif
                <label for="recherche" class="sr-only">Rechercher un article</label>
                <input type="search" id="recherche" name="q" value="{{ $search }}" maxlength="80" placeholder="Verre, roulette, serrure…" class="control border-white!">
                <x-ui.button type="submit" class="shrink-0">Rechercher</x-ui.button>
            </form>
        </x-slot:actions>
    </x-public.page-header>

    <div class="shell py-8 md:py-12">
        @if ($categories->count() > 1)
            <nav aria-label="Filtrer par famille" class="flex flex-wrap gap-2">
                @foreach ($categories->prepend(null) as $category)
                    <a href="{{ route('products.index', array_filter(['famille' => $category?->slug, 'q' => $search])) }}" @if ($category?->id === $current?->id) aria-current="true" @endif
                       class="inline-flex min-h-11 items-center rounded-sm border border-steel px-4 font-semibold transition-colors hover:border-coal hover:bg-white aria-[current=true]:border-coal aria-[current=true]:bg-coal aria-[current=true]:text-paper">{{ $category->name ?? 'Tous' }}</a>
                @endforeach
            </nav>
        @endif

        @if ($products->isEmpty())
            <p class="py-16 text-lg">
                {{ $search !== '' ? "Aucun article ne correspond à « $search »." : 'Aucun article publié ici pour le moment.' }}
                <a href="{{ route('quote') }}" class="font-bold text-brand-dark underline">Demandez-le nous</a>@if ($search !== '' || $current) ou <a href="{{ route('products.index') }}" class="font-bold text-brand-dark underline">voyez tous les articles</a>@endif.
            </p>
        @else
            <x-public.price-notice class="mt-6"/>
            <h2 class="sr-only">Articles</h2>
            <div class="mt-6 grid grid-cols-2 gap-3 md:gap-6 lg:grid-cols-4">
                @foreach ($products as $product)
                    <x-public.product-card :$product/>
                @endforeach
            </div>
            {{ $products->links('public.partials.pagination') }}
        @endif
    </div>
    <x-public.call-to-action title="Vous préférez nous confier la fabrication et la pose ?"/>
</x-layouts.public>
