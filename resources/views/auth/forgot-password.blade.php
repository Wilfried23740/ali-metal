<x-layouts.auth title="Mot de passe oublié">
    @if (session('status'))<x-ui.alert class="mb-5">{{ session('status') }}</x-ui.alert>@endif
    <form method="post" action="{{ route('password.email') }}" class="space-y-5">
        @csrf
        <x-ui.field name="email" label="Email de votre compte" type="email" autocomplete="username"/>
        <x-ui.button type="submit" variant="dark" class="w-full">Recevoir un lien</x-ui.button>
        <p><a href="{{ route('login') }}" class="inline-flex min-h-11 items-center underline">Revenir à la connexion</a></p>
    </form>
</x-layouts.auth>
