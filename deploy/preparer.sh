#!/usr/bin/env bash
# Prépare l'archive de mise en ligne dans storage/app/mise-en-ligne (jamais versionné).
# À lancer depuis Git Bash, à la racine du projet, après « npm run build » : bash deploy/preparer.sh
set -euo pipefail
cd "$(dirname "$0")/.."

[ -f public/build/manifest.json ] || { echo "Lancez d'abord : npm run build"; exit 1; }

sortie=storage/app/mise-en-ligne
copie="$sortie/ali-metalu"
rm -rf "$copie"
mkdir -p "$copie"

# Ni .env, ni Git, ni tests, ni pièces jointes, ni journaux.
tar -cf - --exclude=public/storage --exclude=public/hot --exclude='bootstrap/cache/*.php' \
    app artisan bootstrap composer.json composer.lock config database deploy/installer.sh deploy/importer.php lang public resources routes storage/app/public \
    | tar -xf - -C "$copie"
mkdir -p "$copie"/storage/{logs,app/private,framework/{cache/data,sessions,testing,views}} "$copie/bootstrap/cache"
mv "$copie/deploy/installer.sh" "$copie/installer.sh"
mv "$copie/deploy/importer.php" "$copie/importer.php"
rmdir "$copie/deploy"
sed -i 's/\r$//' "$copie/installer.sh"

# Pendant la démonstration, les images non plus ne doivent pas apparaître sur Google.
printf '\n# Démonstration : à retirer à l'"'"'ouverture au public.\n<IfModule mod_headers.c>\n    Header set X-Robots-Tag "noindex, nofollow"\n</IfModule>\n' >> "$copie/public/.htaccess"

# Les bibliothèques ne changent qu'avec Composer : préparées une fois, elles sont gardées pour les paquets suivants.
vendor="$sortie/vendor-$(cat composer.json composer.lock | sha1sum | cut -c1-12).tar"
if [ ! -f "$vendor" ]; then
    echo "Préparation des bibliothèques : plusieurs minutes, une seule fois."
    (cd "$copie" && composer install --no-dev --no-interaction --no-progress --prefer-dist --optimize-autoloader --quiet)
    rm -f "$sortie"/vendor-*.tar "$copie"/bootstrap/cache/*.php
    tar -cf "$vendor.tmp" -C "$sortie" ali-metalu/vendor
    mv "$vendor.tmp" "$vendor"
    rm -rf "$copie/vendor"
fi

# Contenu du site seulement : aucun compte, aucune demande de devis, aucune session.
lire() { sed -n "s/^$1=//p" .env | tr -d '\r"' | head -1; }
base=$(lire DB_DATABASE)
exporter() {
    MYSQL_PWD="$(lire DB_PASSWORD)" mysqldump -h"$(lire DB_HOST)" -P"$(lire DB_PORT)" -u"$(lire DB_USERNAME)" \
        --no-create-info --complete-insert --skip-extended-insert --skip-comments --skip-add-locks --skip-disable-keys --skip-triggers \
        --no-tablespaces --single-transaction --set-gtid-purged=OFF --default-character-set=utf8mb4 "$base" "$@"
}
{
    exporter services product_categories products product_service projects project_images
    # Les coordonnées saisies pendant les essais ne partent pas : elles se remplissent dans l'administration en ligne.
    exporter settings --where="\`key\` NOT IN ('phone', 'email', 'alert_email', 'address')"
} | grep '^INSERT INTO' > "$copie/contenu.sql"

tar -cf "$sortie/ali-metalu.tar" -C "$sortie" ali-metalu
tar -Af "$sortie/ali-metalu.tar" "$vendor"
gzip -f "$sortie/ali-metalu.tar"
rm -rf "$copie"
ls -lh "$sortie/ali-metalu.tar.gz"
