# ALI METALU

Site vitrine, portfolio, catalogue de matériaux et administration d'ALI METALU, réalisés avec Laravel 13.

## Prérequis

- PHP 8.3 ou plus, avec `pdo_mysql`, `gd`, `exif`, `fileinfo`, `mbstring`, `intl` et `zip`
- Composer 2
- MySQL 8 ou MariaDB
- Node.js 20.19+ ou 22.12+

## Installation

1. Créer deux bases vides en `utf8mb4` : `ali_metal` et `ali_metal_test`.
2. Installer les dépendances et préparer la configuration :

```sh
composer install
npm install
cp .env.example .env
php artisan key:generate
```

3. Renseigner l'accès MySQL dans `.env`, puis lancer :

```sh
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Le site répond sur http://localhost:8000.

## Administration

```sh
php artisan ali:create-admin
```

La commande demande l'email, le nom et le mot de passe, en saisie masquée. Relancée avec un email existant, elle change son mot de passe. Connexion : http://localhost:8000/admin/connexion

## Tests

```sh
php artisan test
```

Les tests vident et recréent la base `ali_metal_test`, jamais `ali_metal`.

## Mise en ligne

Suivre `docs/MISE_EN_LIGNE.md`. Le guide à remettre au client est `docs/guide-administration/Guide-administration-ALI-METALU.pdf`.

## Documentation

Les règles de développement sont dans `AGENTS.md`, l'architecture et l'avancement dans `docs/`.
