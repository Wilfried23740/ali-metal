# Audit de l'environnement

Audit réalisé le 28 décembre 2026, avant toute écriture de code. Les tableaux décrivent l'état constaté ce jour-là. Les changements faits ensuite figurent dans la dernière section.

## Conclusion

Le poste convient au développement d'ALI METALU avec Laravel 13 et MySQL. Deux actions sont nécessaires avant l'initialisation : activer l'extension PHP `pdo_mysql` et démarrer le service MySQL de WAMP.

## État du dossier projet

Le dossier `ALI-METAL` était vide : aucun projet Laravel, aucune dépendance, aucun dépôt Git. Rien n'est donc à préserver ni à migrer.

## Outils détectés

| Outil | Version | Remarque |
|---|---|---|
| Windows | 11 Pro | |
| PHP (CLI) | 8.5.11, fourni par WAMP | Laravel 13 exige PHP 8.3 ou plus |
| Composer | 2.9.1 | |
| Node.js | 26.13.0 | Vite 8 exige 20.19+ ou 22.12+ |
| npm | 11.20.0 | |
| Git | 2.51.0 | |
| MySQL | 8.0.31, fourni par WAMP | Service `wampmysqld64` arrêté, démarrage manuel |
| MariaDB | 10.10.2, fourni par WAMP | Service `wampmariadb64` arrêté |
| PostgreSQL | 18 | Actif sur le port 5432, non utilisé par ce projet |
| Docker, ImageMagick, GitHub CLI | absents | Non nécessaires |

WAMP contient aussi PHP 7.4, 8.0, 8.1 et 8.2, trop anciens pour Laravel 13.

Les dossiers `C:\xampp` et `C:\php` existent. Le premier ne contient ni PHP ni MySQL aux emplacements habituels. Le PHP utilisé en ligne de commande est celui de WAMP.

## Versions disponibles des dépendances

| Paquet | Dernière version relevée | Exigence |
|---|---|---|
| laravel/framework | 13.49.0 | PHP ^8.3 |
| laravel/laravel (squelette) | 13.11.0 | PHP ^8.3 |
| intervention/image | 4.4.4 | PHP ^8.3 |
| tailwindcss | 4.3.5 | |
| vite | 8.4.6 | Node 20.19+ ou 22.12+ |
| laravel-vite-plugin | 3.2.2 | Vite 8 |
| alpinejs | 3.17.6 | |

## Extensions PHP

Toutes les extensions exigées par Laravel 13 sont actives. GD est actif et prend en charge JPEG, PNG, WebP et AVIF.

| Extension | État | Utilité |
|---|---|---|
| `pdo_mysql` | Désactivée, DLL présente | Indispensable pour MySQL |
| `exif` | Désactivée, DLL présente | Recommandée : orientation des photos de téléphone |

## Vérifications effectuées

- `pdo_mysql` et `exif` se chargent correctement avec PHP 8.5.11 lorsqu'on les active pour une seule commande.
- PHP 8.5.11 se connecte à MySQL 8.0.31 : création d'une base `utf8mb4`, écriture et lecture d'un texte accentué réussies. Le test a utilisé une instance temporaire, arrêtée et supprimée depuis.

## Contraintes et réponses

| Contrainte | Conséquence | Réponse |
|---|---|---|
| `pdo_mysql` désactivée | Laravel ne peut pas joindre MySQL | Retirer le `;` des lignes `extension=pdo_mysql` et `extension=exif` de `C:\wamp64\bin\php\php8.5.11\php.ini`, avec l'accord du propriétaire du poste |
| Services de base de données arrêtés | Pas de base disponible | Démarrer MySQL depuis WAMP |
| Port 8080 occupé par un processus `httpd` | Conflit possible | Utiliser le port 8000 (`php artisan serve`), libre lors de l'audit |
| Poste en PHP 8.5, hébergement peut-être en 8.3 ou 8.4 | Dépendances installables ici mais pas en ligne | Fixer la plateforme Composer à PHP 8.3 (voir D-02 dans `DECISIONS.md`) |
| MySQL 8.0 n'est plus maintenu par son éditeur depuis avril 2026 | Acceptable en local, à éviter en production | Choisir MySQL 8.4 ou une MariaDB maintenue chez l'hébergeur |
| Environ 17 Go libres sur `C:` | Suffisant pour ce projet | Aucune action |
| Hébergement non choisi | Accès SSH, tâches planifiées et liens symboliques inconnus | Concevoir pour un hébergement mutualisé (voir D-11) |

## Activation des extensions

Dans `C:\wamp64\bin\php\php8.5.11\php.ini` :

```ini
extension=exif
extension=pdo_mysql
```

Contrôle dans PowerShell : `php -m | Select-String "pdo_mysql|exif"` doit afficher les deux noms.

Cette modification concerne la ligne de commande. Si le site est servi par l'Apache de WAMP, il faut aussi vérifier la configuration PHP utilisée par Apache.

## Changements effectués à l'initialisation

- `exif` et `pdo_mysql` activées. L'original est conservé dans `php.ini.bak-ali-metal`, dans le même dossier que `php.ini`.
- Service `wampmysqld64` démarré. Son démarrage reste manuel et demande des droits administrateur : après un redémarrage du poste, le relancer depuis WAMP.
- Bases `ali_metal` et `ali_metal_test` créées. Ce serveur héberge aussi d'autres projets.
- Le moteur par défaut de ce MySQL est MyISAM, qui ignore les clés étrangères. Laravel est configuré pour imposer InnoDB, et un test le vérifie.
- Mémoire vive très sollicitée (moins de 1 Go libre sur 8 Go) : fermer les applications inutiles accélère nettement Composer, npm et les tests.
- Avec Git Bash, Composer utilise un `unzip` lent. Lancer `composer install` depuis PowerShell.
