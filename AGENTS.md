# ALI METALU : règles de développement

À lire avant toute intervention, puis consulter `docs/` : `DECISIONS.md` pour les choix, `DEVELOPMENT_ROADMAP.md` pour l'avancement, `FEATURES.md` pour l'existant.

## Contexte

Site vitrine, portfolio, demande de devis, catalogue de matériaux et administration pour ALI METALU, entreprise de métallerie, menuiserie aluminium et métallique, vitrerie et ferronnerie basée à Yaoundé, active dans tout le Cameroun. L'administrateur n'est pas développeur. Tout le texte visible est en français.

## Stack

PHP 8.3+, Laravel 13, MySQL (InnoDB), Blade, Tailwind CSS 4, Alpine.js 3, Vite 8, Intervention Image 4, PHPUnit. Demander l'accord du propriétaire avant d'ajouter une dépendance.

Composer est fixé à la plateforme PHP 8.3 : ne pas utiliser de syntaxe propre à PHP 8.4 ou 8.5.

## Architecture

- Contrôleurs courts, séparés entre `Public`, `Admin` et `Auth`.
- Validation dans des Form Requests, autorisation par middleware et policies.
- `App\Models\Service` est une prestation. Les classes de `app/Services` sont techniques et n'ont jamais le suffixe `Service`.
- Aucune requête SQL dans les vues. Précharger les relations : Eloquent est en mode strict hors production.
- Vues rangées par domaine, composants Blade réutilisables, interface publique et administration séparées.
- Code et noms techniques en anglais, textes affichés et documentation en français.

## Règles de contenu

- Ne jamais inventer de coordonnées, chiffres, ancienneté, certifications ou clients.
- Une coordonnée vide est masquée sur le site public.
- Une image ou une réalisation de démonstration porte `is_demo` et reste signalée dans l'administration. Aucune mention sur le site public, à la demande du responsable (D-31, D-33) : à remplacer avant la mise en ligne.

## Sécurité

- Aucun secret ni mot de passe dans le dépôt. `.env` n'est jamais versionné.
- Toute route d'administration est protégée et testée pour les visiteurs et les comptes non autorisés.
- Images : MIME réel vérifié, réencodage WebP, nom aléatoire, SVG refusé.
- Pièces jointes des devis : disque privé, téléchargement réservé à l'administration.
- Jamais de `{!! !!}` sur une donnée saisie.
- Pas de script ni d'attribut `onclick` en ligne : la politique CSP les bloque.

## Direction artistique

Haut de gamme, sobre, mobile d'abord. Palette tirée du logo : noir brun `#1C1411` / `#211916`, gris chaud `#7F7771`, blanc cassé `#F8F6F3`, gris clair `#ECE7E2`, sable `#EBDFD5` / `#5A3D2E`, brun `#7E5742` (foncé `#6E4C3A`, clair `#D2B09C` sur fond sombre). Pages claires, pied de page sombre, photos d'abord et dessins en secours. Coin coupé réservé aux réalisations. Police Manrope. Texte blanc sur les boutons bruns. Animations de l'accueil dans `resources/css/home.css` et `resources/js/motion.js`, sans bibliothèque, avec respect de `prefers-reduced-motion`.

## État actuel

Étapes B à H terminées : socle, design, base de données, site public, catalogue de matériaux avec « Ma liste », administration. Démonstration en ligne sur alwaysdata (`docs/MISE_EN_LIGNE.md`), guide du client dans `docs/guide-administration/`. Reste l'ouverture au public, après l'accord du client. Régénérer le PDF du guide si un écran de l'administration change. Contrôles détaillés dans `docs/QUALITY_REPORT.md`.

Les articles et les prix du catalogue sont des exemples (`is_demo`), voir `database/demo/CREDITS.md`. Aucun paiement ni commande en ligne.

Planche de style, en local seulement : `/_design`, `/_design/admin`, `/_design/connexion`. Réutiliser ses composants avant d'en créer.

## Commandes

```sh
php artisan serve        # http://localhost:8000
npm run dev              # assets en développement
npm run build            # assets de production
php artisan migrate
php artisan db:seed      # prestations, et démonstration hors production
php artisan ali:create-admin   # administrateur, mot de passe en saisie masquée
php artisan ali:remove-demo
php artisan test         # utilise la base ali_metal_test
vendor/bin/pint          # mise en forme du code
bash deploy/preparer.sh  # archive de mise en ligne, dans Git Bash après npm run build
```

Ne jamais lancer `migrate:fresh` ou `db:wipe` sur une base contenant des données réelles. Le serveur MySQL local héberge d'autres projets : ne toucher qu'à `ali_metal` et `ali_metal_test`.

## Git

Le propriétaire du projet gère seul Git et GitHub. Les assistants ne font ni `add`, ni commit, ni push, ni branche, ni configuration de dépôt distant. Ils peuvent suggérer un message de commit en fin d'étape.

## Avant toute livraison

1. `vendor/bin/pint --test`
2. `php artisan test`
3. `npm run build`
4. Contrôle dans un navigateur des pages modifiées, sur mobile et ordinateur, sans erreur JavaScript.
5. Mise à jour de `docs/` et de ce fichier.

Ne jamais déclarer fonctionnel ce qui n'a pas été testé.
