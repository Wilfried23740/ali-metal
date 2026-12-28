@php
    $trail = ['Accueil' => route('home'), 'Matériaux' => route('products.index'), $product->category->name => route('products.index', ['famille' => $product->category->slug])];
    $step = $product->unit->isDivisible() ? '0.01' : '1';
@endphp

<x-layouts.public :title="$product->name" :description="$product->summary" :noindex="$product->is_demo" :image="$product->is_demo || $product->image_is_demo ? null : $product->picture()"
    :schema="$product->is_demo ? [] : [\App\Support\Seo::breadcrumbs($trail + [$product->name => route('products.show', $product->slug)]), \App\Support\Seo::product($product)]">
    <x-public.page-header :title="$product->name" :$trail>{{ $product->summary }}</x-public.page-header>

    <div class="shell grid gap-10 py-10 md:py-16 lg:grid-cols-2 lg:gap-16">
        <x-public.product-media :$product eager sizes="(min-width: 64rem) 50vw, 100vw" class="aspect-[4/3] self-start"/>
        <div>
            <div class="flex flex-wrap gap-2">
                <x-ui.badge :tone="$product->availability->tone()">{{ $product->availability->label() }}</x-ui.badge>
                @if ($product->is_demo)<x-ui.badge tone="demo">Exemple</x-ui.badge>@endif
            </div>
            <x-public.price :$product class="mt-4 text-3xl"/>
            @if ($product->price_updated_on)<p class="mt-2 text-sm text-steel-dark">Prix mis à jour le {{ $product->price_updated_on->translatedFormat('j F Y') }}</p>@endif

            <form method="post" action="{{ route('list.add', $product->slug) }}" class="mt-6 flex flex-wrap items-end gap-3">
                @csrf
                <div class="w-36"><x-ui.field name="quantity" :label="'Quantité ('.$product->unit->label().')'" type="number" value="1" :min="$step" :$step :max="\App\Services\MaterialList::MAX_QUANTITY" inputmode="decimal"/></div>
                <x-ui.button type="submit" class="flex-1 sm:flex-none">Ajouter à ma liste</x-ui.button>
            </form>
            @if ($quantity)<p class="mt-3 font-semibold">Déjà dans votre liste : {{ \App\Support\Money::quantity($quantity) }} {{ $product->unit->label() }}</p>@endif
            <x-public.price-notice :demo="$product->is_demo" class="mt-6"/>

            @if ($product->description)<div class="mt-8 whitespace-pre-line text-lg leading-relaxed">{{ $product->description }}</div>@endif
            @if ($product->reference)<p class="mt-6 text-steel-dark">Référence{{ "\u{00A0}" }}: <strong>{{ $product->reference }}</strong></p>@endif

            @if ($product->services->isNotEmpty())
                <div class="mt-10 border-t border-line pt-6">
                    <h2 class="text-xl font-extrabold">Vous préférez le faire poser{{ "\u{00A0}" }}?</h2>
                    <p class="mt-2 leading-relaxed text-steel-dark">Nous utilisons ce type d'article dans nos prestations.</p>
                    <ul class="mt-3">
                        @foreach ($product->services as $service)
                            <li><a href="{{ route('services.show', $service->slug) }}" class="inline-flex min-h-11 items-center font-bold text-copper-dark underline">{{ $service->name }}</a></li>
                        @endforeach
                    </ul>
                    <x-ui.button :href="route('contact', ['prestation' => $product->services->first()->slug]).'#devis'" variant="outline" class="mt-3">Demander un devis de pose</x-ui.button>
                </div>
            @endif
        </div>
    </div>

    @if ($similar->isNotEmpty())
        <section class="shell pb-16 md:pb-24">
            <x-public.heading title="Dans la même famille"/>
            <div class="mt-8 grid grid-cols-2 gap-3 md:gap-6 lg:grid-cols-4">
                @foreach ($similar as $other)<x-public.product-card :product="$other"/>@endforeach
            </div>
        </section>
    @endif
</x-layouts.public>
