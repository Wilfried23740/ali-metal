# Plan de développement

Chaque étape se termine par des tests, la mise à jour de la documentation et un compte rendu. Une étape dont les tests échouent n'est pas terminée.

La création de la base (E) passe avant le site public (D), car les pages publiques lisent leurs contenus en base. Les lettres du cahier des charges sont conservées.

| Ordre | Étape | Statut |
|---|---|---|
| 1 | A. Audit et planification | Terminée |
| 2 | B. Initialisation | Terminée |
| 3 | C. Identité visuelle | Terminée et validée |
| 4 | E. Base de données | Terminée |
| 5 | D. Site public | Terminée |
| 6 | F. Administration et catalogue de matériaux | Terminée |
| 7 | G. Intégration | Terminée |
| 8 | H. Tests et corrections | Terminée, voir `QUALITY_REPORT.md` |
| 9 | I. Documentation et déploiement | À faire |

## B. Initialisation

Prérequis : `pdo_mysql` active et MySQL démarré.

- Installer Laravel 13 dans le dossier en conservant `docs/`.
- Fixer la plateforme Composer à PHP 8.3.
- Configurer la langue française, le fuseau `Africa/Douala`, `.env` et `.env.example`.
- Créer la base `ali_metal` et une base de test.
- Installer Tailwind, Alpine.js et Intervention Image.
- Initialiser Git et créer `AGENTS.md`.

**Validation** : la page de départ répond, les migrations de base passent sur MySQL, les tests s'exécutent et les assets se compilent.

## C. Identité visuelle

- Définir couleurs, typographie et espacements.
- Créer les composants communs et les trois gabarits : public, administration, connexion.

**Validation** : contrastes conformes au niveau AA, navigation au clavier, rendu contrôlé sur mobile et ordinateur.

## E. Base de données

- Créer migrations, modèles, énumération, factories et policies.
- Créer un seeder de référence (cinq prestations, paramètres sans coordonnées inventées) et un seeder de démonstration, à demander explicitement en production.
- Intégrer les images d'illustration, avec leur origine consignée.

**Validation** : migrations et retours arrière sur MySQL, relations et contraintes testées.

## D. Site public

- Pages, portfolio, visionneuse, formulaire de devis, WhatsApp.
- Référencement et pages d'erreur.

**Validation** : tests de chaque route, contenus non publiés inaccessibles, formulaire testé avec des données et fichiers invalides, filtres vérifiés.

## F. Administration

- Authentification et commande de création d'un administrateur.
- Tableau de bord, prestations, réalisations, photos, devis, paramètres.
- Catalogue de matériaux avec prix et « Ma liste », ajoutés à la demande du responsable du projet le 29 décembre 2026.

**Validation** : chaque route refuse les visiteurs et les comptes non autorisés ; envoi et suppression d'images vérifiés jusqu'aux fichiers sur le disque.

## G. Intégration

- Vérifier que chaque modification faite dans l'administration apparaît sur le site public.
- Vérifier l'affichage lorsque des contenus ou des coordonnées manquent.

**Validation** : parcours complets dans un navigateur.

## H. Tests et corrections

- Suite automatisée sur MySQL.
- Contrôle visuel à 360, 390, 768, 1024 et 1440 pixels.
- Contrôle des erreurs JavaScript, de l'accessibilité, des performances et de la sécurité.

**Validation** : tous les critères du cahier des charges sont vérifiés un par un, avec leur résultat.

## I. Documentation et déploiement

- Guides d'installation, de déploiement et d'utilisation de l'administration.
- Liste de contrôle de production, sauvegardes comprises.

**Validation** : installation complète dans un dossier neuf en suivant uniquement la documentation.

## Limites connues

Le rendu sur iPhone et Android sera vérifié par émulation. Un essai sur de vrais téléphones restera à faire avant la mise en ligne.
