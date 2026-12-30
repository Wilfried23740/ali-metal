# Rapport de contrôle

Contrôles du 29 décembre 2026, sur le poste de développement, avec Apache 2.4 et PHP 8.5 en mode production (`APP_ENV=production`, `APP_DEBUG=false`).

## Critères du cahier des charges

| Critère | Résultat | Vérification |
|---|---|---|
| Site public fonctionnel | Conforme | Tests et navigateur |
| Design professionnel | Validé par le responsable du projet au fil des étapes | |
| Responsive | Conforme en émulation | 25 pages à 360, 390, 768, 1024 et 1440 pixels, aucun débordement |
| Prestations dynamiques | Conforme | Création, ordre, masquage et suppression testés |
| Portfolio fonctionnel | Conforme | Filtres, détail, visionneuse, clavier |
| Ajout et remplacement d'images | Conforme | Testé jusqu'aux fichiers sur le disque |
| Images de démonstration identifiables | Conforme | Badges dans l'administration seulement (D-31, D-33) |
| Formulaire de devis | Conforme | Données et fichiers invalides, robots, limitation |
| Demandes enregistrées | Conforme | Du formulaire au tableau de bord |
| Routes d'administration protégées | Conforme | Toutes les routes testées pour les visiteurs et les comptes ordinaires |
| Tests essentiels | Conforme | Suite automatisée sur MySQL |
| Installation documentée | À vérifier à l'étape I | Installation dans un dossier neuf |
| Déploiement possible | À vérifier à l'étape I | Guide à écrire |

## Accessibilité

axe-core 4.14, règles WCAG 2.2 A et AA et bonnes pratiques : aucun défaut sur 25 pages, à 390 et 1280 pixels, ni avec le menu ouvert, un formulaire en erreur, une liste remplie ou la visionneuse ouverte. Un outil automatique ne détecte qu'une partie des problèmes : aucun essai n'a été fait avec un lecteur d'écran.

Après la refonte des pages intérieures (D-30) : aucun défaut sur 11 pages publiques à 390 et 1366 pixels, liste remplie comprise, et aucun débordement à 360, 768, 1024 et 1440 pixels.

Au clavier : lien d'évitement, contour de focus visible, fermeture par Échap avec retour du focus.

## Performances

- Accueil sur mobile : 154 Ko au premier affichage, 12 fichiers, aucun décalage de mise en page.
- De 6 à 14 requêtes SQL par page.
- Compression et cache d'un an pour les images et les assets, par `public/.htaccess`.
- Affichage principal en 3 secondes sur le poste de développement, sans cache de configuration ni OPcache réglé. À mesurer de nouveau sur l'hébergement.

## Sécurité

- `composer audit` et `npm audit` : aucune vulnérabilité connue.
- `.env`, `.git` et le code source sont inaccessibles depuis le web.
- Un fichier PHP placé dans `storage` est refusé (403), pas exécuté.
- CSP, protection contre l'iframe et contre l'interprétation des types MIME sur toutes les pages.
- Aucun détail technique dans les erreurs en production.

## Non vérifié

- Vrais téléphones Android et iPhone, Safari et Firefox.
- Envoi réel d'emails, donc « Mot de passe oublié » jusqu'à la boîte de réception.
- Ouverture réelle de WhatsApp avec le numéro de l'entreprise.
- HTTPS et hébergement définitif.
- Lecteur d'écran.

## Contrôle complet après la refonte (29 décembre 2026)

Sur une copie en mode production, avec la base de test.

- 55 adresses publiques et 112 fichiers : aucun lien, fichier ou ancre cassé.
- 14 pages d'administration à 390 et 1366 pixels : aucun débordement, aucun défaut axe, aucune erreur JavaScript.
- Accès refusés : fichiers sensibles, administration sans compte ou avec un compte ordinaire, formulaire sans jeton, pièce jointe piégée, plus de cinq échecs de connexion.
- Corrigé : un faux nom de domaine (`Host`) était repris dans les liens, y compris ceux du mot de passe oublié. Seuls `APP_URL` et ses sous-domaines sont acceptés.
- Corrigé : un texte mal encodé provoquait une erreur 500 (recherche, formulaire). Il reçoit une erreur 400.
- Ajouté : HTTPS imposé par le navigateur pendant 180 jours après une visite en HTTPS (`Strict-Transport-Security`, production seulement).
- Affichage principal entre 0,5 et 2,1 secondes, aucun décalage visible, de 192 à 614 Ko par page.

## Paquet de mise en ligne (29 décembre 2026)

Installé sur ce poste avec Apache, PHP 8.5 limité à 256 Mo et une base MariaDB 10.10 séparée, en simulant un chiffrement arrêté avant PHP.

- Installation, relance sans perte et mauvais mot de passe de base : conformes.
- 101 adresses parcourues, photos comprises : aucune erreur. Pages et images portent `noindex`.
- `.env`, `composer.json`, journaux et fichiers PHP dans `storage` : jamais servis.
- Devis avec pièce jointe, connexion et remplacement d'une photo de 4000 × 3000 pixels (2,9 s) : conformes.
- Corrigé : après connexion, le site renvoyait vers `http`. Corrigé aussi : la fiche d'un devis avec pièce jointe exigeait l'extension PHP `intl`.
- En ligne sur `https://alimetalu.alwaysdata.net` : 101 adresses sans erreur, HTTPS imposé, certificat valide, `noindex` présent, `.env` interdit. Installation et création de l'administrateur réussies.
- Non vérifié en ligne : ajout de photos, envoi d'un devis, et adresse IP des visiteurs vue par le site, dont dépendent les limites d'envoi.

## Alertes par email (29 décembre 2026)

- Essai depuis les paramètres, devis et « Ma liste » : trois emails reçus par une messagerie factice, avec le bon destinataire et la bonne adresse de réponse.
- Testé automatiquement : adresse absente, robot, messagerie en panne, accès réservé à l'administration.
- Non vérifié : l'envoi réel depuis alwaysdata et le classement en courrier indésirable.
