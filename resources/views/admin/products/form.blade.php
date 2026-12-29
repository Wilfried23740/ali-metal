@php
    $options = fn (string $enum) => collect($enum::cases())->mapWithKeys(fn ($case) => [$case->value => Str::ucfirst($case->label())]);
    $selected = array_map(strval(...), is_array(old('services')) ? array_filter(old('services'), is_scalar(...)) : ($errors->any() ? [] : $linked));
@endphp

<x-layouts.admin :title="$product->exists ? $product->name : 'Nouvel article'" :back="[route('admin.products.index'), 'Articles et prix']">
    <x-slot:actions>
        @if ($product->exists)
            <div class="flex flex-wrap gap-3">
                @if ($product->is_published)<x-ui.button size="sm" variant="outline" :href="route('products.show', $product->slug)" target="_blank">Voir sur le site</x-ui.button>@endif
                <x-admin.delete :action="route('admin.products.destroy', $product)" title="Supprimer cet article ?">Les listes déjà envoyées par les clients gardent son nom et son prix.</x-admin.delete>
            </div>
        @endif
    </x-slot:actions>
    @if ($categories->isEmpty())
        <p class="border border-line bg-white p-4">Créez d'abord une famille d'articles. <a href="{{ route('admin.categories.create') }}" class="font-bold underline">Ajouter une famille</a></p>
    @else
    <x-admin.form :action="$product->exists ? route('admin.products.update', $product) : route('admin.products.store')" :method="$product->exists ? 'put' : 'post'" files class="max-w-4xl">
        <x-admin.panel title="Article">
            <div class="grid gap-5 sm:grid-cols-2">
                <x-ui.field name="name" label="Nom" :value="$product->name" maxlength="120"/>
                <x-ui.field name="reference" label="Référence" :value="$product->reference" optional maxlength="60"/>
            </div>
            <x-ui.field name="product_category_id" label="Famille" :options="$categories" :value="$product->product_category_id"/>
            <x-ui.field name="summary" label="Résumé" :value="$product->summary" maxlength="200" hint="Matière, dimensions, usage principal."/>
            <x-ui.field name="description" label="Description" type="textarea" rows="5" :value="$product->description" optional maxlength="5000"/>
        </x-admin.panel>
        <x-admin.panel title="Prix et disponibilité">
            <div class="grid gap-5 sm:grid-cols-2" x-data="{ type: '{{ is_string(old('price_type')) ? e(old('price_type')) : $product->price_type?->value }}' }">
                <x-ui.field name="price_type" label="Type de prix" :options="$options(\App\Enums\PriceType::class)" :value="$product->price_type?->value" @change="type = $event.target.value"/>
                <x-ui.field name="unit" label="Unité de vente" :options="$options(\App\Enums\ProductUnit::class)" :value="$product->unit?->value"/>
                <div x-show="type !== 'on_request'"><x-ui.field name="price" label="Prix en FCFA" type="number" min="1" step="1" inputmode="numeric" :value="$product->price" ::required="type !== 'on_request'" ::disabled="type === 'on_request'"/></div>
                <x-ui.field name="availability" label="Disponibilité" :options="$options(\App\Enums\Availability::class)" :value="$product->availability?->value"/>
            </div>
        </x-admin.panel>
        <x-admin.panel title="Image" hint="Sans photo, le site affiche un dessin.">
            <x-admin.image-field :picture="$product->picture()" :demo="$product->image_is_demo"/>
            <x-ui.field name="image_alt" label="Description de l'image" :value="$product->image_alt" optional maxlength="200"/>
        </x-admin.panel>
        <x-admin.panel title="Prestations liées" hint="L'article apparaît sur la page de ces prestations.">
            <fieldset><legend class="sr-only">Prestations liées</legend>
                <div class="grid sm:grid-cols-2">
                    @foreach ($services as $id => $name)
                        <label class="flex min-h-11 items-center gap-3 font-semibold"><input type="checkbox" name="services[]" value="{{ $id }}" @checked(in_array((string) $id, $selected, true)) class="size-5 accent-coal">{{ $name }}</label>
                    @endforeach
                </div>
            </fieldset>
        </x-admin.panel>
        <x-admin.panel title="Publication">
            <x-ui.checkbox name="is_published" label="Visible sur le site" :checked="$product->is_published"/>
            <x-ui.checkbox name="is_featured" label="Mettre en avant" :checked="$product->is_featured" hint="À l'accueil et sur les pages des prestations liées."/>
            <x-ui.checkbox name="is_demo" label="Article d'exemple" :checked="$product->is_demo" hint="Signalé dans l'administration seulement, et masqué aux moteurs de recherche. À décocher quand l'article et son prix sont réels."/>
            <div class="max-w-40"><x-ui.field name="sort_order" label="Ordre d'affichage" type="number" min="0" max="9999" :value="$product->sort_order"/></div>
        </x-admin.panel>
    </x-admin.form>
    @endif
</x-layouts.admin>
