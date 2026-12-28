<x-layouts.admin title="Réalisations">
    <x-slot:actions><x-ui.button size="sm" :href="route('admin.projects.create')">Ajouter une réalisation</x-ui.button></x-slot:actions>
    <ul class="divide-y divide-line border border-line bg-white">
        @forelse ($projects as $project)
            <li class="relative flex flex-wrap items-center gap-4 p-4 hover:bg-paper">
                <x-admin.thumb :picture="$project->cover?->picture()"/>
                <div class="min-w-0 flex-1 basis-40">
                    <p class="font-bold"><a href="{{ route('admin.projects.edit', $project) }}" class="after:absolute after:inset-0 hover:underline">{{ $project->title }}</a></p>
                    <p class="text-sm text-steel-dark">{{ $project->service->name }}, {{ trans_choice('{0} aucune photo|{1} 1 photo|[2,*] :count photos', $project->images_count) }}</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    @if ($project->is_demo)<x-ui.badge tone="demo">Exemple</x-ui.badge>@endif
                    @if ($project->is_featured)<x-ui.badge tone="info">À l'accueil</x-ui.badge>@endif
                    <x-admin.state :published="$project->is_published"/>
                </div>
            </li>
        @empty
            <li class="p-4 text-steel-dark">Aucune réalisation pour le moment.</li>
        @endforelse
    </ul>
    {{ $projects->links('admin.pagination') }}
</x-layouts.admin>
