# Modèle de données

Statut : appliqué. Ce document décrit les migrations existantes.

Encodage `utf8mb4`. Toutes les tables métier ont une clé `id` et les colonnes `created_at` et `updated_at`.

## Relations

```text
services 1 ──── n projects 1 ──── n project_images
services 1 ──── n quote_requests   (facultatif)
product_categories 1 ──── n products
products n ──── n services         (product_service)
settings   indépendante
users      indépendante
```

## users

| Colonne | Type | Règle |
|---|---|---|
| name | string | |
| email | string | unique |
| password | string | haché |
| is_admin | boolean | faux par défaut, jamais modifiable par affectation de masse |
| remember_token | string | nullable |

## services

Une ligne représente une catégorie de prestations, avec sa page de détail. Elle sert aussi de catégorie au portfolio.

| Colonne | Type | Règle |
|---|---|---|
| name | string | |
| slug | string | unique |
| summary | string(300) | texte des cartes |
| description | text | texte de la page de détail |
| works | json | liste indicative des travaux |
| image_path | string | nullable |
| image_alt | string | nullable |
| image_is_demo | boolean | faux par défaut |
| sort_order | unsigned int | 0 par défaut |
| is_published | boolean | faux par défaut |
| seo_title, seo_description | string | nullable |

Index : (`is_published`, `sort_order`).

## projects

| Colonne | Type | Règle |
|---|---|---|
| service_id | clé étrangère | suppression refusée si la prestation a des réalisations |
| title | string | |
| slug | string | unique |
| description | text | |
| location | string | nullable |
| completed_on | date | nullable |
| is_demo | boolean | faux par défaut |
| is_featured | boolean | sélection de l'accueil |
| is_published | boolean | faux par défaut, donc brouillon |
| seo_title, seo_description | string | nullable |

Index : (`is_published`, `completed_on`) et `service_id`.

`is_demo` porte sur la réalisation entière, car son titre et son texte sont fictifs autant que ses photos.

## project_images

| Colonne | Type | Règle |
|---|---|---|
| project_id | clé étrangère | suppression en cascade |
| path | string | chemin de l'image, voir plus bas |
| alt | string | nullable |
| is_demo | boolean | faux par défaut |
| sort_order | unsigned int | |

Index : (`project_id`, `sort_order`).

**Couverture** : c'est la première image dans l'ordre d'affichage. « Définir comme couverture » place l'image en tête. Il ne peut donc jamais y avoir deux couvertures, ni aucune quand des images existent.

**Chemin** : il contient les dimensions de la plus grande version, par exemple `projects/ab12_1448x1086`. La classe `Picture` en déduit les fichiers et l'attribut `srcset`. `services.image_path` et le paramètre `hero_image` suivent la même règle.

**Fichiers** : la cascade SQL n'efface pas les fichiers. Supprimer une réalisation avec Eloquent (`$project->delete()`) supprime aussi ses images du disque. Ne pas utiliser de suppression en masse par requête.

## quote_requests

| Colonne | Type | Règle |
|---|---|---|
| reference | string | unique, non devinable, communiquée au visiteur |
| service_id | clé étrangère | nullable, mise à null si la prestation est supprimée |
| service_name | string | nullable, copie du nom au moment de la demande |
| full_name | string | |
| phone | string(30) | |
| email | string | nullable |
| city | string | |
| description | text | |
| items | json | nullable, copie des articles de « Ma liste » avec quantités et prix du jour |
| attachment_path | string | nullable, disque privé |
| attachment_name | string | nullable, nom d'origine |
| attachment_mime | string | nullable |
| attachment_size | unsigned int | nullable |
| status | string | `new`, `in_progress`, `quote_sent`, `completed`, `archived` |

Index : (`status`, `created_at`).

L'énumération PHP `QuoteStatus` définit les statuts et leurs libellés français. Une demande « non traitée » a le statut `new`.

## product_categories

`name`, `slug` unique, `description` (300, nullable), `is_demo`, `sort_order`, `is_published`.

## products

| Colonne | Type | Règle |
|---|---|---|
| product_category_id | clé étrangère | suppression refusée si la famille a des articles |
| name, slug | string | slug unique |
| reference | string(60) | nullable |
| summary | string(200) | |
| description | text | nullable |
| unit | string | `ProductUnit` : pièce, barre, mètre, m², etc. |
| price_type | string | `fixed`, `from`, `on_request` |
| price | unsigned int | FCFA, null si sur demande |
| price_updated_on | date | automatique |
| availability | string | `in_stock`, `on_order` |
| image_path, image_alt, image_is_demo | | comme `services` |
| is_demo | boolean | article et prix d'exemple |
| is_featured, sort_order, is_published | | |

Un article n'est visible que si sa famille est publiée.

## settings

| Colonne | Type | Règle |
|---|---|---|
| key | string | unique |
| value | text | nullable |

`config/company.php` fixe les clés acceptées et leurs valeurs par défaut. `SettingsRepository` les lit et les écrit, avec un cache.

## Tables écartées

- **media** : les images de réalisation ont leur table et chaque prestation n'a qu'une image. Une bibliothèque centrale compliquerait l'administration.
- **categories** : `services` remplit ce rôle.
- **Suppression douce** : le statut « Archivée » couvre les devis, et la dépublication couvre les prestations et les réalisations.

Laravel ajoute ses propres tables pour les sessions, le cache et la réinitialisation des mots de passe.
