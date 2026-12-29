<x-layouts.admin :title="$project->exists ? $project->title : 'Nouvelle réalisation'" :back="[route('admin.projects.index'), 'Réalisations']">
    <x-slot:actions>
        @if ($project->exists)
            <div class="flex flex-wrap gap-3">
                @if ($project->is_published)<x-ui.button size="sm" variant="outline" :href="route('projects.show', $project->slug)" target="_blank">Voir sur le site</x-ui.button>@endif
                <x-admin.delete :action="route('admin.projects.destroy', $project)" title="Supprimer cette réalisation ?">Toutes ses photos seront supprimées.</x-admin.delete>
            </div>
        @endif
    </x-slot:actions>
    <x-admin.form :action="$project->exists ? route('admin.projects.update', $project) : route('admin.projects.store')" :method="$project->exists ? 'put' : 'post'" files class="max-w-4xl">
        <x-admin.panel title="Contenu">
            <x-ui.field name="title" label="Titre" :value="$project->title" maxlength="150"/>
            <x-ui.field name="service_id" label="Catégorie" :options="$services" :value="$project->service_id"/>
            <x-ui.field name="description" label="Description" type="textarea" rows="6" :value="$project->description" maxlength="10000"/>
            <div class="grid gap-5 sm:grid-cols-2">
                <x-ui.field name="location" label="Lieu" :value="$project->location" optional maxlength="120" hint="Ville ou quartier, sans l'adresse du client."/>
                <x-ui.field name="completed_on" label="Date de fin" type="date" :value="$project->completed_on?->format('Y-m-d')" optional :max="today()->format('Y-m-d')"/>
            </div>
        </x-admin.panel>
        <x-admin.panel title="Ajouter des photos">
            <div x-data="{ names: [] }">
                <x-ui.field name="photos[]" label="Photos" type="file" optional multiple :accept="\App\Http\Requests\Admin\Concerns\ImageRules::ACCEPT" @change="names = [...$event.target.files].map(file => file.name)"
                    :hint="'Jusqu\'à '.\App\Http\Requests\Admin\ProjectRequest::MAX_PHOTOS.' à la fois. '.\App\Http\Requests\Admin\Concerns\ImageRules::HINT.' La première photo sert de couverture.'"/>
                <ul class="mt-2 text-sm" x-show="names.length" x-cloak><template x-for="name in names"><li x-text="name" class="truncate"></li></template></ul>
            </div>
        </x-admin.panel>
        <x-admin.panel title="Publication">
            <x-ui.checkbox name="is_published" label="Visible sur le site" :checked="$project->is_published" hint="Décochée, la réalisation reste un brouillon."/>
            <x-ui.checkbox name="is_featured" label="Mettre en avant à l'accueil" :checked="$project->is_featured"/>
            <x-ui.checkbox name="is_demo" label="Réalisation d'exemple" :checked="$project->is_demo" hint="Signalée dans l'administration seulement, et masquée aux moteurs de recherche. À décocher pour un vrai chantier."/>
        </x-admin.panel>
        <x-admin.seo :model="$project"/>
    </x-admin.form>

    @if ($project->exists)
        <section id="photos" class="mt-10 max-w-4xl scroll-mt-6">
            <h2 class="mb-3 text-lg font-extrabold">Photos enregistrées ({{ $project->images->count() }})</h2>
            @if ($project->images->isEmpty())<p class="text-steel-dark">Aucune photo : le site affiche un dessin à la place.</p>@endif
            <ul class="grid gap-4 sm:grid-cols-2">
                @foreach ($project->images as $image)
                    <li class="border border-line bg-white p-3">
                        <div class="relative">
                            <x-admin.thumb :picture="$image->picture()" class="w-full!"/>
                            <div class="absolute left-2 top-2 flex flex-wrap gap-2">
                                @if ($loop->first)<x-ui.badge tone="dark">Couverture</x-ui.badge>@endif
                                @if ($image->is_demo)<x-ui.badge tone="demo">Image de démonstration</x-ui.badge>@endif
                            </div>
                        </div>
                        <form method="post" action="{{ route('admin.projects.images.update', [$project, $image]) }}" class="mt-3 flex items-end gap-2">
                            @csrf @method('patch')
                            <label class="flex-1 text-sm font-bold">Description<input name="alt" value="{{ $image->alt }}" maxlength="200" class="control mt-1 font-normal"></label>
                            <x-ui.button type="submit" size="sm" variant="outline">Enregistrer</x-ui.button>
                        </form>
                        <div class="mt-2 flex flex-wrap items-center justify-between gap-x-3">
                            <form method="post" action="{{ route('admin.projects.images.move', [$project, $image]) }}" class="flex flex-wrap gap-x-3 text-sm font-semibold">
                                @csrf @method('patch')
                                @if (! $loop->first)
                                    <button name="to" value="cover" class="min-h-11 underline">Mettre en couverture</button>
                                    <button name="to" value="before" class="min-h-11 underline" aria-label="Avancer la photo {{ $loop->iteration }}">Avancer</button>
                                @endif
                                @if (! $loop->last)<button name="to" value="after" class="min-h-11 underline" aria-label="Reculer la photo {{ $loop->iteration }}">Reculer</button>@endif
                            </form>
                            <x-admin.delete small :action="route('admin.projects.images.destroy', [$project, $image])" title="Supprimer cette photo ?"/>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
</x-layouts.admin>
