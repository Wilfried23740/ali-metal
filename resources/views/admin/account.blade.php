<x-layouts.admin title="Mon compte">
    <x-admin.form :action="route('admin.account.update')" method="put" class="max-w-xl">
        <x-admin.panel title="Changer le mot de passe" :hint="'Compte : '.$user->email">
            <x-ui.field name="current_password" label="Mot de passe actuel" type="password" autocomplete="current-password"/>
            <x-ui.field name="password" label="Nouveau mot de passe" type="password" autocomplete="new-password" hint="12 caractères minimum, avec majuscule, minuscule et chiffre."/>
            <x-ui.field name="password_confirmation" label="Confirmez le nouveau mot de passe" type="password" autocomplete="new-password"/>
        </x-admin.panel>
    </x-admin.form>
</x-layouts.admin>
