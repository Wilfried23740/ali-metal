<x-layouts.admin title="Prestations">
    <x-slot:actions><x-ui.button size="sm" :href="route('admin.services.create')">Ajouter une prestation</x-ui.button></x-slot:actions>
    <p class="mb-4 text-steel-dark">Les prestations servent aussi de catégories aux réalisations.</p>
    <ul class="divide-y divide-line border border-line bg-white">
        @forelse ($services as $service)
            <li class="relative flex flex-wrap items-center gap-4 p-4 hover:bg-paper">
                <x-admin.thumb :picture="$service->picture()"/>
                <div class="min-w-0 flex-1 basis-40">
                    <p class="font-bold"><a href="{{ route('admin.services.edit', $service) }}" class="after:absolute after:inset-0 hover:underline">{{ $service->name }}</a></p>
                    <p class="text-sm text-steel-dark">Ordre {{ $service->sort_order }}, {{ trans_choice('{0} aucune réalisation|{1} 1 réalisation|[2,*] :count réalisations', $service->projects_count) }}</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    @if ($service->image_is_demo)<x-ui.badge tone="demo">Image de démonstration</x-ui.badge>@endif
                    <x-admin.state :published="$service->is_published"/>
                </div>
            </li>
        @empty
            <li class="p-4 text-steel-dark">Aucune prestation.</li>
        @endforelse
    </ul>
</x-layouts.admin>
