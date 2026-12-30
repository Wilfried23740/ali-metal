# Mettre le site en ligne sur alwaysdata (démonstration gratuite)

Guide pour une personne non développeur. Faites les étapes dans l'ordre et passez à la suivante seulement quand le résultat attendu est obtenu.

Partout, remplacez `COMPTE` par le nom de votre compte alwaysdata.

## Avant de commencer

- L'offre gratuite ne doit pas servir à gagner de l'argent. Demandez à alwaysdata si une démonstration à un client est acceptée.
- L'inscription demande de valider une carte bancaire. alwaysdata annonce qu'aucun montant n'est débité.
- Ne donnez vos mots de passe à personne, assistant compris.
- Le paquet à envoyer est `storage/app/mise-en-ligne/ali-metalu.tar.gz`.

Les noms de menus viennent de la documentation d'alwaysdata. Certains boutons peuvent s'appeler un peu autrement à l'écran.

## Étape 1 : créer le compte

1. Ouvrez https://www.alwaysdata.com/fr/inscription/ et créez votre profil.
2. Créez ensuite un compte d'hébergement avec l'offre gratuite. Son nom formera l'adresse du site : choisissez par exemple `alimetalu`.

**Résultat attendu :** vous voyez l'interface d'administration d'alwaysdata.

## Étape 2 : choisir la version de PHP

1. Menu **Environnement > PHP**.
2. Choisissez la version **8.5** (8.3 et 8.4 conviennent aussi), puis enregistrez.

**Résultat attendu :** la version choisie reste affichée.

## Étape 3 : créer la base de données

1. Menu **Bases de données > MySQL**.
2. Créez une base nommée `COMPTE_ali`.
3. Donnez **tous les droits** sur cette base à un utilisateur, et notez son nom et son mot de passe.

**Résultat attendu :** la base `COMPTE_ali` apparaît dans la liste.

## Étape 4 : autoriser la connexion à distance

1. Menu **Accès distant > SSH**.
2. Modifiez l'utilisateur qui porte le nom de votre compte.
3. Donnez-lui un mot de passe et autorisez la connexion par mot de passe.

**Résultat attendu :** l'utilisateur est enregistré.

## Étape 5 : envoyer le paquet

1. Sur votre ordinateur, ouvrez le menu Démarrer, tapez `PowerShell` et ouvrez-le.
2. Collez ces deux lignes l'une après l'autre, avec Entrée après chacune :

```powershell
cd C:\Users\Lenovo\Desktop\ALI-METAL\storage\app\mise-en-ligne
scp ali-metalu.tar.gz COMPTE@ssh-COMPTE.alwaysdata.net:
```

Les deux-points à la fin sont importants. À la première connexion, répondez `yes`. Tapez ensuite le mot de passe de l'étape 4 : rien ne s'affiche pendant la saisie, c'est normal.

**Résultat attendu :** la ligne se termine par `100%`.

## Étape 6 : installer le site

1. Dans la même fenêtre, connectez-vous au serveur :

```powershell
ssh COMPTE@ssh-COMPTE.alwaysdata.net
```

2. Lancez l'installation :

```sh
tar -xzf ali-metalu.tar.gz && bash ali-metalu/installer.sh
```

3. Appuyez sur Entrée pour garder les réglages proposés s'ils sont justes, puis tapez le mot de passe de la base (étape 3).
4. À la fin, créez l'administrateur du site : email, nom et mot de passe d'au moins 12 caractères.

**Résultat attendu :** `INSTALLATION TERMINÉE`, suivi du dossier à indiquer à l'étape 7. En cas de message `ARRÊT`, corrigez ce qui est indiqué puis relancez `bash ali-metalu/installer.sh`.

## Étape 7 : relier l'adresse au site

1. Menu **Web > Sites**. Modifiez le site existant ou ajoutez-en un.
2. Adresse : `COMPTE.alwaysdata.net`. Type : **PHP**.
3. Répertoire racine : le dossier affiché à la fin de l'étape 6. Il se termine par `ali-metalu/public`. **Ne retirez jamais `/public`** : c'est ce qui protège les fichiers privés.
4. Dans la partie **SSL**, cochez **Forcer le HTTPS**, puis enregistrez.

**Résultat attendu :** `https://COMPTE.alwaysdata.net` affiche le site.

## Étape 8 : compléter et vérifier

Connectez-vous sur `https://COMPTE.alwaysdata.net/admin/connexion`, puis :

- [ ] dans les paramètres, saisissez le téléphone, l'email et l'adresse. Ils sont vides exprès ;
- [ ] dans les paramètres, partie **Alertes**, saisissez l'email qui doit recevoir les demandes, enregistrez, puis touchez **Envoyer un email d'essai** en bas de la page. Regardez aussi dans les courriers indésirables ;
- [ ] ouvrez l'accueil, une prestation, les matériaux et les réalisations, sur ordinateur et téléphone ;
- [ ] envoyez une demande de devis avec une photo et retrouvez-la dans l'administration ;
- [ ] ajoutez une photo de téléphone à un article, puis vérifiez qu'elle s'affiche ;
- [ ] ouvrez `https://COMPTE.alwaysdata.net/.env` : la page doit être introuvable ou interdite (« Forbidden ») ;
- [ ] supprimez la demande d'essai.

Le lien peut ensuite être envoyé au client.

## Mettre à jour le site

1. Sur l'ordinateur, dans Git Bash, à la racine du projet : `npm run build && bash deploy/preparer.sh`. Environ une minute, ou une dizaine si les bibliothèques PHP ont changé.
2. Refaites les étapes 5 et 6. Les réglages, le contenu saisi en ligne, les comptes et les demandes sont gardés.

## Avant l'ouverture au public

- Passer sur une offre payante et prendre un nom de domaine.
- Remplacer les prix fictifs, les 23 photos provisoires et les réalisations d'exemple. `php artisan ali:remove-demo` retire les exemples.
- Dans `.env` : `APP_SEARCH_HIDDEN=false` et `APP_URL=https://le-vrai-domaine` sans `www`, puis `php artisan optimize`.
- Retirer les lignes « Démonstration » à la fin de `public/.htaccess`.
- Emails : créer une adresse au nom du domaine, puis la mettre dans `MAIL_FROM_ADDRESS`. L'installateur règle seulement l'envoi depuis `COMPTE@alwaysdata.net`.
