<div align="center">

# 🌐 Portfolio de Noa Ribote

**Portfolio personnel présentant mes projets, compétences, centres d’intérêt et parcours.**

![PHP](https://img.shields.io/badge/PHP-8%2B-777BB4)
![Statut](https://img.shields.io/badge/statut-en%20ligne-brightgreen)

[Voir le portfolio](https://www.noaribote.fr) · [Code source](https://github.com/noaribote/Portfolio) · [Me contacter](mailto:noaribotemoral@gmail.com)

![Capture](portfolio/assets/siteweb.avif)

</div>

---

## Sommaire

- [Pourquoi ce projet ?](#pourquoi-ce-projet-)
- [Fonctionnalités](#fonctionnalités)
- [Stack technique](#stack-technique)
- [Démarrage rapide](#démarrage-rapide)
- [Utilisation](#utilisation)
- [Images AVIF](#images-avif)
- [Structure du projet](#structure-du-projet)
- [Publication](#publication)
- [Licence](#licence)
- [Auteur](#auteur)

## Pourquoi ce projet ?

Ce portfolio présente mon parcours, mes compétences, mes projets et mes centres d’intérêt dans un même espace.

## Fonctionnalités

- Présentation personnelle, recherche d’alternance en développement web, CV et coordonnées.
- Sélections musicales Spotify et carrousel de films et séries favoris.
- Projet à la une avec statistiques illustrées et galerie à affichage progressif.
- Fiches projet, liens vers les dépôts et lecture des README dans le portfolio.
- Compétences illustrées par des projets et filtres du parcours professionnel et scolaire.
- Navigation adaptée aux écrans mobiles.
- Page de mentions légales (`?display=mentions`).
- Veille technologique sur les articles RSS du Journal du Hacker et de Developpez.com (`?display=blog`), filtrée par thèmes et triée par date.
- Du 31 décembre au 6 janvier inclus, quatre feux d’artifice décollent du bas de l’écran à l’ouverture de l’accueil, ou trois si la fenêtre fait moins de 700 px de large. Ils explosent dans le haut de l’écran puis s’estompent. En mode de réduction des animations, les fusées montent à la verticale et les gerbes s’ouvrent plus lentement, sans flash.
- Animation 3D d’Halloween le 31 octobre, selon la date du serveur PHP.
- Du 20 au 27 décembre inclus, sept cadeaux 3D tombent à l’ouverture de l’accueil, avec 300 ms entre chaque départ. Chaque cadeau tourne sur les axes X et Y à son propre rythme. Le mode de réduction des animations limite les rotations et supprime les mouvements latéraux.
- Route JSON pour récupérer les informations publiques d’un dépôt GitHub.

## Stack technique

| Partie | Technologies et organisation |
| --- | --- |
| Architecture | MVC (Modèle-Vue-Contrôleur) |
| Serveur | PHP, routeur maison, contrôleur frontal et autoloader maison |
| Données | Tableaux PHP retournés par les fichiers sous `data/`, chargés en lecture seule par `DataStore` |
| Vues | PHP et HTML, avec layout partagé |
| Client | Modules JavaScript pour la navigation, le carrousel, les projets, le lecteur de README et les filtres du parcours |
| Styles | CSS dans `portfolio/css/`, organisé en base et composants |
| Images locales | AVIF préencodés, sélection par le navigateur avec `<picture>` |
| Feux d’artifice du Nouvel An | Canvas 2D |
| Animations 3D d’Halloween et de Noël | Three.js et FBXLoader en local, rendu WebGL 2 ou SVG en secours |
| Icônes | Font Awesome chargé depuis CDN |
| Hébergement | Apache avec `mod_rewrite` et PHP (racine web dans `portfolio/`) |

La galerie affiche d’abord les introductions de `data/projects.php`. Le navigateur interroge directement l’API GitHub et remplace chaque introduction si le dépôt possède une description. Le lecteur de README utilise Marked pour afficher le fichier `README.md` de la branche `main`.

## Démarrage rapide

### Prérequis

- PHP 8 ou plus récent en ligne de commande. Aucune base de données ni installation via Composer ou npm n’est nécessaire.
- Un navigateur prenant en charge AVIF.
- Python 3 (pour récupérer et mettre en cache les flux RSS de la page de veille).
- Une connexion Internet pour Spotify, Font Awesome, GitHub et Marked. Les animations saisonnières utilisent les fichiers locaux.

### Lancer en local

Depuis la racine du dépôt, lancez le serveur de développement en exposant `portfolio/`.

```sh
php -S localhost:8000 -t portfolio
```

Ouvrez [l’accueil](http://localhost:8000/), [la veille](http://localhost:8000/?display=blog) ou [les mentions légales](http://localhost:8000/?display=mentions).

Le serveur intégré de PHP n’applique pas le fichier `portfolio/.htaccess`. Utilisez Apache avec `mod_rewrite` pour vérifier la réécriture, les redirections HTTPS et les pages d’erreur configurées pour la production.

### Actualisation de la veille RSS

Le blog lit `data/cache/news.json`. Si le cache manque ou date de plus de 8 heures, PHP tente de le mettre à jour à l’ouverture de la page. Pour lancer la même vérification manuellement, exécutez cette commande depuis la racine du dépôt.

```sh
php scripts/refresh_news.php
```

Le script vérifie l’âge du cache et utilise un verrou pour éviter les collectes simultanées. Il doit pouvoir écrire dans `data/cache/` et lancer Python 3 via `exec()`. La variable `PYTHON_BINARY` permet de préciser le chemin de Python. La collecte conserve jusqu’à 60 articles des 30 derniers jours après filtrage et suppression des doublons.

Si le serveur web ne peut pas lancer PHP en ligne de commande, planifiez cette commande avec cron, par exemple toutes les heures (`0 * * * *`).

### Route GitHub

```text
GET /api/github/repositories/{repository}?username={owner}
```

`username` est facultatif et vaut `noaribote` par défaut. Cette route PHP renvoie `full_name`, `description` et `html_url`. Elle nécessite `allow_url_fopen` et accepte un jeton facultatif via la variable d’environnement `GITHUB_TOKEN`. Si la requête vers GitHub échoue, elle renvoie une erreur JSON avec le statut 502.

## Utilisation

Les contenus des projets, compétences, expériences et formations sont stockés sous forme de tableaux PHP dans `data/`. Pour modifier ces contenus, éditez le fichier de jeu de données concerné en conservant ses clés et son format. Ces fichiers sont chargés par `app/Core/DataStore.php` et sont en lecture seule depuis l’application.

- **Présentation** — Modifiez le texte partagé avec la méta-description dans `app/Views/partials/description.php` et les coordonnées dans `app/Views/home/index.php`.
- **CV** — Indiquez la date dans `pdfCV` de `data/settings.php` et déposez le fichier `portfolio/downloads/RIBOTE--MORAL_Noa_CV_JJ-MM-AA.pdf`. Git ignore ce PDF, qui doit être transféré séparément. En son absence, le bouton ouvre la [version HTML](portfolio/downloads/views/html/cv-developpeur.html).
- **Projets** — Dans `data/projects.php`, modifiez `featuredProject` pour le projet à la une et `Projects` pour la galerie. Indiquez le nom AVIF sans suffixe de taille dans `image`. Placez la source dans `portfolio/assets/originals/images/projects/` et [régénérez les images](#images-avif).
- **Statistiques XMB** — Renseignez les chiffres dans `featuredProject.stats` et ajoutez des captures **déjà anonymisées** dans les sous-dossiers `visites/` et `membres/` de `portfolio/assets/originals/images/projects/xmb-stats/`. Régénérez les images après chaque ajout ou retrait. Chaque capture fournit un aperçu et un agrandissement AVIF accessible au clic. Les indicateurs sans capture restent masqués.

### Événements saisonniers

Sur l’accueil, `HomeController` demande à [SeasonalEvent.php](app/Models/SeasonalEvent.php) quel événement correspond à la date du serveur PHP. Pour changer les dates, modifiez uniquement ce modèle. Le blog et les mentions légales ne chargent aucune animation.

Lorsqu’un événement est actif, `layout.php` charge le style commun et la vue [seasonal-event.php](app/Views/partials/seasonal-event.php). [SeasonalEventController.js](portfolio/js/controllers/SeasonalEventController.js) charge la scène sélectionnée, adapte le rendu à l’écran et libère les ressources à la fin. Le calque fixe laisse passer les clics et le défilement.

| Événement | Scène JavaScript | Modèles dans `portfolio/assets/models/` |
| --- | --- | --- |
| Nouvel An | [fireworks.js](portfolio/js/views/events/fireworks.js) | Aucun |
| Halloween | [halloween.js](portfolio/js/views/events/halloween.js) | `RunningZombie3D.fbx` |
| Noël | [christmas.js](portfolio/js/views/events/christmas.js) | `presents/present.fbx`, `presents/present-reverse.fbx` et `presents/present-noel.fbx` |

Le module Three.js dans `portfolio/js/vendor/` est livré avec le site et chargé uniquement pour les scènes 3D. Pour le reconstruire, exécutez les commandes suivantes depuis la racine du dépôt en remplaçant `CHEMIN_TEMP` par un dossier de travail vide hors du dépôt. Cette étape facultative nécessite Node.js et npm.

```sh
npm install --prefix CHEMIN_TEMP three@0.170.0 fflate@0.8.2 esbuild@0.25.12
node scripts/build-events.cjs CHEMIN_TEMP
```

## Images AVIF

Le site utilise des fichiers statiques. PHP lit `data/image-variants.json` et prépare les balises `<source media>` de chaque `<picture>`. Le navigateur choisit le fichier correspondant à la largeur de la fenêtre avant le téléchargement, y compris sans JavaScript. Les affiches du carrousel et la bannière Instagram ont une taille fixe. La modale des README et les lecteurs Spotify affichent aussi des ressources externes, gérées par leurs hébergeurs.

Le générateur ajoute 50 px à la dimension de référence, conserve les proportions et limite le résultat à la définition de la source. Pour les captures de projets, il inclut le zoom de 5 % au survol. Les plages ci-dessous suivent les changements de colonnes dans `portfolio/css/components/main.css`.

| Emplacement | Largeur de fenêtre en px, par ordre croissant | Dimension AVIF en px, dans le même ordre |
| --- | --- | --- |
| Galerie | ≤ 400, ≤ 480, ≤ 740, ≤ 1024, au-delà | largeurs 410, 484, 725, 493, 602 |
| Projet à la une | ≤ 400, ≤ 480, ≤ 700, ≤ 940, au-delà | largeurs 410, 484, 687, 909, 678 |
| Portrait | ≤ 700, ≤ 1260, au-delà | hauteurs 467, 560, 474 |
| Signature | ≤ 680, au-delà | largeurs 270, 330 |
| Logo de navigation | ≤ 400, au-delà | largeurs 78, 90 |
| Logos du parcours | ≤ 740, au-delà | largeurs 86, 98 |
| Affiches et bannière | toutes | affiches de 270 px de haut, bannière de 154 px de large |

### Originaux

Les fichiers sous `portfolio/assets/originals/` conservent leur nom, leur extension et leur arborescence. Ils sont **publics par URL directe**, par exemple `https://www.noaribote.fr/assets/originals/images/noa/noaribote2.webp`. Le site ne propose aucun lien vers eux. Apache interdit le listing du dossier et envoie `X-Robots-Tag: noindex, nofollow` si `mod_headers` est actif. Toute personne connaissant l’URL peut les télécharger, métadonnées comprises.

### Régénération

Les AVIF et le fichier JSON sont livrés avec le site. Pour modifier les images, déposez les sources PNG, JPEG, WebP, ICO ou AVIF sous `portfolio/assets/originals/`. Utilisez Node.js 20.9 ou supérieur, npm et FFmpeg (pour décoder les ICO). Depuis la racine du dépôt, remplacez `CHEMIN_TEMP` par un dossier de travail vide hors du dépôt.

```sh
npm install --prefix CHEMIN_TEMP sharp@0.35.6
node scripts/build-images.cjs CHEMIN_TEMP
```

Le script écrit les AVIF sous `portfolio/assets/` et reconstruit `data/image-variants.json`. Publiez-les ensemble. Si la mise en page ou le projet à la une change, ajustez les règles de `layout()` dans [build-images.cjs](scripts/build-images.cjs). Les deux ICO identiques partagent un favicon et les photos inutilisées gardent leur définition.

## Structure du projet

```text
.
├── config/
│   ├── .htaccess                     # Accès direct interdit
│   └── config.php                    # Constantes de chemins
├── data/
│   ├── .htaccess                     # Accès direct interdit
│   ├── cache/                        # Cache RSS généré (news.json)
│   ├── experience.php                # Parcours professionnel et scolaire
│   ├── image-variants.json           # Variantes AVIF et captures XMB générées
│   ├── media.php                     # Médias et sélections
│   ├── projects.php                  # Projets
│   ├── settings.php                  # Date du CV et dimensions des lecteurs Spotify
│   └── skills.php                    # Compétences
├── scripts/
│   ├── .htaccess                     # Accès direct interdit
│   ├── build-events.cjs              # Reconstruction du module Three.js partagé
│   ├── build-images.cjs              # Génération hors ligne des images AVIF
│   ├── news_feed.py                  # Récupération, filtrage et cache des flux RSS
│   └── refresh_news.php              # Actualisation CLI conditionnelle du cache RSS
├── app/
│   ├── .htaccess                     # Accès direct interdit
│   ├── Core/
│   │   ├── Controller.php            # Contrôleur de base
│   │   ├── DataStore.php             # Chargement et cache des jeux de données
│   │   └── Router.php                # Routage des pages et de l’API
│   ├── Controllers/
│   │   ├── GitHubController.php      # Réponse JSON GitHub
│   │   └── HomeController.php        # Accueil, veille et mentions
│   ├── Models/
│   │   ├── GitHubApi.php             # Appel à l’API GitHub
│   │   ├── NewsFeed.php              # Chargement des articles de la veille
│   │   ├── Portfolio.php             # Assemblage des données du portfolio
│   │   └── SeasonalEvent.php         # Calendrier des événements
│   └── Views/
│       ├── blog/                     # Veille technologique (?display=blog)
│       ├── home/                     # Page d’accueil
│       ├── mentions/                 # Mentions légales
│       ├── partials/                 # Sections de l’accueil et calque saisonnier
│       └── layout.php                # Document HTML partagé
├── portfolio/                        # Seule racine web à exposer
│   ├── index.php                     # Contrôleur frontal et autoloader
│   ├── .htaccess                     # Réécritures, HTTPS et pages d’erreur Apache
│   ├── assets/                       # Images AVIF et modèles 3D
│   │   └── originals/                # Fichiers source accessibles par URL directe
│   ├── css/
│   │   ├── base.css                  # Styles communs
│   │   └── components/               # Composants CSS, dont blog.css
│   ├── downloads/                    # CV en HTML et PDF local
│   ├── error/                        # Pages d’erreur statiques
│   ├── js/
│   │   ├── app.js                    # Entrée des modules client
│   │   ├── core/                     # Observable
│   │   ├── controllers/              # Orchestration des interactions
│   │   ├── models/                   # État client
│   │   ├── vendor/                   # Bibliothèques tierces des animations 3D
│   │   └── views/                    # Vues DOM et scènes saisonnières dans events/
│   ├── robots.txt
│   └── sitemap.xml
├── LICENSE
└── README.md
```

## Publication

Configurez le `DocumentRoot` d’Apache sur `portfolio/`, comme indiqué par `PUBLIC_PATH` dans `config/config.php`. Activez `mod_rewrite` et `mod_mime` et autorisez les directives des deux fichiers `.htaccess` publics, dont `Options -Indexes` dans `assets/originals/`. `portfolio/.htaccess` déclare le type `image/avif`, envoie les requêtes ne correspondant pas à un fichier ou dossier existant vers `portfolio/index.php` et configure les redirections HTTPS et pages d’erreur Apache.

## Licence

Le fichier [LICENSE](LICENSE) autorise la lecture du code et la redistribution de sa version originale non modifiée, sous réserve de conserver la licence et d’attribuer clairement l’auteur avec un lien vers le dépôt. La modification, l’adaptation et la redistribution de versions modifiées sont interdites sans autorisation écrite préalable.

## Auteur

**RIBOTE--MORAL Noa** : [Portfolio](https://www.noaribote.fr) · [GitHub](https://github.com/noaribote) · [LinkedIn](https://www.linkedin.com/in/ribote-noa)
