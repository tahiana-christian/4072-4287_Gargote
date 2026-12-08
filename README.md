# 4072-4287_Gargote
Projet binome Gargote

Basé sur le squelette officiel `flightphp/skeleton`

Prérequis : PHP 8.2+ avec `pdo_sqlite`, Composer.

## Démarrer

Si le projet est récupéré depuis un dépôt Git, commencer par le cloner :

```bash
git clone <url-du-depot>
cd <dossier-du-projet>
```

Puis :

```bash
composer install       # seulement si le dossier vendor/ est absent
php runway migrate     # crée database.sqlite et la table posts
composer start         # http://localhost:8000
```

Pages d'exemple : `/`, `/posts`, `/posts/1`, `/api/posts`.

## Structure

```
app/
├── config/       config.php (base SQLite), routes.php, services.php, bootstrap.php
├── Controller/   contrôleurs (HomeController, PostController)
├── Model/        modèles ActiveRecord (Post)
├── Middleware/   en-têtes de sécurité
├── Utils/        Config, Env, DatabaseFactory
├── commands/     commande « php runway migrate »
├── views/        vues PHP (layout.php + pages)
└── log/
migrations/       fichiers .sql exécutés par « php runway migrate »
public/           index.php (point d'entrée web)
.env              réglages (DB_SQLITE_PATH pour changer le fichier SQLite)
```

## Ajouter une page

1. Route dans `app/config/routes.php` :
   `$router->get('/hello', [HelloController::class, 'index']);`
2. Contrôleur dans `app/Controller/` :
   ```php
   $this->app->render('hello', ['nom' => 'Monde'], 'content'); // la vue
   $this->app->render('layout', ['title' => 'Hello']);         // la mise en page
   ```
3. Vue `app/views/hello.php` :
   `<h1>Bonjour <?= htmlspecialchars($nom) ?></h1>`

## Ajouter une table

1. Fichier `migrations/AAAAMMJJHHMMSS_nom.sql` avec le `CREATE TABLE`.
2. `php runway migrate`
3. Modèle dans `app/Model/` sur le modèle de `Post.php`.

Documentation : https://docs.flightphp.com
