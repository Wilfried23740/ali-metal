<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

/** Le mot de passe est demandé en saisie masquée : jamais en argument, pour ne pas rester dans l'historique. */
#[Signature('ali:create-admin')]
#[Description('Crée un administrateur, ou change le mot de passe d\'un administrateur existant')]
class CreateAdmin extends Command
{
    public function handle(): int
    {
        $email = mb_strtolower(trim((string) $this->ask('Email')));

        if (! $this->isValid(['email' => $email], ['email' => ['required', 'email', 'max:190']])) {
            return self::FAILURE;
        }

        $user = User::query()->where('email', $email)->first();

        if ($user && ! $this->confirm('Ce compte existe déjà. Changer son mot de passe et lui donner les droits d\'administration ?')) {
            return self::SUCCESS;
        }

        $name = $user->name ?? trim((string) $this->ask('Nom'));
        $this->line('Mot de passe : 12 caractères minimum, avec majuscule, minuscule et chiffre.');
        $password = (string) $this->secret('Mot de passe');
        $data = ['name' => $name, 'password' => $password, 'password_confirmation' => (string) $this->secret('Confirmez le mot de passe')];

        if (! $this->isValid($data, ['name' => ['required', 'string', 'max:120'], 'password' => ['required', 'confirmed', 'max:200', Password::defaults()]])) {
            return self::FAILURE;
        }

        ($user ?? new User)->forceFill(['name' => $name, 'email' => $email, 'password' => $password, 'is_admin' => true])->save();
        $this->info('Administrateur enregistré. Connexion : '.route('login'));

        return self::SUCCESS;
    }

    private function isValid(array $data, array $rules): bool
    {
        $errors = Validator::make($data, $rules)->errors();
        array_map($this->error(...), $errors->all());

        return $errors->isEmpty();
    }
}
