# Architecture

Statut : le socle, la base de données, le site public, le catalogue et l'administration sont en place.

## Vue d'ensemble

Un seul projet Laravel 13 rend les pages publiques et l'administration côté serveur avec Blade. Il utilise une base MySQL et le disque du serveur. En production, il ne demande ni Node.js, ni file d'attente, ni service externe.

| Couche | Choix |
|---|---|
| Langage et framework | PHP 8.3+, Laravel 13 |
| Base de données | MySQL 8 ou MariaDB |
| Vues | Blade et composants Blade |
| Styles | Tailwind CSS 4 |
| Interactions | Alpine.js 3 |
| Compilation | Vite 8 |
| Images | Intervention Image 4 avec GD |
| Tests | PHPUnit |

## Organisation du code

```text
app/
  Console/Commands/     création d'un administrateur, purge de la démonstration
  Enums/                QuoteStatus
  Http/
    Controllers/Public/ accueil, à propos, prestations, réalisations, devis, sitemap
    Controllers/Admin/  tableau de bord, prestations, réalisations, images, devis, paramètres
    Controllers/Auth/   connexion, déconnexion, mot de passe oublié
    Middleware/         accès administrateur, en-têtes de sécurité
    Requests/           validation, séparée entre Public et Admin
  Models/               HasSlug (dans Concerns), User, Service, Project, ProjectImage, QuoteRequest, Setting
  Policies/             une par ressource administrée
  Services/             ImageStorage, SettingsRepository, QuoteSubmission, ProjectPhotos, MaterialList, DemoContent
  Support/              Picture, Seo, WhatsAppLink, Money, Mailer
  View/Composers/       PublicLayoutComposer, AdminLayoutComposer : données communes des gabarits
resources/
  css/                  theme.css (jetons communs), public.css, admin.css
  js/                   public.js, admin.js
  views/
    components/ui/      éléments communs : bouton, champ, badge
    components/public/  en-tête, pied de page, cartes, visionneuse
    components/admin/   navigation, tableaux, envoi d'images
    components/layouts/ gabarits public, admin, auth
    design/             planche de style, hors production
    public/  admin/  auth/  errors/
routes/
  web.php  admin.php  auth.php
```

`Models\Service` désigne une prestation de l'entreprise. Le dossier `app/Services` contient des classes techniques. Pour éviter la confusion, ces classes ne portent jamais le suffixe `Service`.

## Répartition des responsabilités

- **Contrôleur** : reçoit la requête, délègue, renvoie une réponse.
- **Form Request** : valide et contrôle l'autorisation d'écriture.
- **Classe de `app/Services`** : opération touchant plusieurs éléments, par exemple un fichier et une ligne en base.
- **Modèle** : relations, conversions de types, filtres comme `published()`.
- **Vue** : affichage seul, sans requête SQL.

## Routes

| URL | Page |
|---|---|
| `/` | Accueil |
| `/a-propos` | À propos |
| `/prestations`, `/prestations/{slug}` | Liste et détail |
| `/realisations`, `/realisations/{slug}` | Portfolio et détail ; filtre `?categorie={slug}` |
| `/materiaux`, `/materiaux/{slug}` | Catalogue et détail ; filtres `?famille={slug}` et `?q=` |
| `/ma-liste` | Articles choisis, total indicatif et envoi |
| `/demander-un-devis` | Formulaire de devis et coordonnées (`/contact` y redirige) |
| `/mentions-legales` | Mentions légales |
| `/sitemap.xml`, `/robots.txt` | Référencement |
| `/admin/connexion` | Connexion |
| `/admin/...` | Administration, protégée |

Le filtre du portfolio passe par l'URL : il fonctionne sans JavaScript, se partage et se teste côté serveur.

## Images

1. Contrôle de l'extension, du type MIME réel, du poids et des dimensions.
2. Décodage puis réencodage en WebP. Le fichier d'origine n'est jamais publié, ce qui élimine les métadonnées, dont la position GPS, et tout contenu caché.
3. Création de trois largeurs : 480, 960 et 1920 pixels, sans agrandissement.
4. Enregistrement sous un nom aléatoire dans le disque public.
5. Lors d'un remplacement ou d'une suppression, effacement des anciens fichiers une fois la base mise à jour.

Le SVG est refusé, car il peut contenir du code.

## Catalogue et « Ma liste »

Les articles sont classés par famille et reliés aux prestations. Un prix est fixe, « à partir de » ou sur demande. Sa date change automatiquement avec lui.

« Ma liste » est un cookie chiffré, conservé 30 jours, qui contient seulement des identifiants et des quantités : les prix sont toujours relus dans le catalogue. À l'envoi, la demande rejoint `quote_requests` avec une copie des articles et des prix du jour. `MaterialList` lit la requête en cours : l'injecter dans les méthodes, jamais dans un constructeur de contrôleur.

## Pièces jointes des devis

Formats JPG, PNG, WebP et PDF, 5 Mo maximum, un fichier par demande. Elles sont stockées sur le disque privé, hors du dossier web. Seule une route d'administration protégée permet de les télécharger, toujours en téléchargement forcé.

## Sécurité

- Protection CSRF et échappement Blade partout. Aucun HTML saisi n'est affiché sans échappement.
- Eloquent et requêtes préparées uniquement.
- Administration protégée par authentification, contrôle du rôle et policies.
- Limitation des tentatives par email et adresse IP à la connexion.
- Formulaire de devis : limitation par adresse IP, champ piège, délai minimal de saisie.
- Session régénérée à la connexion, cookies `HttpOnly`, `SameSite=Lax`, et `Secure` en production.
- En-têtes contre l'interprétation des types MIME et l'affichage dans une iframe. Une politique CSP interdit les scripts en ligne et externes. `unsafe-eval` reste nécessaire à Alpine. Elle est désactivée pendant `npm run dev`. `public/.htaccess` refuse tout script dans `storage/`.
- Administrateur créé par `php artisan ali:create-admin`, avec saisie masquée et mot de passe robuste.
- Secrets dans `.env`, exclu de Git.

## Performances

- Chargement anticipé des relations, vérifié en développement par le mode strict d'Eloquent.
- Paramètres de l'entreprise en cache, vidé à chaque modification.
- Images adaptées à la taille d'écran et chargées à la demande, sauf l'image principale.
- Polices hébergées avec le site.

## Référencement

Titre et description par page (le repère `:lieu` y est remplacé par la ville des paramètres), URL canonique, Open Graph, sitemap généré depuis la base et données structurées Schema.org. Les données structurées n'incluent que les champs renseignés. L'administration et les réalisations de démonstration sont exclues de l'indexation.

## Direction artistique

| Rôle | Jeton | Couleur |
|---|---|---|
| Fond sombre, pied de page | `ink` | `#1C1411` |
| Brun noir | `coal` | `#211916` |
| Gris chaud | `steel` | `#7F7771` |
| Fond clair | `paper` | `#F8F6F3` |
| Gris clair : ouverture, fond des dessins et des produits | `alu` | `#ECE7E2` |
| Sable : bandeaux et informations | `sand` | `#EBDFD5`, texte `#5A3D2E` |
| Brun du logo : boutons, texte blanc | `brand` | `#7E5742` |
| Brun foncé : liens, survol des boutons | `brand-dark` | `#6E4C3A` |
| Brun clair : accents sur fond sombre | `brand-light` | `#D2B09C` |

Police : Manrope. Les pages sont claires ; le pied de page est sombre. L'accueil s'ouvre sur une photo d'ouvrage. Le brun sert aux actions et aux repères, pas aux grandes surfaces. `ContrastTest` vérifie les couples de couleurs au niveau AA.

Signature visuelle : angles francs, coin coupé en biais sur les photos de réalisations, dessins d'élévation cotés lorsqu'une photo manque.

L'administration a sa propre feuille de style : fond clair, densité plus forte, priorité à la lisibilité.
