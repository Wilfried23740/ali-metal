<x-layouts.auth title="Nouveau mot de passe">
    <form method="post" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <x-ui.field name="email" label="Email" type="email" :value="$email" autocomplete="username"/>
        <x-ui.field name="password" label="Nouveau mot de passe" type="password" autocomplete="new-password" hint="12 caractères minimum, avec majuscule, minuscule et chiffre."/>
        <x-ui.field name="password_confirmation" label="Confirmez le mot de passe" type="password" autocomplete="new-password"/>
        <x-ui.button type="submit" variant="dark" class="w-full">Enregistrer</x-ui.button>
    </form>
</x-layouts.auth>
