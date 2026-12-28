@props(['model'])
<x-admin.panel title="Référencement Google" hint="Facultatif. Sans saisie, le titre et le début du texte sont utilisés.">
    <x-ui.field name="seo_title" label="Titre" :value="$model->seo_title" optional maxlength="70"/>
    <x-ui.field name="seo_description" label="Description" type="textarea" rows="2" :value="$model->seo_description" optional maxlength="170"/>
</x-admin.panel>
