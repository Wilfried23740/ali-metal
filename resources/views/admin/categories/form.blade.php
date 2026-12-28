<x-layouts.admin :title="$category->exists ? $category->name : 'Nouvelle famille'" :back="[route('admin.categories.index'), 'Familles d\'articles']">
    <x-slot:actions>@if ($category->exists)<x-admin.delete :action="route('admin.categories.destroy', $category)" title="Supprimer cette famille ?"/>@endif</x-slot:actions>
    <x-admin.form :action="$category->exists ? route('admin.categories.update', $category) : route('admin.categories.store')" :method="$category->exists ? 'put' : 'post'" class="max-w-2xl">
        <x-admin.panel>
            <x-ui.field name="name" label="Nom" :value="$category->name" maxlength="120"/>
            <x-ui.field name="description" label="Description" type="textarea" rows="2" :value="$category->description" optional maxlength="300" hint="Utilisée par Google."/>
            <div class="max-w-40"><x-ui.field name="sort_order" label="Ordre d'affichage" type="number" min="0" max="9999" :value="$category->sort_order"/></div>
            <x-ui.checkbox name="is_published" label="Visible sur le site" :checked="$category->is_published" hint="Masquer une famille masque aussi ses articles."/>
        </x-admin.panel>
    </x-admin.form>
</x-layouts.admin>
