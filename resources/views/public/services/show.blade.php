@php($trail = ['Accueil' => route('home'), 'Prestations' => route('services.index')])

<x-layouts.public :title="$service->seo_title ?: $service->name" :description="$service->seo_description ?: $service->summary" :image="$service->image_is_demo ? null : $service->picture()"
    :schema="[\App\Support\Seo::breadcrumbs($trail + [$service->name => route('services.show', $service->slug)])]">
    <x-public.page-header :title="$service->name" :$trail>{{ $service->summary }}</x-public.page-header>

    <section class="shell grid gap-10 py-12 md:py-20 lg:grid-cols-[1.2fr_1fr] lg:gap-16">
        <x-public.media :picture="$service->picture()" :alt="$service->image_alt" :demo="$service->image_is_demo" :drawing="$service->drawing()" eager sizes="(min-width: 64rem) 55vw, 100vw" class="aspect-[4/3] self-start"/>
        <div>
            <div class="whitespace-pre-line text-lg leading-relaxed">{{ $service->description }}</div>
            @if ($service->works)
                <h2 class="mt-8 text-xl font-extrabold">Types de travaux</h2>
                <ul class="mt-3 divide-y divide-line border-y border-line">
                    @foreach ($service->works as $work)
                        <li class="py-3">{{ $work }}</li>
                    @endforeach
                </ul>
            @endif
            <x-ui.button :href="route('contact', ['prestation' => $service->slug]).'#devis'" class="mt-8 w-full sm:w-auto">Demander un devis</x-ui.button>
        </div>
    </section>

    @if ($projects->isNotEmpty())
        <section class="bg-white py-16 md:py-24">
            <div class="shell">
                <div class="flex flex-wrap items-end justify-between gap-6">
                    <x-public.heading title="Réalisations associées"/>
                    <x-ui.button :href="route('projects.index', ['categorie' => $service->slug])" variant="outline">Voir la catégorie</x-ui.button>
                </div>
                <div class="mt-10 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($projects as $project)
                        <x-public.project-card :$project/>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($products->isNotEmpty())
        <section class="shell py-16 md:py-24">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <x-public.heading title="Matériaux utilisés">Vous faites le travail vous-même ? Ces articles sont vendus en boutique.</x-public.heading>
                <x-ui.button :href="route('products.index')" variant="outline">Voir tous les matériaux</x-ui.button>
            </div>
            <div class="mt-10 grid grid-cols-2 gap-3 md:gap-6 lg:grid-cols-4">
                @foreach ($products as $product)<x-public.product-card :$product/>@endforeach
            </div>
        </section>
    @endif
</x-layouts.public>
