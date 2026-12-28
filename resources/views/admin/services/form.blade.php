<x-layouts.admin :title="$service->exists ? $service->name : 'Nouvelle prestation'" :back="[route('admin.services.index'), 'Prestations']">
    <x-slot:actions>
        @if ($service->exists)
            <div class="flex flex-wrap gap-3">
                @if ($service->is_published)<x-ui.button size="sm" variant="outline" :href="route('services.show', $service->slug)" target="_blank">Voir sur le site</x-ui.button>@endif
                <x-admin.delete :action="route('admin.services.destroy', $service)" title="Supprimer cette prestation ?">Sa page et son image disparaîtront du site. Les demandes de devis reçues sont conservées.</x-admin.delete>
            </div>
        @endif
    </x-slot:actions>
    <x-admin.form :action="$service->exists ? route('admin.services.update', $service) : route('admin.services.store')" :method="$service->exists ? 'put' : 'post'" files class="max-w-4xl">
        <x-admin.panel title="Contenu">
            <x-ui.field name="name" label="Nom" :value="$service->name" maxlength="120"/>
            <x-ui.field name="summary" label="Résumé" type="textarea" rows="2" :value="$service->summary" maxlength="300" hint="Affiché sur les cartes."/>
            <x-ui.field name="description" label="Description" type="textarea" rows="8" :value="$service->description" maxlength="10000"/>
            <x-ui.field name="works" label="Types de travaux" type="textarea" rows="6" :value="implode(PHP_EOL, $service->works ?? [])" optional hint="Un par ligne."/>
        </x-admin.panel>
        <x-admin.panel title="Image">
            <x-admin.image-field :picture="$service->picture()" :demo="$service->image_is_demo"/>
            <x-ui.field name="image_alt" label="Description de l'image" :value="$service->image_alt" optional maxlength="200" hint="Lue aux personnes malvoyantes et utilisée par Google."/>
        </x-admin.panel>
        <x-admin.panel title="Publication">
            <div class="max-w-40"><x-ui.field name="sort_order" label="Ordre d'affichage" type="number" min="0" max="9999" :value="$service->sort_order"/></div>
            <x-ui.checkbox name="is_published" label="Visible sur le site" :checked="$service->is_published" hint="Masquer une prestation masque aussi ses réalisations."/>
        </x-admin.panel>
        <x-admin.seo :model="$service"/>
    </x-admin.form>
</x-layouts.admin>
