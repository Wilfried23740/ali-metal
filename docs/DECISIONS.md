# Journal des décisions

Les décisions datent du 28 décembre 2026. D-01 à D-12 ont été présentées au client, qui a donné son accord pour poursuivre.

## D-01. Un seul projet Laravel 13 avec Blade

Le site affiche surtout du contenu et doit être bien référencé. Un rendu côté serveur est plus simple à héberger et à maintenir qu'une API séparée d'une interface JavaScript.

## D-02. Compatibilité PHP 8.3 garantie

Le poste utilise PHP 8.5, mais l'hébergeur peut proposer une version plus ancienne. Composer sera configuré avec `config.platform.php` en 8.3, le minimum de Laravel 13, pour que les dépendances s'installent aussi en ligne. Le code évitera les nouveautés de PHP 8.4 et 8.5.

## D-03. MySQL en développement et pour les tests

Développer et tester sur MySQL évite les écarts de comportement avec SQLite. Les tests utilisent une base distincte.

## D-04. Authentification avec les outils natifs de Laravel

Le besoin se limite à la connexion, la déconnexion et la réinitialisation du mot de passe, sans inscription publique. Quelques contrôleurs appuyés sur les mécanismes de Laravel suffisent. Un kit de démarrage ajouterait des écrans et du code à retirer.

## D-05. Administration sur mesure

Un panneau comme Filament accélérerait le développement, mais ajouterait Livewire et une interface générique. Six écrans simples, en français et adaptés au propriétaire, ne justifient pas cette dépendance.

## D-06. Une prestation est aussi une catégorie du portfolio

Les cinq catégories du cahier des charges deviennent cinq prestations, chacune avec sa page et la liste de ses travaux. Les réalisations s'y rattachent. L'administrateur gère ainsi une seule liste.

Conséquence : « Fenêtres en aluminium » est un élément de la liste des travaux et n'a pas de page propre. L'administrateur peut toutefois créer une prestation dédiée. Ajouter plus tard un second niveau demanderait une évolution de la base.

## D-07. Pas de bibliothèque de médias centrale

Voir `DATABASE_SCHEMA.md`.

## D-08. Démonstration signalée aussi au public

Un badge limité à l'administration laisserait croire aux visiteurs que les illustrations sont de vrais chantiers. Le site public affiche donc la mention « Illustration ». Les réalisations de démonstration ne sont pas indexées, et leur seeder refuse de s'exécuter en production.

## D-09. Images réencodées en WebP

Le réencodage protège contre les fichiers piégés, allège les pages et retire les métadonnées. L'original n'est pas conservé : ALI METAL doit garder ses photos sources.

## D-10. Coordonnées absentes plutôt que fictives

Les coordonnées restent vides jusqu'à leur saisie. Le site masque les éléments correspondants, y compris le bouton WhatsApp, et l'administration signale ce qui manque.

## D-11. Conception pour un hébergement mutualisé

L'hébergeur n'est pas choisi. L'application n'exige donc ni file d'attente, ni Redis, ni Node.js en production. Les assets sont compilés avant l'envoi. Le guide de déploiement prévoira le cas où les liens symboliques sont interdits.

## D-12. Données personnelles limitées

Le formulaire de devis ne collecte que les champs demandés, et l'adresse IP n'est pas enregistrée avec la demande. Une phrase indiquera l'usage des données. La durée de conservation et les obligations légales au Cameroun sont à confirmer par ALI METAL avant la mise en ligne.

## D-13. InnoDB imposé

Certains serveurs, dont le WAMP de développement, créent des tables MyISAM par défaut. Le moteur est donc fixé dans `config/database.php` pour garantir les clés étrangères.

## D-14. Autoload optimisé en production seulement

L'optimisation de Composer est très lente sur le poste de développement. Elle est désactivée par défaut et devra être demandée au déploiement avec `composer install --no-dev --optimize-autoloader`.

## D-15. Pas de file d'attente

Aucun traitement différé n'est prévu. La table des tâches de Laravel a été retirée et `QUEUE_CONNECTION` vaut `sync`.
