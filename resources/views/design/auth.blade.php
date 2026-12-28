<x-layouts.auth title="Connexion">
    <form class="space-y-5" x-data @submit.prevent>
        <x-ui.field name="email" label="Email" type="email" autocomplete="username"/>
        <x-ui.field name="password" label="Mot de passe" type="password" autocomplete="current-password"/>
        <x-ui.button type="submit" variant="dark" class="w-full">Se connecter</x-ui.button>
    </form>
</x-layouts.auth>
