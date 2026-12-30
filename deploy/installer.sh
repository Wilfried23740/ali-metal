#!/usr/bin/env bash
# Installe ou met à jour le site chez l'hébergeur : bash installer.sh
# Peut être relancé sans risque : les réglages et le contenu existants sont gardés.
set -euo pipefail
cd "$(dirname "$0")"

erreur() { printf '\nARRÊT : %s\n' "$1"; exit 1; }

echo "1/5 Vérification du serveur"
php -r 'exit(PHP_VERSION_ID >= 80300 ? 0 : 1);' || erreur "PHP 8.3 ou plus est nécessaire, ce serveur utilise PHP $(php -r 'echo PHP_VERSION;')."
for extension in pdo_mysql mbstring gd fileinfo openssl dom ctype tokenizer; do
    php -r "exit(extension_loaded('$extension') ? 0 : 1);" || erreur "l'extension PHP « $extension » est absente."
done
php -r "exit(function_exists('imagewebp') ? 0 : 1);" || erreur "PHP ne sait pas créer d'images WebP sur ce serveur."
php -r "exit(extension_loaded('exif') ? 0 : 1);" || echo "  À noter : extension « exif » absente, certaines photos de téléphone pourraient apparaître couchées."

if [ ! -f .env ]; then
    echo "2/5 Réglages (appuyez sur Entrée pour garder la valeur entre crochets)"
    compte=$(whoami)
    read -rp "  Adresse du site [https://$compte.alwaysdata.net] : " adresse
    read -rp "  Serveur de base de données [mysql-$compte.alwaysdata.net] : " serveur
    read -rp "  Nom de la base [${compte}_ali] : " base
    read -rp "  Utilisateur de la base [$compte] : " utilisateur
    read -rsp "  Mot de passe de la base (rien ne s'affiche, c'est normal) : " mot_de_passe
    echo
    umask 077
    ADRESSE="${adresse:-https://$compte.alwaysdata.net}" SERVEUR="${serveur:-mysql-$compte.alwaysdata.net}" BASE="${base:-${compte}_ali}" \
    UTILISATEUR="${utilisateur:-$compte}" MOT_DE_PASSE="$mot_de_passe" php -r '
        $quote = fn (string $value) => "\"".addcslashes($value, "\\\"\$")."\"";
        $settings = [
            "APP_NAME" => "ALI METALU", "APP_ENV" => "production", "APP_KEY" => "base64:".base64_encode(random_bytes(32)),
            "APP_DEBUG" => "false", "APP_URL" => rtrim(getenv("ADRESSE"), "/"), "APP_SEARCH_HIDDEN" => "true",
            "APP_TIMEZONE" => "Africa/Douala", "APP_LOCALE" => "fr", "APP_FALLBACK_LOCALE" => "en",
            "LOG_CHANNEL" => "stack", "LOG_STACK" => "daily", "LOG_LEVEL" => "warning",
            "DB_CONNECTION" => "mysql", "DB_HOST" => getenv("SERVEUR"), "DB_PORT" => getenv("PORT_BASE") ?: "3306", "DB_DATABASE" => getenv("BASE"),
            "DB_USERNAME" => getenv("UTILISATEUR"), "DB_PASSWORD" => getenv("MOT_DE_PASSE"),
            "SESSION_DRIVER" => "database", "SESSION_SECURE_COOKIE" => "true", "CACHE_STORE" => "database",
            "QUEUE_CONNECTION" => "sync", "FILESYSTEM_DISK" => "local", "MAIL_MAILER" => "log",
        ];
        file_put_contents(".env", implode("\n", array_map(fn ($k, $v) => $k."=".(in_array($v, ["true", "false"]) ? $v : $quote($v)), array_keys($settings), $settings))."\n");
    '
    umask 022
    nouveau=1
else
    echo "2/5 Réglages déjà présents, gardés"
    nouveau=0
fi

# Alertes par email : les serveurs d'alwaysdata envoient sans mot de passe, depuis l'adresse du compte.
envoi=$(command -v sendmail || { [ -x /usr/sbin/sendmail ] && echo /usr/sbin/sendmail; } || true)
if grep -Eq '^APP_URL=.*\.alwaysdata\.net"?$' .env && grep -Eq '^MAIL_MAILER="?log"?$' .env && [ -n "$envoi" ]; then
    sed -i -E '/^MAIL_(MAILER|SENDMAIL_PATH|FROM_ADDRESS|FROM_NAME)=/d' .env
    printf 'MAIL_MAILER="sendmail"\nMAIL_SENDMAIL_PATH="%s -t -i"\nMAIL_FROM_ADDRESS="%s@alwaysdata.net"\nMAIL_FROM_NAME="ALI METALU"\n' "$envoi" "$(whoami)" >> .env
    echo "  Envoi des emails activé."
fi

rm -f bootstrap/cache/*.php
echo "3/5 Base de données"
if ! php artisan migrate --force --quiet; then
    # Une erreur de saisie ne doit pas rester enregistrée.
    [ "$nouveau" = 1 ] && rm -f .env
    erreur "la base de données ne répond pas. Vérifiez son nom, l'utilisateur et le mot de passe, puis relancez : bash installer.sh"
fi
php importer.php

echo "4/5 Photos et accélération"
[ -e public/storage ] || php artisan storage:link --quiet
php artisan optimize --quiet

echo "5/5 Compte administrateur"
if php -r 'require "vendor/autoload.php"; (require "bootstrap/app.php")->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); exit(App\Models\User::where("is_admin", true)->exists() ? 0 : 1);'; then
    echo "  Un administrateur existe déjà."
else
    php artisan ali:create-admin || erreur "le compte n'est pas créé. Relancez : php artisan ali:create-admin"
fi

rm -f contenu.sql
printf '\nINSTALLATION TERMINÉE. Dossier à indiquer pour le site : %s/public\n' "$(pwd)"
