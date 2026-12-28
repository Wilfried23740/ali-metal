# Modèle de données

Statut : proposition, à aligner sur les migrations à l'étape de création de la base.

Encodage `utf8mb4`. Toutes les tables métier ont une clé `id` et les colonnes `created_at` et `updated_at`.

## Relations

```text
services 1 ──── n projects 1 ──── n project_images
services 1 ──── n quote_requests   (facultatif)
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
| path | string | base du nom, commune aux trois largeurs |
| alt | string | nullable |
| width, height | unsigned int | évitent les décalages d'affichage |
| is_demo | boolean | faux par défaut |
| sort_order | unsigned int | |

Index : (`project_id`, `sort_order`).

**Couverture** : c'est la première image dans l'ordre d'affichage. « Définir comme couverture » place l'image en tête. Il ne peut donc jamais y avoir deux couvertures, ni aucune quand des images existent.

**Fichiers** : la cascade SQL n'efface pas les fichiers. La suppression d'une réalisation passe par `ImageStorage`, qui retire aussi les images du disque.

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
| attachment_path | string | nullable, disque privé |
| attachment_name | string | nullable, nom d'origine |
| attachment_mime | string | nullable |
| attachment_size | unsigned int | nullable |
| status | string | `new`, `in_progress`, `quote_sent`, `completed`, `archived` |

Index : (`status`, `created_at`).

L'énumération PHP `QuoteStatus` définit les statuts et leurs libellés français. Une demande « non traitée » a le statut `new`.

## settings

| Colonne | Type | Règle |
|---|---|---|
| key | string | unique |
| value | text | nullable |

Clés prévues : nom commercial, logo, slogan, description, téléphone, WhatsApp, email, adresse, ville, zone d'intervention, réseaux sociaux, texte du pied de page, textes de la page À propos, mentions légales. Une liste déclarée dans le code fixe les clés acceptées et leur validation.

## Tables écartées

- **media** : les images de réalisation ont leur table et chaque prestation n'a qu'une image. Une bibliothèque centrale compliquerait l'administration.
- **categories** : `services` remplit ce rôle.
- **Suppression douce** : le statut « Archivée » couvre les devis, et la dépublication couvre les prestations et les réalisations.

Laravel ajoute ses propres tables pour les sessions, le cache et la réinitialisation des mots de passe.
