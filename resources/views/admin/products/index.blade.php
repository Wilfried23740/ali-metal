<x-layouts.admin title="Articles et prix">
    <x-slot:actions>
        <div class="flex flex-wrap gap-3">
            <x-ui.button size="sm" variant="outline" :href="route('admin.categories.index')">Gérer les familles</x-ui.button>
            <x-ui.button size="sm" :href="route('admin.products.create')">Ajouter un article</x-ui.button>
        </div>
    </x-slot:actions>
    <form method="get" class="mb-4 flex flex-wrap items-end gap-3">
        <label class="min-w-48 flex-1 text-sm font-bold sm:max-w-xs">Rechercher<input type="search" name="q" value="{{ $search }}" maxlength="80" class="control mt-1 font-normal"></label>
        <label class="min-w-48 flex-1 text-sm font-bold sm:max-w-xs">Famille<select name="famille" class="control mt-1 font-normal"><option value="">Toutes</option>@foreach ($categories as $id => $name)<option value="{{ $id }}" @selected($id === $family)>{{ $name }}</option>@endforeach</select></label>
        <x-ui.button type="submit" variant="dark">Filtrer</x-ui.button>
    </form>
    @error('prices.*')<x-ui.alert tone="danger" class="mb-4">{{ $message }}</x-ui.alert>@enderror

    @if ($products->isEmpty())
        <p class="border border-line bg-white p-4 text-steel-dark">Aucun article ne correspond.</p>
    @else
        <p class="mb-3 text-steel-dark">Modifiez les prix directement dans la liste, puis enregistrez-les ensemble.</p>
        <form method="post" action="{{ route('admin.products.prices') }}" x-data="{ changed: false }" @input="changed = true">
            @csrf @method('patch')
            <ul class="divide-y divide-line border border-line bg-white">
                @foreach ($products as $product)
                    <li class="flex flex-wrap items-center gap-x-4 gap-y-3 p-4">
                        <x-admin.thumb :picture="$product->picture()" class="max-sm:hidden"/>
                        <div class="min-w-0 flex-1 basis-52">
                            <a href="{{ route('admin.products.edit', $product) }}" class="font-bold underline">{{ $product->name }}</a>
                            <p class="text-sm text-steel-dark">{{ $product->category->name }}@if ($product->price_updated_on), prix du {{ $product->price_updated_on->format('d/m/Y') }}@endif</p>
                            <div class="mt-1 flex flex-wrap gap-2">
                                @if ($product->is_demo)<x-ui.badge tone="demo">Exemple</x-ui.badge>@endif
                                <x-admin.state :published="$product->is_published"/>
                                <x-ui.badge :tone="$product->availability->tone()">{{ $product->availability->label() }}</x-ui.badge>
                            </div>
                        </div>
                        <div class="w-full sm:w-56">
                            @if ($product->price === null)
                                <p class="font-semibold">Prix sur demande</p>
                            @else
                                <label class="flex items-center gap-2 text-sm"><span class="sr-only">Prix de {{ $product->name }} en FCFA</span>
                                    <input type="number" name="prices[{{ $product->id }}]" value="{{ is_scalar($old = old("prices.$product->id", $product->price)) ? $old : '' }}" min="1" max="{{ \App\Http\Requests\Admin\ProductRequest::MAX_PRICE }}" step="1" required inputmode="numeric" class="control max-w-36 text-right tabular-nums">
                                    <span class="whitespace-nowrap">FCFA / {{ $product->unit->label() }}</span></label>
                                @if ($product->price_type === \App\Enums\PriceType::From)<p class="mt-1 text-sm text-steel-dark">Affiché « À partir de »</p>@endif
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
            <div class="sticky bottom-0 -mx-5 border-t border-line bg-paper px-5 py-4 md:mx-0 md:px-0"><x-ui.button type="submit" ::disabled="! changed">Enregistrer les prix</x-ui.button></div>
        </form>
        {{ $products->links('admin.pagination') }}
    @endif
</x-layouts.admin>
