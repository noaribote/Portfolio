# Portfolio de Noa Ribote

Développeur web full-stack et étudiant à Lyon, je présente ici ma recherche d’alternance, les projets que j’ai réalisés et les compétences que j’y ai mises en pratique.

[Voir le portfolio](https://noaribote.fr/) · [Lire la veille informatique](https://noaribote.fr/?display=blog) · [GitHub](https://github.com/noaribote/Portfolio) · [Me contacter](mailto:noaribotemoral@gmail.com)

## Découvrir le site

- **Projets** — [Noa_chid’s XMB](https://www.noachidxmb.xyz/) ouvre la sélection, suivi de huit autres réalisations. La galerie affiche d’abord quatre projets. « Voir tous les projets » en révèle deux de plus, puis les suivants apparaissent par deux au défilement.
- **Parcours** — La chronologie permet de filtrer les expériences web, les formations et certifications, ou les autres expériences. Les exemples de compétences renvoient aux dépôts correspondants.
- **Centres d’intérêt** — La sélection musicale s’écoute dans des lecteurs Spotify et les affiches de films et séries défilent dans un carrousel.
- **Veille informatique** — Le blog regroupe des articles du Journal du Hacker et de Developpez.com, avec un lien vers chaque publication originale.
- **Halloween** — Le 31 octobre, selon la date du serveur PHP, l’accueil charge une animation 3D avec Three.js et le modèle `RunningZombie3D.fbx`.

## Démarrage local

PHP 8 avec son interface en ligne de commande suffit pour lancer le site. Les données sont des tableaux PHP. Il n’y a ni base de données à initialiser, ni dépendances Composer ou npm à installer. Python 3 sert uniquement à [actualiser la veille](#veille-rss).

Depuis la racine du dépôt, lancez le serveur de développement.

```sh
php -S 127.0.0.1:18765 -t portfolio
```

Sous Windows avec XAMPP, si `php` est absent du `PATH`, remplacez-le par `C:\xampp\php\php.exe` dans les commandes.

| Page | Adresse locale |
| --- | --- |
| Accueil | [127.0.0.1:18765](http://127.0.0.1:18765/) |
| Veille informatique | [/?display=blog](http://127.0.0.1:18765/?display=blog) |
| Mentions légales | [/?display=mentions](http://127.0.0.1:18765/?display=mentions) |

Le serveur intégré de PHP ignore `.htaccess`. Les redirections HTTPS et les pages d’erreur Apache se vérifient sur un serveur Apache.

## Organisation du code

Le site suit une architecture MVC. [portfolio/index.php](portfolio/index.php) charge la configuration, enregistre l’autoloader des classes `App` et transmet la requête au [routeur](app/Core/Router.php). Les chemins `/`, `/index` et `/index.php` utilisent le même contrôleur. Le paramètre `display` sélectionne la vue.

| Emplacement | Rôle |
| --- | --- |
| [config/config.php](config/config.php) | Chemins absolus de l’application, des vues, des données et de la racine web |
| [app/Core/](app/Core/) | Routage, rendu et chargement des jeux de données par `DataStore` |
| [app/Controllers/](app/Controllers/) | Pages HTML avec `HomeController` et réponses JSON avec `GitHubController` |
| [app/Models/](app/Models/) | Préparation du portfolio, lecture de la veille et requêtes GitHub |
| [app/Views/](app/Views/) | Gabarit commun `layout.php`, pages et sections réutilisables dans `partials/` |
| [data/](data/) | Contenus PHP et cache de la veille dans `cache/` |
| [scripts/](scripts/) | Lancement de la collecte RSS et traitement des articles |
| [portfolio/](portfolio/) | Racine web, images, modèle 3D, téléchargements, pages d’erreur, `robots.txt` et `sitemap.xml` |
| [portfolio/css/](portfolio/css/) | Styles communs et composants. Le gabarit ajoute la date de modification à chaque URL CSS |
| [portfolio/js/](portfolio/js/) | Modules JavaScript chargés par `app.js` pour la navigation, le carrousel, les filtres, les projets et le lecteur de README |

## Mettre à jour le contenu

| Contenu | Fichier et champs |
| --- | --- |
| Présentation et méta-description | [description.php](app/Views/partials/description.php) contient le texte brut partagé |
| Disponibilité, rythme d’alternance et coordonnées | [home/index.php](app/Views/home/index.php) |
| CV et dimensions des lecteurs Spotify | [settings.php](data/settings.php) — `pdfCV`, `SpotifyWidth`, `SpotifyHeight` |
| Projets | [projects.php](data/projects.php) — `featuredProject` et `Projects` |
| Parcours | [experience.php](data/experience.php) — `jobs`, `examens` et `autreJobs` |
| Compétences et langues | [skills.php](data/skills.php) — `skillExamples`, `SkillsDomainesTechniques` et `languages`. Seuls les noms des compétences techniques sont affichés |
| Musique et classement des films et séries | [media.php](data/media.php) — `SpotifyMusics` et `Movies`. Les affiches suivent l’ordre du tableau |

### Publier le CV

1. Renseignez la date du fichier dans `data/settings.php` au format `JJ-MM-AA`.
2. Déposez le PDF dans `portfolio/downloads/` en respectant exactement le nom attendu, y compris les deux tirets après `RIBOTE`. **Les PDF sont ignorés par Git** et doivent être transférés séparément lors du déploiement.
3. Vérifiez le lien « Consulter mon CV » sur l’accueil et ouvrez directement le PDF.

Pour `pdfCV = 01-12-26`, le fichier attendu est `portfolio/downloads/RIBOTE--MORAL_Noa_CV_01-12-26.pdf`. Son [URL publique](https://noaribote.fr/downloads/RIBOTE--MORAL_Noa_CV_01-12-26.pdf) commence par `/downloads/`.

[Portfolio.php](app/Models/Portfolio.php) vérifie la présence du fichier avec `is_file()` sous `PUBLIC_PATH`. Si le test échoue, le bouton ouvre [la version HTML](portfolio/downloads/views/html/cv-developpeur.html). Si l’URL directe du PDF fonctionne mais que le bouton ouvre le HTML, comparez la racine web d’Apache avec `PUBLIC_PATH`, puis vérifiez la date déployée et la casse du nom de fichier.

### Ajouter un projet

Dans `Projects`, choisissez une clé unique. Elle sert d’identifiant HTML et de référence dans `skillExamples`. Conservez les clés déjà utilisées par le parcours et les compétences.

- Renseignez `name`, `type`, `year`, `repo` et `intro`. Le champ `repo` désigne le dépôt sous le compte GitHub `noaribote`.
- Placez la capture dans `portfolio/assets/images/projects/` et indiquez son nom avec extension dans `image`. Un clic sur la capture ouvre le dépôt.
- Complétez `stack` et `details` pour « Fiche projet ». Le champ facultatif `site` active « Visiter le site ».

PHP affiche d’abord `intro`. Le navigateur interroge ensuite l’API GitHub par pages de 100 dépôts et remplace chaque introduction si une description existe. En cas d’indisponibilité ou de limite de requêtes, les textes locaux restent visibles.

Le lien « Informations » cible `README.md` à la racine de la branche `main`. Avec JavaScript, le lecteur télécharge le Markdown depuis `raw.githubusercontent.com` et l’affiche dans une boîte de dialogue avec Marked, chargé depuis jsDelivr. Un lien permet aussi de consulter le fichier sur GitHub.

### Illustrer les statistiques XMB

Les chiffres sous la capture principale viennent de `featuredProject.facts`. La section détaillée utilise `featuredProject.stats` et les captures suivantes.

| Indicateur | Dossier des captures |
| --- | --- |
| Visites mensuelles | `portfolio/assets/images/projects/xmb-stats/visites/` |
| Membres actifs | `portfolio/assets/images/projects/xmb-stats/membres/` |

Déposez des captures anonymisées au format PNG, JPEG ou WebP. Elles sont publiques. PHP vérifie le format et les dimensions de chaque fichier. Un indicateur apparaît dès qu’il possède une image valide. Sans capture valide, la section et le lien « Voir les statistiques » disparaissent.

Saisissez les chiffres et les libellés dans `value` et `label`. Les champs facultatifs `period`, `source` et `definition` précisent leur contexte. Les valeurs sont mises à jour manuellement.

## Veille RSS

À l’ouverture de `/?display=blog`, [NewsFeed.php](app/Models/NewsFeed.php) lit `data/cache/news.json`. Si le cache manque ou date de plus de huit heures, PHP tente de lancer le script d’actualisation, puis relit le cache. Cette requête peut donc prendre plus de temps.

Pour initialiser le cache ou vérifier son actualisation depuis la racine du dépôt, lancez la commande suivante.

```sh
php scripts/refresh_news.php
```

- [refresh_news.php](scripts/refresh_news.php) fonctionne en ligne de commande, vérifie l’âge du cache et utilise `news-refresh.lock` pour éviter deux collectes simultanées. La commande respecte le délai de huit heures.
- [news_feed.py](scripts/news_feed.py) utilise la bibliothèque standard de Python 3. Il filtre les articles des 30 derniers jours par mots-clés, élimine les doublons par URL et conserve jusqu’à 60 articles, du plus récent au plus ancien. Si la collecte ne renvoie aucun article, il reprend les articles en cache.
- Le processus de collecte doit pouvoir écrire dans `data/cache/`, accéder aux deux flux et exécuter Python via `exec()`. Le script cherche `python` sous Windows et `python3` ailleurs. La variable d’environnement `PYTHON_BINARY` permet de préciser le chemin de l’exécutable.

Si PHP côté web ne dispose pas de `exec()` ou si `PHP_BINARY` ne désigne pas PHP CLI, planifiez la commande avec cron. Par exemple, cette tâche vérifie le cache chaque heure. Adaptez les deux chemins au serveur.

```cron
0 * * * * /usr/bin/php /chemin/du/depot/scripts/refresh_news.php
```

## API GitHub

La route PHP permet de consulter un dépôt individuel. La galerie effectue ses propres requêtes depuis le navigateur.

```http
GET /api/github/repositories/Portfolio?username=noaribote
```

Remplacez `Portfolio` par le nom du dépôt. Le paramètre facultatif `username` vaut `noaribote` par défaut. [GitHubApi.php](app/Models/GitHubApi.php) utilise `file_get_contents()` en HTTPS avec un délai de cinq secondes. PHP doit autoriser les URL distantes via `allow_url_fopen`. La variable d’environnement facultative `GITHUB_TOKEN` est utilisée côté serveur uniquement.

| Statut | Réponse JSON |
| --- | --- |
| `200` | `full_name`, `description` et `html_url` |
| `400` | Paramètre rejeté par le contrôleur |
| `502` | Impossible de récupérer les informations du dépôt |

Le routeur accepte uniquement les requêtes `GET`. Il redirige les autres méthodes vers `/error/405.html` et les chemins inconnus vers `/error/404.html` avec le statut `302`.

## Déploiement Apache

1. Conservez `app/`, `config/`, `data/`, `scripts/` et `portfolio/` au même niveau. Configurez le `DocumentRoot` du domaine sur **le seul dossier `portfolio/`**. Dans [config.php](config/config.php), `PUBLIC_PATH` doit désigner ce même dossier. Les liens du site partent de la racine du domaine.
2. Activez PHP, HTTPS et `mod_rewrite`. Autorisez les directives du [fichier .htaccess](portfolio/.htaccess). Il redirige le trafic HTTP vers HTTPS, configure les pages d’erreur et transmet à `index.php` les requêtes qui ne correspondent à aucun fichier ou dossier existant.
3. Transférez le CV et vérifiez les droits d’écriture du cache RSS. Préservez le cache du serveur lors des mises à jour si sa version est plus récente que celle du dépôt.
4. Testez l’accueil, le lien du CV, la veille et les mentions légales. Vérifiez aussi le chargement de `/css/base.css` et de `/js/app.js`. Les icônes Font Awesome, Spotify, GitHub, Marked et Three.js nécessitent un accès réseau depuis le navigateur.

## Auteur et licence

**Noa RIBOTE--MORAL** · [Portfolio](https://noaribote.fr/) · [GitHub](https://github.com/noaribote) · [LinkedIn](https://www.linkedin.com/in/ribote-noa)

La [licence](LICENSE) autorise la lecture et la redistribution du code original intact, avec conservation du copyright et de la licence, attribution claire et lien vers le dépôt d’origine. Toute modification, adaptation ou distribution d’une version modifiée exige l’autorisation écrite préalable de l’auteur.
