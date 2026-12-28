<x-layouts.admin title="Familles d'articles" :back="[route('admin.products.index'), 'Articles et prix']">
    <x-slot:actions><x-ui.button size="sm" :href="route('admin.categories.create')">Ajouter une famille</x-ui.button></x-slot:actions>
    <ul class="divide-y divide-line border border-line bg-white">
        @forelse ($categories as $category)
            <li class="relative flex flex-wrap items-center justify-between gap-3 p-4 hover:bg-paper">
                <div><p class="font-bold"><a href="{{ route('admin.categories.edit', $category) }}" class="after:absolute after:inset-0 hover:underline">{{ $category->name }}</a></p>
                    <p class="text-sm text-steel-dark">Ordre {{ $category->sort_order }}, {{ trans_choice('{0} aucun article|{1} 1 article|[2,*] :count articles', $category->products_count) }}</p></div>
                <div class="flex gap-2">@if ($category->is_demo)<x-ui.badge tone="demo">Exemple</x-ui.badge>@endif<x-admin.state :published="$category->is_published"/></div>
            </li>
        @empty
            <li class="p-4 text-steel-dark">Aucune famille. Créez-en une avant d'ajouter des articles.</li>
        @endforelse
    </ul>
</x-layouts.admin>
