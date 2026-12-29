<?php

namespace App\Providers;

use App\Models\User;
use App\View\Composers\AdminLayoutComposer;
use App\View\Composers\PublicLayoutComposer;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Signale en développement les relations non préchargées et les attributs ignorés.
        Model::shouldBeStrict(! $this->app->isProduction());

        // Chez un hébergeur, le chiffrement s'arrête souvent avant PHP : l'adresse du site fait foi pour les liens.
        URL::forceHttps(str_starts_with((string) config('app.url'), 'https://'));

        View::composer('components.layouts.public', PublicLayoutComposer::class);
        View::composer('components.layouts.admin', AdminLayoutComposer::class);

        Route::resourceVerbs(['create' => 'ajouter', 'edit' => 'modifier']);

        ResetPassword::toMailUsing(fn (User $user, string $token) => (new MailMessage)
            ->subject('Réinitialisation de votre mot de passe')
            ->greeting('Bonjour,')
            ->line('Vous avez demandé un nouveau mot de passe pour l\'administration du site.')
            ->action('Choisir un mot de passe', route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->line('Ce lien est valable '.config('auth.passwords.users.expire').' minutes. Si vous n\'avez rien demandé, ignorez ce message.')
            ->salutation(config('app.name')));

        Password::defaults(fn () => Password::min(12)->letters()->mixedCase()->numbers());

        // Limites assez larges : sur mobile, plusieurs visiteurs partagent souvent la même adresse IP.
        RateLimiter::for('quotes', function (Request $request): array {
            $tooMany = fn () => redirect()->to($request->routeIs('list.send') ? route('list.show').'#envoyer' : route('quote').'#devis')->withInput($request->except('attachment'))
                ->withErrors(['form' => 'Trop de demandes envoyées. Réessayez plus tard ou contactez-nous directement.']);

            return [
                Limit::perMinute(5)->by('minute:'.$request->ip())->response($tooMany),
                Limit::perHour(20)->by('hour:'.$request->ip())->response($tooMany),
            ];
        });
    }
}
