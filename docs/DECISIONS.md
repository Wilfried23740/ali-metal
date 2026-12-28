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

Un badge limité à l'administration laisserait croire aux visiteurs que les illustrations sont de vrais chantiers. Le site public affiche donc la mention « Illustration ». Les réalisations de démonstration ne sont pas indexées, et ne sont installées en production que sur demande explicite : `php artisan db:seed --class=DemoSeeder`. Elles se retirent avec `php artisan ali:remove-demo`.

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

## D-16. Dessins d'élévation à la place des photos manquantes

Une prestation ou une réalisation sans photo affiche un dessin technique d'ouvrage. Il reste élégant, ne dépend d'aucun service externe et ne peut pas passer pour un vrai chantier.

## D-17. Logo provisoire

Le symbole cuivre qui accompagne le nom est provisoire. Le logo de l'entreprise, envoyé dans les paramètres, le remplacera.

## D-18. Charte éclaircie

La première version, très sombre, évoquait la soudure et la ferronnerie mais peu l'aluminium et le verre. Après comparaison avec des sites du secteur, les pages passent sur fond clair, avec un gris aluminium et un bleu verre discret. Le cuivre reste réservé aux actions.

## D-19. Vente de matériaux envisagée

Le client pourrait vendre plus tard des matériaux. Rien n'est développé : la planche de style contient seulement un exemple. Un catalogue s'ajouterait avec ses propres tables, sans modifier les prestations ni les réalisations. Première version conseillée : commande par devis ou WhatsApp, sans paiement en ligne.

## D-20. Photos de démonstration

Elles sont dans `database/demo/images` et leur origine est notée dans `database/demo/CREDITS.md`. Ce sont des images générées par IA, fournies par le responsable du projet. Elles peuvent être mises en ligne provisoirement, avec la mention « Illustration », jusqu'à l'arrivée des photos réelles.

## D-21. Ouverture en image plein écran

À la demande du responsable du projet, la photo occupe toute la largeur et le texte est posé dessus. Un voile anthracite suit la position du texte. Contraste mesuré de 360 à 1440 pixels sur l'image actuelle : 7:1 au minimum. Une photo de remplacement devrait mesurer au moins 1920 pixels de large, avec l'ouvrage au centre ou à droite.

## D-22. Protection du formulaire de devis sans service externe

Champ piège, délai minimal de trois secondes et limite par adresse IP : 5 envois par minute, 20 par heure. Aucun captcha, pour ne pas gêner les visiteurs ni transmettre leurs données à un tiers. Un robot pris au piège reçoit la même confirmation qu'un visiteur, sans enregistrement. Après un refus, le texte saisi est conservé ; le fichier joint doit être sélectionné à nouveau.

## D-23. Indexation

Hors production, `robots.txt` interdit toute exploration. Les réalisations de démonstration sont exclues du sitemap, de l'indexation et des données structurées, et une image de démonstration n'est jamais proposée au partage sur les réseaux sociaux.

## D-24. Bouton WhatsApp

Il apparaît seulement lorsqu'un numéro valide est enregistré. Sur la page Contact, il est masqué sur mobile et tablette, car il recouvrirait les champs du formulaire ; le numéro y figure déjà dans les coordonnées.

## D-25. Catalogue de matériaux sans vente en ligne

Remplace le report prévu en D-19. Le client vend du matériel aluminium et du verre en boutique : le site présente les articles et leurs prix, et le visiteur envoie une liste. Pas de paiement, de compte client ni de stock chiffré. Le calculateur de vitrage a été écarté par le responsable du projet.

## D-26. Prix d'exemple

Le responsable du projet a demandé des articles et des prix de démonstration en attendant ceux du client. Très peu de prix camerounais sont publiés en ligne : trois prix viennent de sources, les autres sont des ordres de grandeur sans source. Tous portent `is_demo`, un bandeau et un badge publics, et sont exclus de l'indexation.

## D-27. Accès à l'administration

Cinq échecs de connexion bloquent un email pendant cinq minutes depuis une même adresse IP. Mot de passe de 12 caractères minimum, avec majuscule, minuscule et chiffre. « Mot de passe oublié » apparaît seulement si une messagerie est configurée ; sinon, `php artisan ali:create-admin` change le mot de passe.
