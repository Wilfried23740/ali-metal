@php
    $canonical = route('projects.index', array_filter(['categorie' => $current?->slug, 'page' => $projects->currentPage() > 1 ? $projects->currentPage() : null]));
@endphp

<x-layouts.public :title="$current ? 'Réalisations : '.$current->name : 'Nos réalisations'" description="Portails, fenêtres, façades vitrées, garde-corps et structures : parcourez notre portfolio d'ouvrages en aluminium, métal et verre." :$canonical
    :noindex="$projects->isEmpty() || $projects->every('is_demo')">
    <x-public.page-header title="Nos réalisations">Parcourez les ouvrages par métier.</x-public.page-header>

    <div class="shell py-10 md:py-14">
        @if ($categories->count() > 1)
            <nav aria-label="Filtrer par catégorie" class="flex flex-wrap gap-2">
                @foreach ($categories->prepend(null) as $category)
                    <a href="{{ route('projects.index', $category ? ['categorie' => $category->slug] : []) }}" @if ($category?->id === $current?->id) aria-current="true" @endif
                       class="inline-flex min-h-11 items-center rounded-sm border border-steel px-4 font-semibold transition-colors hover:border-coal hover:bg-white aria-[current=true]:border-coal aria-[current=true]:bg-coal aria-[current=true]:text-paper">{{ $category->name ?? 'Toutes' }}</a>
                @endforeach
            </nav>
        @endif

        @if ($projects->isEmpty())
            <p class="py-16 text-lg">Aucune réalisation publiée ici pour le moment. <a href="{{ route('quote') }}" class="font-bold text-brand-dark underline">Parlez-nous de votre projet</a>.</p>
        @else
            {{-- La grande photo demande au moins trois réalisations dans son groupe. --}}
            <ul class="portfolio mt-8">
                @foreach ($projects as $project)
                    @php($large = $loop->index % 6 === 0 && $loop->remaining >= 2)
                    <x-public.project-tile :$project :level="2" :$large :class="$large ? 'is-large' : ''" :sizes="$large ? '(min-width: 64rem) 52rem, 100vw' : '(min-width: 64rem) 27rem, (min-width: 40rem) 50vw, 100vw'"/>
                @endforeach
            </ul>
            {{ $projects->links('public.partials.pagination') }}
        @endif
    </div>
    <x-public.call-to-action/>
</x-layouts.public>
