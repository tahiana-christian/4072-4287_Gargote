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
composer start         # http://localhost:8000
```

Créer la base `database.sqlite` à partir des scripts `database/schema.sql` et `database/seed.sql` (PowerShell, depuis la racine du projet) :

```powershell
php -r '$p = new PDO(''sqlite:database.sqlite''); $p->exec(file_get_contents(''database/schema.sql'')); $p->exec(file_get_contents(''database/seed.sql''));'
```

Pages : `/`, `/connexion`, `/inscription`, `/clients`, `/plats`, `/commandes`, `/profil` (tout compte connecté), `/ajout/plat`, `/clients/supprimes` (administrateur), `/tableau-de-bord` (gestionnaire et administrateur).

| Login | Mot de passe | Rôle |
|---|---|---|
| `Admin` | `Admin` | Administrateur |
| `Gestionnaire` | `gestionnaire` | Gestionnaire |
| `Serveur1` | `Serveur1` | Utilisateur (propriétaire de la commande n° 1) |
| `Serveur2` | `Serveur2` | Utilisateur (propriétaire de la commande n° 2) |

## Structure

```
app/
├── config/       config.php (base SQLite), routes.php, services.php, bootstrap.php
├── Controller/   contrôleurs (HomeController, AuthController, ClientController, PlatController)
├── Model/        modèles (User, Client, Plat)
├── Middleware/   en-têtes de sécurité
├── Utils/        Config, Env, DatabaseFactory
├── commands/     commande « php runway migrate »
├── views/        vues PHP (layout.php + pages)
└── log/
public/           index.php (point d'entrée web), assets/css/styles.css (tout le style), assets/js/app.js (tout le JavaScript)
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

1. Ajouter le `CREATE TABLE` dans `database/schema.sql` (et son `DROP TABLE IF EXISTS` en haut du fichier).
2. Ajouter des données de démonstration dans `database/seed.sql`.
3. Recréer la base avec la commande de la section « Démarrer ».
4. Modèle dans `app/Model/` sur le modèle de `Plat.php`.

Documentation : https://docs.flightphp.com
