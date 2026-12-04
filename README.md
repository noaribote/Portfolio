<div align="center">

# 🌐 Portfolio de Noa Ribote

**Portfolio personnel présentant mes projets, compétences, centres d’intérêt et parcours.**

![PHP](https://img.shields.io/badge/PHP-8%2B-777BB4)
![JavaScript](https://img.shields.io/badge/JavaScript-ES%20modules-F7DF1E)
![Statut](https://img.shields.io/badge/statut-en%20ligne-brightgreen)

[Voir le portfolio](https://www.noaribote.fr) · [Code source](https://github.com/noaribote/Portfolio) · [Me contacter](mailto:noaribotemoral@gmail.com)

![Capture](public/assets/siteweb.png)

</div>

---

## Sommaire

- [Pourquoi ce projet ?](#pourquoi-ce-projet-)
- [Fonctionnalités](#fonctionnalités)
- [Stack technique](#stack-technique)
- [Démarrage rapide](#démarrage-rapide)
- [Utilisation](#utilisation)
- [Structure du projet](#structure-du-projet)
- [Publication](#publication)
- [Licence](#licence)
- [Auteur](#auteur)

## Pourquoi ce projet ?

Ce portfolio présente mon parcours, mes compétences, mes projets et mes centres d’intérêt dans un même espace.

## Fonctionnalités

- Présentation personnelle, CV et coordonnées.
- Sélections musicales Spotify et carrousel de films et séries favoris.
- Galerie de projets avec liens et affichage progressif.
- Compétences, parcours professionnel et scolaire, avec filtres.
- Navigation adaptée aux écrans mobiles.
- Page de mentions légales (`?display=mentions`).
- Veille technologique sur les articles RSS du Journal du Hacker et de Developpez.com (`?display=blog`), filtrée par thèmes et triée par date.
- Animation 3D temporaire pour les évennements.
- Route JSON pour récupérer les informations publiques d’un dépôt GitHub.

## Stack technique

| Partie | Technologies et organisation |
| --- | --- |
| Serveur | PHP, routeur maison, contrôleur frontal et autoloader maison |
| Données | Tableaux PHP retournés par les fichiers sous `data/`, chargés en lecture seule par `DataStore` |
| Vues | PHP et HTML, avec layout partagé |
| Client | JavaScript en modules ES ; contrôleurs et vues séparés pour projets et filtres de parcours |
| Styles | CSS dans `public/css/`, organisé en base et composants |
| Animation 3D d’Halloween | Three.js, FBXLoader et modèle FBX |
| Icônes | Font Awesome chargé depuis CDN |
| Hébergement | Apache avec `mod_rewrite` et PHP ; `public/` est la racine web |

Les lecteurs musicaux sont intégrés depuis Spotify. L’API GitHub est disponible via `GET /api/github/repositories/{repository}?username={owner}` ; elle renvoie le nom complet, la description et l’URL du dépôt. Le navigateur n’en dépend pas actuellement pour afficher la galerie.

## Démarrage rapide

### Prérequis

- PHP 8 ou plus récent (le code utilise notamment les fonctions `str_starts_with` et les types stricts).
- Un navigateur récent.
- Python 3 (pour récupérer et mettre en cache les flux RSS de la page de veille).
- Une connexion Internet pour les ressources tierces (Spotify, Font Awesome et API GitHub).

### Lancer en local

Depuis la racine du dépôt, lancez le serveur de développement en exposant `public/` :

```sh
php -S localhost:8000 -t public
```

Ouvrez <http://localhost:8000>. Les mentions légales sont accessibles à <http://localhost:8000/?display=mentions>.

### Actualisation de la veille RSS

Le blog lit un cache local valable 8 heures : les visites du site ne contactent pas les flux RSS. Pour initialiser le cache, lancez une fois depuis la racine du projet :

```sh
php scripts/refresh_news.php
```

Sur le serveur, planifiez cette commande avec le cron système toutes les 8 heures (par exemple `0 */8 * * *`). Le script PHP vérifie lui-même l’âge du cache et utilise un verrou pour ignorer les exécutions concurrentes. Python 3 doit être installé. La variable d’environnement `PYTHON_BINARY` permet de préciser son exécutable si nécessaire.

Le serveur intégré de PHP n’applique pas le fichier `public/.htaccess`. Utilisez Apache avec `mod_rewrite` pour vérifier la réécriture, les redirections HTTPS et les pages d’erreur configurées pour la production.

### Route GitHub

```text
GET /api/github/repositories/{repository}?username={owner}
```

`username` est facultatif et vaut `noaribote` par défaut. La route appelle l’API publique GitHub : un `GITHUB_TOKEN` peut être fourni dans l’environnement pour l’authentification. En cas d’échec amont, la route répond avec une erreur JSON et le statut 502.

## Utilisation

Les contenus des projets, compétences, expériences et formations sont stockés sous forme de tableaux PHP dans `data/`. Pour modifier ces contenus, éditez le fichier de jeu de données concerné en conservant ses clés et son format. Ces fichiers sont chargés par `app/Core/DataStore.php` et sont en lecture seule depuis l’application.

La configuration des chemins est dans `config/config.php`. Les contrôleurs coordonnent route et modèle, les modèles préparent les données et les vues produisent le HTML.

## Structure du projet

```text
.
├── config/
|   ├── .htaccess                     # Accès direct interdit
│   └── config.php                    # Constantes de chemins
├── data/
|   ├── .htaccess                     # Accès direct interdit
│   ├── cache/                        # Cache RSS généré (news.json)
│   ├── experience.php                # Parcours professionnel et scolaire
│   ├── media.php                     # Médias et sélections
│   ├── projects.php                  # Projets
│   ├── settings.php                  # Présentation et réglages de contenu
│   └── skills.php                    # Compétences
├── scripts/
│   ├── news_feed.py                  # Récupération, filtrage et cache des flux RSS
│   └── refresh_news.php              # Actualisation CLI conditionnelle du cache RSS
├── app/
|   ├── .htaccess                     # Accès direct interdit
│   ├── Core/
│   │   ├── Controller.php            # Contrôleur de base
│   │   ├── DataStore.php             # Chargement et cache des jeux de données
│   │   └── Router.php                # Routage des pages et de l’API
│   ├── Controllers/
│   │   ├── GitHubController.php      # Réponse JSON GitHub
│   │   └── HomeController.php        # Accueil et mentions
│   ├── Models/
│   │   ├── GitHubApi.php             # Appel à l’API GitHub
│   │   ├── NewsFeed.php              # Chargement des articles de la veille
│   │   └── Portfolio.php             # Assemblage des données du portfolio
│   └── Views/
│       ├── blog/                     # Veille technologique (?display=blog)
│       ├── home/                     # Page d’accueil
│       ├── mentions/                 # Mentions légales
│       ├── partials/                 # Description et conteneur Halloween
│       └── layout.php                # Document HTML partagé
├── public/                           # Seul document root à exposer
│   ├── index.php                     # Contrôleur frontal et autoloader
│   ├── .htaccess                     # Réécritures, HTTPS et pages d’erreur Apache
│   ├── assets/                       # Images, logos et modèle 3D
│   ├── css/
│   │   ├── base.css                  # Styles communs
│   │   └── components/               # Composants CSS, dont blog.css
│   ├── downloads/                    # CV et styles associés
│   ├── error/                        # Pages d’erreur statiques
│   ├── js/
│   │   ├── app.js                    # Entrée des modules client
│   │   ├── core/                     # Observable
│   │   ├── controllers/              # Orchestration des interactions
│   │   ├── events/                   # Événement 3D Halloween
│   │   ├── models/                   # État client
│   │   └── views/                    # Rendu et hooks DOM
│   ├── robots.txt
│   └── sitemap.xml
├── AGENTS.md                         # Instructions de maintenance du dépôt
├── LICENSE
└── README.md
```

## Publication

Configurez le serveur pour que le document root pointe vers `public/`. `public/.htaccess` envoie les requêtes ne correspondant pas à un fichier ou dossier existant vers `public/index.php`, et configure les redirections HTTPS et pages d’erreur Apache.

## Licence

Le fichier [LICENSE](LICENSE) autorise la lecture du code et la redistribution de sa version originale non modifiée, sous réserve de conserver la licence et d’attribuer clairement l’auteur avec un lien vers le dépôt. La modification, l’adaptation et la redistribution de versions modifiées sont interdites sans autorisation écrite préalable.

## Auteur

**RIBOTE--MORAL Noa** : [Portfolio](https://www.noaribote.fr) · [GitHub](https://github.com/noaribote) · [LinkedIn](https://www.linkedin.com/in/ribote-noa)
