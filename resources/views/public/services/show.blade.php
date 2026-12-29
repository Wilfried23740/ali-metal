@php($trail = ['Accueil' => route('home'), 'Prestations' => route('services.index')])

<x-layouts.public :title="$service->seo_title ?: $service->name" :description="$service->seo_description ?: $service->summary" :image="$service->image_is_demo ? null : $service->picture()"
    :schema="[\App\Support\Seo::breadcrumbs($trail + [$service->name => route('services.show', $service->slug)])]">
    <x-public.page-header :title="$service->name" :$trail :picture="$service->picture()" :alt="$service->image_alt" :drawing="$service->drawing()">
        {{ $service->summary }}
        <x-slot:actions><x-ui.button :href="route('quote', ['prestation' => $service->slug]).'#devis'">Demander un devis</x-ui.button></x-slot:actions>
    </x-public.page-header>

    <section class="shell grid gap-8 py-14 md:py-20 lg:gap-16 {{ $service->works ? 'lg:grid-cols-[1.1fr_1fr]' : '' }}">
        <div class="max-w-2xl whitespace-pre-line text-lg leading-relaxed">{{ $service->description }}</div>
        @if ($service->works)
            <div>
                <h2 class="text-xl font-extrabold">Types de travaux</h2>
                <ul class="mt-3 grid border-t border-line sm:grid-cols-2 sm:gap-x-8">
                    @foreach ($service->works as $work)
                        <li class="flex items-center gap-3 border-b border-line py-3 font-semibold"><span class="size-2 shrink-0 rotate-45 bg-brand" aria-hidden="true"></span>{{ $work }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </section>

    @if ($projects->isNotEmpty())
        <section class="bg-white py-14 md:py-20">
            <div class="shell">
                <div class="flex flex-wrap items-end justify-between gap-6">
                    <x-public.heading title="Réalisations associées"/>
                    <x-ui.button :href="route('projects.index', ['categorie' => $service->slug])" variant="outline">Voir la catégorie</x-ui.button>
                </div>
                <div class="mt-8"><x-public.project-row :$projects/></div>
            </div>
        </section>
    @endif

    @if ($products->isNotEmpty())
        <section class="shell py-14 md:py-20">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <x-public.heading title="Matériaux utilisés">Vous faites le travail vous-même ? Ces articles sont vendus en boutique.</x-public.heading>
                <x-ui.button :href="route('products.index')" variant="outline">Voir tous les matériaux</x-ui.button>
            </div>
            <div class="mt-8 grid grid-cols-2 gap-3 md:gap-6 lg:grid-cols-4">
                @foreach ($products as $product)<x-public.product-card :$product/>@endforeach
            </div>
        </section>
    @endif
    <x-public.call-to-action/>
</x-layouts.public>
