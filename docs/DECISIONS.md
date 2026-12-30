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

Pour les images, remplacée par D-31.

Un badge limité à l'administration laisserait croire aux visiteurs que les illustrations sont de vrais chantiers. Le site public affiche donc la mention « Illustration ». Les réalisations de démonstration ne sont pas indexées, et ne sont installées en production que sur demande explicite : `php artisan db:seed --class=DemoSeeder`. Elles se retirent avec `php artisan ali:remove-demo`.

## D-09. Images réencodées en WebP

Le réencodage protège contre les fichiers piégés, allège les pages et retire les métadonnées. L'original n'est pas conservé : ALI METALU doit garder ses photos sources.

## D-10. Coordonnées absentes plutôt que fictives

Les coordonnées restent vides jusqu'à leur saisie. Le site masque les éléments correspondants, y compris le bouton WhatsApp, et l'administration signale ce qui manque.

## D-11. Conception pour un hébergement mutualisé

L'hébergeur n'est pas choisi. L'application n'exige donc ni file d'attente, ni Redis, ni Node.js en production. Les assets sont compilés avant l'envoi. Le guide de déploiement prévoira le cas où les liens symboliques sont interdits.

## D-12. Données personnelles limitées

Le formulaire de devis ne collecte que les champs demandés, et l'adresse IP n'est pas enregistrée avec la demande. Une phrase indiquera l'usage des données. La durée de conservation et les obligations légales au Cameroun sont à confirmer par ALI METALU avant la mise en ligne.

## D-13. InnoDB imposé

Certains serveurs, dont le WAMP de développement, créent des tables MyISAM par défaut. Le moteur est donc fixé dans `config/database.php` pour garantir les clés étrangères.

## D-14. Autoload optimisé en production seulement

L'optimisation de Composer est très lente sur le poste de développement. Elle est désactivée par défaut et devra être demandée au déploiement avec `composer install --no-dev --optimize-autoloader`.

## D-15. Pas de file d'attente

Aucun traitement différé n'est prévu. La table des tâches de Laravel a été retirée et `QUEUE_CONNECTION` vaut `sync`.

## D-16. Dessins d'élévation à la place des photos manquantes

Une prestation ou une réalisation sans photo affiche un dessin technique d'ouvrage. Il reste élégant, ne dépend d'aucun service externe et ne peut pas passer pour un vrai chantier.

## D-17. Logo de l'entreprise

Reçu le 29 décembre 2026, il remplace le symbole provisoire. L'original est dans `resources/brand/logo-original.png`. Le site affiche `public/images/logo.webp` (fond transparent) et `logo-light.webp` (tracé clair, fonds sombres), sans la ligne d'activité, illisible à cette taille. L'icône d'onglet en est une version simplifiée. Un logo envoyé dans les paramètres les remplace sur les pages publiques.

## D-18. Charte éclaircie

La première version, très sombre, évoquait la soudure et la ferronnerie mais peu l'aluminium et le verre. Après comparaison avec des sites du secteur, les pages passent sur fond clair, avec un gris aluminium et un bleu verre discret. Le cuivre reste réservé aux actions.

## D-19. Vente de matériaux envisagée

Le client pourrait vendre plus tard des matériaux. Rien n'est développé : la planche de style contient seulement un exemple. Un catalogue s'ajouterait avec ses propres tables, sans modifier les prestations ni les réalisations. Première version conseillée : commande par devis ou WhatsApp, sans paiement en ligne.

## D-20. Photos de démonstration

Elles sont dans `database/demo/images` et leur origine est notée dans `database/demo/CREDITS.md`. Ce sont des images générées par IA, fournies par le responsable du projet. Elles peuvent être mises en ligne provisoirement jusqu'à l'arrivée des photos réelles.

## D-21. Ouverture en image plein écran

À la demande du responsable du projet, la photo occupe toute la largeur et le texte est posé dessus. Un voile anthracite suit la position du texte. Contraste mesuré de 360 à 1440 pixels sur l'image actuelle : 7:1 au minimum. Une photo de remplacement devrait mesurer au moins 1920 pixels de large, avec l'ouvrage au centre ou à droite.

## D-22. Protection du formulaire de devis sans service externe

Champ piège, délai minimal de trois secondes et limite par adresse IP : 5 envois par minute, 20 par heure. Aucun captcha, pour ne pas gêner les visiteurs ni transmettre leurs données à un tiers. Un robot pris au piège reçoit la même confirmation qu'un visiteur, sans enregistrement. Après un refus, le texte saisi est conservé ; le fichier joint doit être sélectionné à nouveau.

## D-23. Indexation

Hors production, `robots.txt` interdit toute exploration. Les réalisations de démonstration sont exclues du sitemap, de l'indexation et des données structurées, et une image de démonstration n'est jamais proposée au partage sur les réseaux sociaux.

## D-24. Bouton WhatsApp

Il apparaît seulement lorsqu'un numéro valide est enregistré. Sur la page de demande de devis, il est masqué sur mobile et tablette, car il recouvrirait les champs du formulaire ; le numéro y figure déjà dans les coordonnées.

## D-25. Catalogue de matériaux sans vente en ligne

Remplace le report prévu en D-19. Le client vend du matériel aluminium et du verre en boutique : le site présente les articles et leurs prix, et le visiteur envoie une liste. Pas de paiement, de compte client ni de stock chiffré. Le calculateur de vitrage a été écarté par le responsable du projet.

## D-26. Prix d'exemple

Le responsable du projet a demandé des articles et des prix de démonstration en attendant ceux du client. Très peu de prix camerounais sont publiés en ligne : trois prix viennent de sources, les autres sont des ordres de grandeur sans source. Tous portent `is_demo`, un bandeau et un badge publics, et sont exclus de l'indexation.

## D-27. Accès à l'administration

Cinq échecs de connexion bloquent un email pendant cinq minutes depuis une même adresse IP. Mot de passe de 12 caractères minimum, avec majuscule, minuscule et chiffre. « Mot de passe oublié » apparaît seulement si une messagerie est configurée ; sinon, `php artisan ali:create-admin` change le mot de passe.

## D-28. Palette et nom définitifs

Le 29 décembre 2026, après réception du logo, le responsable du projet a validé le remplacement de l'orange cuivre et du bleu verre (D-18) par des bruns tirés du logo, et l'orthographe « ALI METALU ». Le logo porte « ALI-METALU », avec un trait d'union. Les noms techniques (dépôt, bases `ali_metal`, commandes `ali:`) ne changent pas.

## D-29. Accueil animé

Le responsable du projet trouvait le site trop fade et a validé une nouvelle page d'accueil sur aperçu, puis des titres plus petits (56 px pour le slogan, 40 px pour les sections sur ordinateur).

- Aucune bibliothèque ajoutée : styles dans `resources/css/home.css`, script dans `resources/js/motion.js`. Sans JavaScript ou avec les animations réduites, le contenu reste visible.
- L'ouverture dure 1,5 seconde, en CSS, une fois par session (`intro_seen`), et seulement si une photo d'accueil existe.
- « Du plan à l'ouvrage » superpose un dessin (`gate-plan`) à `public/images/plan-portail.webp`. Cette image d'illustration ne vient pas de la base : `ali:remove-demo` ne la retire pas. La remplacer impose de refaire le tracé.
- L'accueil montre cinq réalisations. La sixième illustre la section des arguments.

## D-30. Pages intérieures

Le 29 décembre 2026, le responsable du projet a demandé d'aligner les autres pages publiques sur le nouvel accueil.

- `page-header` : bandeau sombre commun. Une photo ou un dessin occupe la droite ; sinon, le motif de ferronnerie du logo (`ironwork`), ou une fenêtre coulissante et son profilé (`window-profile`) sur les pages de matériaux, car la boutique ne vend pas de fer forgé.
- Prestations : une rangée par métier, photo en alternance à gauche et à droite. Réalisations : grille de tuiles (`project-tile`), avec une grande photo par groupe de six.
- Chaque page se termine par un appel au devis, sauf la demande de devis, « Ma liste » et mentions légales.
- `project-card`, `service-card` et `services-grid` sont supprimés, remplacés par `project-tile`, `project-row` et `service-panels`.

## D-31. Mention « Illustration » retirée du site public

Le 29 décembre 2026, le responsable du projet a demandé de retirer cette mention des images générées par IA, qui seront remplacées par de vraies photos. `is_demo` reste en base : l'administration signale toujours ces images, les réalisations d'exemple ne sont pas indexées et `ali:remove-demo` les retire. Les mentions légales indiquent que certaines images sont des illustrations : la phrase disparaît seule quand il ne reste aucun exemple et que `plan_is_illustration` (`config/app.php`) vaut `false`, à changer en remplaçant l'image de « Du plan à l'ouvrage ». La mention « Exemple » du catalogue reste, car les prix sont fictifs.

## D-32. Une seule page pour le devis et les coordonnées

Le 29 décembre 2026, le responsable du projet a demandé de retirer « Contact » : le lien menait à la même page que « Demander un devis ». La page s'appelle désormais « Demander un devis », à l'adresse `/demander-un-devis`, et garde les coordonnées. `/contact` y redirige.

## D-33. Mention « Exemple » retirée du catalogue public

Le 29 décembre 2026, le responsable du projet a demandé un catalogue sans bandeau ni étiquette d'exemple. Remplace D-26 et D-31 sur ce point. Une phrase indique que les prix sont à confirmer en boutique. Les articles restent `is_demo` : signalés dans l'administration, non indexés et retirés par `ali:remove-demo`. Les prix fictifs et les photos provisoires doivent être remplacés avant la mise en ligne.

## D-34. Démonstration en ligne gratuite sur alwaysdata

Le 29 décembre 2026, le responsable du projet a choisi l'offre gratuite d'alwaysdata pour présenter le site au client. L'offre payante et le nom de domaine viendront après son accord. Netlify a été écarté : il n'exécute pas PHP.

- `APP_SEARCH_HIDDEN=true` ajoute `X-Robots-Tag: noindex` à toutes les pages et retire le sitemap. Le paquet ajoute la même règle aux images. `robots.txt` laisse les pages lisibles, sinon un moteur ne verrait pas l'interdiction.
- `deploy/preparer.sh` fabrique l'archive : sans `.env`, compte, demande de devis ni coordonnées d'essai. `deploy/installer.sh` règle, installe et met à jour sans remplacer le contenu existant.
- Le schéma vient des migrations et seules les données sont copiées : alwaysdata utilise MariaDB, le poste local MySQL 8.
- `UseSiteScheme` : le chiffrement s'arrête avant PHP chez l'hébergeur. Si `APP_URL` est en `https`, liens et redirections le restent.

Marche à suivre : `MISE_EN_LIGNE.md`.

## D-35. Alertes par email

Le 29 décembre 2026, le responsable du projet a demandé une alerte à chaque demande de devis et à chaque « Ma liste ».

- Destinataire : `alert_email`, jamais public, sinon l'email de l'entreprise. Sans adresse, rien n'est envoyé.
- La demande est enregistrée avant l'envoi. Un échec est écrit dans le journal et le visiteur ne voit aucune erreur.
- La pièce jointe reste dans l'administration : l'email signale seulement sa présence.
- « Répondre » écrit au client s'il a laissé un email. Son texte est toujours échappé.
- alwaysdata : `sendmail` sans mot de passe, depuis `COMPTE@alwaysdata.net`, réglé par `deploy/installer.sh`. « Mot de passe oublié » devient alors disponible.
