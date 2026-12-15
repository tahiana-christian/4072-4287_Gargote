<?php

/**
 * Application routes.
 *
 * @var \flight\net\Router $router
 * @var \flight\Engine<object> $app
 * @var \App\Utils\Config $config
 */

use App\Controller\AuthController;
use App\Controller\ClientController;
use App\Controller\CommandeController;
use App\Controller\HomeController;
use App\Controller\PlatController;
use App\Controller\TableauDeBordController;
use App\Middleware\RoleMiddleware;
use App\Middleware\SecurityHeadersMiddleware;
use App\Utils\DatabaseFactory;
use flight\net\Router;

$visiteur = new RoleMiddleware($app, ['Visiteur']);
$connecte = new RoleMiddleware($app, ['Utilisateur', 'Gestionnaire', 'Administrateur']);
$gestionnaire = new RoleMiddleware($app, ['Gestionnaire', 'Administrateur']);
$administrateur = new RoleMiddleware($app, ['Administrateur']);

$router->group('', function (Router $router) use ($config, $visiteur, $connecte, $gestionnaire, $administrateur) {
    $router->get('/', [HomeController::class, 'index']);

    // Ces pages ont besoin de la base de données.
    if (DatabaseFactory::isEnabled($config)) {
        $router->group('', function (Router $router) {
            $router->get('/inscription', [AuthController::class, 'afficherInscription']);
            $router->post('/inscription', [AuthController::class, 'inscrire']);
            $router->get('/connexion', [AuthController::class, 'afficherConnexion']);
            $router->post('/connexion', [AuthController::class, 'connecter']);
        }, [$visiteur]);

        $router->group('', function (Router $router) {
            $router->get('/deconnexion', [AuthController::class, 'deconnecter']);
            $router->get('/plats', [PlatController::class, 'index']);
            $router->get('/plats/filtre', [PlatController::class, 'lister']);

            $router->get('/commandes', [CommandeController::class, 'index']);
            $router->get('/profil', [AuthController::class, 'profil']);
            $router->post('/profil', [AuthController::class, 'modifierProfil']);
            $router->post('/profil/verifier-mot-de-passe', [AuthController::class, 'verifierMotDePasseActuel']);
            $router->get('/commandes/nouvelle', [CommandeController::class, 'afficherCreation']);
            $router->post('/commandes', [CommandeController::class, 'creer']);
            $router->get('/commandes/@id:[0-9]+', [CommandeController::class, 'afficherDetail']);
            $router->post('/commandes/@id:[0-9]+/lignes', [CommandeController::class, 'ajouterLigne']);
            $router->post('/commandes/@id:[0-9]+/lignes/@idLigne:[0-9]+/modifier', [CommandeController::class, 'modifierLigne']);
            $router->post('/commandes/@id:[0-9]+/lignes/@idLigne:[0-9]+/supprimer', [CommandeController::class, 'supprimerLigne']);
            $router->post('/commandes/@id:[0-9]+/valider', [CommandeController::class, 'valider']);
            $router->post('/commandes/@id:[0-9]+/livrer', [CommandeController::class, 'livrer']);
        }, [$connecte]);

        $router->group('', function (Router $router) {
            $router->get('/tableau-de-bord', [TableauDeBordController::class, 'index']);

            $router->get('/clients', [ClientController::class, 'index']);
            $router->post('/clients', [ClientController::class, 'inscrire']);
            
            $router->get('/clients/@id:[0-9]+', [ClientController::class, 'afficherDetail']);
            $router->get('/clients/@id:[0-9]+/modifier', [ClientController::class, 'afficherModification']);
            $router->post('/clients/@id:[0-9]+/modifier', [ClientController::class, 'modifier']);
            $router->get('/inscription/client', [ClientController::class, 'afficherInscription']);

            $router->get('/commandes/@id:[0-9]+/annuler', [CommandeController::class, 'confirmerAnnulation']);
            $router->post('/commandes/@id:[0-9]+/annuler', [CommandeController::class, 'annuler']);

            $router->post('/plats', [PlatController::class, 'ajouter']);
            $router->get('/plat/modif/@id:[0-9]+', [PlatController::class, 'afficherModification']);
            $router->get('/ajout/plat', [PlatController::class, 'afficherAjout']);
        }, [$gestionnaire]);

        $router->group('', function (Router $router) {
            $router->get('/clients/@id:[0-9]+/supprimer', [ClientController::class, 'confirmerSuppression']);
            $router->post('/clients/@id:[0-9]+/supprimer', [ClientController::class, 'supprimer']);

            $router->get('/clients/supprimes', [ClientController::class, 'indexSupprimes']);
            $router->get('/clients/@id:[0-9]+/supprimer-definitivement', [ClientController::class, 'confirmerSuppressionDefinitive']);
            $router->post('/clients/@id:[0-9]+/supprimer-definitivement', [ClientController::class, 'supprimerDefinitivement']);
        }, [$administrateur]);
    }
}, [SecurityHeadersMiddleware::class]);
