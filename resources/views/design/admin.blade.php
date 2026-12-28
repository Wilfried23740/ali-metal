<x-layouts.admin title="Demandes de devis">
    <x-slot:actions><x-ui.button size="sm">Action principale</x-ui.button></x-slot:actions>
    <x-ui.alert class="mb-6">Exemple de message de confirmation.</x-ui.alert>
    <p class="mb-4 text-steel-dark">Lignes fictives, pour contrôler la mise en page.</p>
    <ul class="divide-y divide-line border border-line bg-white">
        @foreach ([['new', 'Nouvelle'], ['dark', 'En cours de traitement'], ['success', 'Devis envoyé'], ['neutral', 'Archivée'], ['demo', 'Image de démonstration']] as [$tone, $label])
            <li class="flex flex-wrap items-center justify-between gap-3 p-4">
                <div><p class="font-bold">Demandeur exemple</p><p class="text-sm text-steel-dark">Prestation, ville</p></div>
                <x-ui.badge :$tone>{{ $label }}</x-ui.badge>
            </li>
        @endforeach
    </ul>
</x-layouts.admin>
