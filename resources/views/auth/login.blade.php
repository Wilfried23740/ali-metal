<x-layouts.auth title="Connexion">
    @if (session('status'))<x-ui.alert class="mb-5">{{ session('status') }}</x-ui.alert>@endif
    <form method="post" action="{{ route('login') }}" class="space-y-5">
        @csrf
        <x-ui.field name="email" label="Email" type="email" autocomplete="username" autofocus/>
        <x-ui.field name="password" label="Mot de passe" type="password" autocomplete="current-password"/>
        <x-ui.checkbox name="remember" label="Rester connecté sur cet appareil"/>
        <x-ui.button type="submit" variant="dark" class="w-full">Se connecter</x-ui.button>
        @if ($canReset)<p><a href="{{ route('password.request') }}" class="inline-flex min-h-11 items-center underline">Mot de passe oublié</a></p>@endif
    </form>
</x-layouts.auth>
