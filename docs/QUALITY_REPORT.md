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
| Images de démonstration identifiables | Conforme | Badges publics et dans l'administration |
| Formulaire de devis | Conforme | Données et fichiers invalides, robots, limitation |
| Demandes enregistrées | Conforme | Du formulaire au tableau de bord |
| Routes d'administration protégées | Conforme | Toutes les routes testées pour les visiteurs et les comptes ordinaires |
| Tests essentiels | Conforme | Suite automatisée sur MySQL |
| Installation documentée | À vérifier à l'étape I | Installation dans un dossier neuf |
| Déploiement possible | À vérifier à l'étape I | Guide à écrire |

## Accessibilité

axe-core 4.14, règles WCAG 2.2 A et AA et bonnes pratiques : aucun défaut sur 25 pages, à 390 et 1280 pixels, ni avec le menu ouvert, un formulaire en erreur, une liste remplie ou la visionneuse ouverte. Un outil automatique ne détecte qu'une partie des problèmes : aucun essai n'a été fait avec un lecteur d'écran.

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
