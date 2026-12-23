<div align="center">

# 🌐 Portfolio de Noa Ribote

**Portfolio personnel présentant mes projets, compétences, centres d’intérêt et parcours.**

![PHP](https://img.shields.io/badge/PHP-8%2B-777BB4)
![Statut](https://img.shields.io/badge/statut-en%20ligne-brightgreen)

[Voir le portfolio](https://www.noaribote.fr) · [Code source](https://github.com/noaribote/Portfolio) · [Me contacter](mailto:noaribotemoral@gmail.com)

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

- Présentation de ma recherche d’alternance, disponibilité, rythme et CV.
- Projet principal [Noa_chid’s XMB](https://www.noachidxmb.xyz/) avec capture du catalogue, fiche technique et statistiques illustrées lorsqu’elles sont disponibles.
- Galerie de huit autres réalisations. Quatre projets sont visibles au départ. Le bouton « Voir tous les projets » déclenche l’affichage progressif des suivants.
- Parcours filtrable, exemples de compétences en pratique, domaines techniques dépliables et langues.
- Sélection musicale Spotify et carrousel de films et séries dans « Un peu plus sur moi », puis coordonnées et réseaux sociaux.
- Navigation adaptée aux écrans mobiles.
- Page de mentions légales (`?display=mentions`).
- Veille technologique sur les articles RSS du Journal du Hacker et de Developpez.com (`?display=blog`), filtrée par thèmes et triée par date.
- Animation 3D pour Halloween.
- Route JSON pour récupérer les informations publiques d’un dépôt GitHub.

## Stack technique

| Partie | Technologies et organisation |
| --- | --- |
| Architecture | MVC (Modèle-Vue-Contrôleur) |
| Serveur | PHP, routeur maison, contrôleur frontal et autoloader maison |
| Données | Tableaux PHP retournés par les fichiers sous `data/`, chargés en lecture seule par `DataStore` |
| Vues | PHP et HTML, avec layout partagé |
| Client | JavaScript en modules ES ; contrôleurs et vues séparés pour projets et filtres de parcours |
| Styles | CSS dans `public/css/`, organisé en base et composants |
| Animation 3D d’Halloween | Three.js, FBXLoader et modèle FBX |
| Icônes | Font Awesome chargé depuis CDN |
| Hébergement | Apache avec `mod_rewrite` et PHP ; `public/` est la racine web |

Les lecteurs musicaux sont intégrés depuis Spotify. La galerie interroge directement l’API publique de GitHub pour les descriptions. La route PHP documentée ci-dessous reste disponible pour consulter un dépôt individuel.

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

### Présentation, parcours et compétences

- `app/Views/partials/description.php` contient le texte brut commun à la présentation et à la méta-description. Le CV PDF est choisi avec `pdfCV` dans `data/settings.php`. En son absence, le lien ouvre `public/downloads/views/html/cv-developpeur.html`.
- `data/experience.php` regroupe le parcours et les liens vers les projets. `data/media.php` définit la sélection musicale et l’ordre des affiches.
- `data/skills.php` associe des exemples à des réalisations dans `skillExamples`, puis définit les langues dans `languages`. Les 123 compétences de `SkillsDomainesTechniques` sont réparties en 12 domaines. Les niveaux techniques restent dans les données, sans notation affichée.

### Projets et descriptions GitHub

Dans `data/projects.php`, `featuredProject` décrit XMB et `Projects` contient la galerie. La clé de chaque entrée de la galerie sert d’ancre aux liens internes. Indiquez le nom réel du dépôt dans `repo`, le nom de sa capture locale dans `image` et, le cas échéant, son adresse publique dans `site`. Les images se trouvent dans `public/assets/images/projects/`.

PHP affiche d’abord le texte `intro` de chaque projet. À chaque chargement, `public/js/models/ProjectsModel.js` interroge [les dépôts publics de noaribote](https://api.github.com/users/noaribote/repos?per_page=100&page=1) par pages de 100. Le contrôleur et la vue mettent à jour les textes avec le champ `description` correspondant au nom du dépôt, sans tenir compte de la casse. Le texte local reste en place si JavaScript est désactivé, si la description est vide ou si GitHub est indisponible ou limite les requêtes.

Dans `app/Views/partials/`, `featured-project.php` et `projects.php` partagent les vues `project-preview.php` et `project-details.php`. La capture ouvre le dépôt. « Fiche projet » déplie les champs locaux `stack` et `details`. « Lire le README » ouvre le document GitHub dans une fenêtre de lecture dont les styles sont dans `public/css/components/readme.css`.

### Ajouter les captures de statistiques XMB

Déposez des captures anonymisées dans le dossier correspondant. Ces images seront publiques.

| Indicateur | Dossier depuis la racine du dépôt |
| --- | --- |
| 20 000+ visites mensuelles | `public/assets/images/projects/xmb-stats/visites/` |
| 2 500+ membres actifs | `public/assets/images/projects/xmb-stats/membres/` |

Chaque dossier accepte plusieurs fichiers PNG, JPG, JPEG ou WebP, y compris les extensions en majuscules et les noms avec espaces. Au rechargement, `app/Models/Portfolio.php` vérifie le format et les dimensions des images et ignore les fichiers invalides et les `.gitkeep`. Les captures se chargent à l’approche de la section et un clic ouvre l’original.

Chaque indicateur apparaît dès qu’il possède une capture valide. Quand les deux dossiers sont vides, la section et le lien « Voir les statistiques » disparaissent.

Vérifiez les chiffres affichés dans `data/projects.php`, sous `featuredProject` → `stats` → `visites` ou `membres`. Les champs `value` et `label` règlent la valeur et le libellé. Renseignez si possible la période (`period`), la source (`source`) et la définition d’un membre actif (`definition`). Les champs facultatifs laissés vides sont masqués. Les valeurs sont configurées manuellement, sans analyse automatique des chiffres dans les images.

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
│       ├── partials/                 # Présentation, projets, parcours, compétences, intérêts et Halloween
│       └── layout.php                # Document HTML partagé
├── public/                           # Seul document root à exposer
│   ├── index.php                     # Contrôleur frontal et autoloader
│   ├── .htaccess                     # Réécritures, HTTPS et pages d’erreur Apache
│   ├── assets/                       # Images, logos et modèle 3D
│   ├── css/
│   │   ├── base.css                  # Styles communs
│   │   └── components/               # Composants CSS, dont blog.css et readme.css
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
├── LICENSE
└── README.md
```

## Publication

Configurez le serveur pour que le document root pointe vers `public/`. `public/.htaccess` envoie les requêtes ne correspondant pas à un fichier ou dossier existant vers `public/index.php`, et configure les redirections HTTPS et pages d’erreur Apache.

## Licence

Le fichier [LICENSE](LICENSE) autorise la lecture du code et la redistribution de sa version originale non modifiée, sous réserve de conserver la licence et d’attribuer clairement l’auteur avec un lien vers le dépôt. La modification, l’adaptation et la redistribution de versions modifiées sont interdites sans autorisation écrite préalable.

## Auteur

**RIBOTE--MORAL Noa** : [Portfolio](https://www.noaribote.fr) · [GitHub](https://github.com/noaribote) · [LinkedIn](https://www.linkedin.com/in/ribote-noa)
