# Portfolio de Noa Ribote

## Structure

- `public/` est la racine web : point d’entrée PHP, CSS, modules JavaScript, images, modèle 3D et téléchargements.
- `app/Core/` contient le routeur, le contrôleur de rendu et le chargement des données.
- `app/Controllers/` traite les routes et les requêtes.
- `app/Models/` charge et prépare les données, et contient l’accès à l’API GitHub.
- `app/Views/` contient le layout commun et le HTML rendu côté serveur.
- `data/` contient les jeux de données PHP. Chaque fichier retourne un tableau ; les modèles les lisent en lecture seule.
- `config/config.php` définit les chemins du projet hors de la racine web.

Aucune base SQL n’est utilisée. Pour modifier le contenu du portfolio, éditez le tableau retourné dans le fichier correspondant sous `data/` en conservant ses clés et son format.

## Requête

Apache sert `public/`. Les requêtes non statiques passent par `public/index.php`, qui charge l’autoloader maison puis le routeur. Le contrôleur demande les données aux modèles, puis rend la vue. La page des mentions reste accessible par `/index?display=mentions`.

L’API de dépôt GitHub est disponible en `GET /api/github/repositories/{nom}?username={propriétaire}`. `GITHUB_TOKEN` peut être défini dans l’environnement serveur pour augmenter les limites de l’API ; aucun jeton n’est stocké dans le dépôt.

Pour le développement local, depuis la racine du dépôt :

```sh
php -S localhost:8000 -t public
```

## Ajouter une fonctionnalité

1. Ajouter ou modifier son jeu de données dans `data/` si nécessaire.
2. Lire et valider les données dans un modèle sous `app/Models/`.
3. Ajouter une action et sa route dans `app/Controllers/` et `app/Core/Router.php`.
4. Créer les vues dans `app/Views/` et échapper les valeurs avec `htmlspecialchars`.
5. Ajouter les modules client sous `public/js/` si une interaction le demande ; garder les appels réseau dans les modèles JavaScript, le DOM dans les vues et les événements dans les contrôleurs.
6. Ajouter les styles sous `public/css/components/` et vérifier les chemins depuis la racine `public/`.
