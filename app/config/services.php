<?php

/**
 * Services : Tracy (débogage), base SQLite (SimplePdo), vues PHP, injection (Dice).
 *
 * Variables fournies par bootstrap.php :
 *   @var \flight\Engine<object> $app
 *   @var \App\Utils\Config      $config
 *   @var string                 $projectRoot
 *   @var string                 $ds
 *   @var string                 $nonce
 *
 * Runway (php runway ...) charge aussi ce fichier sans $app : on s'arrête alors ici.
 */

use App\Utils\Config;
use App\Utils\DatabaseFactory;
use Dice\Dice;
use flight\database\SimplePdo;
use flight\Engine;
use Tracy\Debugger;

if (!isset($app) || !($app instanceof Engine) || !($config instanceof Config)) {
    return;
}

// ---------------------------------------------------------------------------
// Tracy (affichage des erreurs en développement)
// ---------------------------------------------------------------------------
$logDir = $projectRoot . $ds . 'app' . $ds . 'log';
if (!is_dir($logDir)) {
    mkdir($logDir, 0775, true);
}

Debugger::enable($config->isDebug() ? Debugger::Development : Debugger::Production);
Debugger::$logDirectory = $logDir;
Debugger::$strictMode = true;

// ---------------------------------------------------------------------------
// Base de données SQLite (SimplePdo)
// ---------------------------------------------------------------------------
$db = null;
if (DatabaseFactory::isEnabled($config)) {
    $db = DatabaseFactory::create($config);
    $app->map('db', function () use ($db) {
        return $db;
    });
}

// ---------------------------------------------------------------------------
// Vues PHP (moteur intégré à Flight) — variables disponibles dans toutes les vues
// ---------------------------------------------------------------------------
$app->view()->set('base_url', $config->baseUrl());
$app->view()->set('csp_nonce', $nonce);

// ---------------------------------------------------------------------------
// Page 404 : remplace le texte brut en anglais de Flight par une page
// dans la mise en page de l'application, en gardant le code 404.
// Utilisée pour une adresse inexistante et par $this->app->notFound() dans les contrôleurs.
// On n'appelle pas send() : Flight envoie la réponse lui-même à la fin de la requête.
// (Dans un contrôleur, un send() trop tôt ferait perdre la page et donnerait une page blanche.)
// ---------------------------------------------------------------------------
$app->map('notFound', function () use ($app) {
    $contenu = $app->view()->fetch('404');
    $page = $app->view()->fetch('layout', ['title' => 'Page introuvable', 'content' => $contenu]);

    $app->response()->clearBody()->status(404)->write($page);
});

// ---------------------------------------------------------------------------
// Page 403 : accès refusé, dans la mise en page de l'application.
// Ici on garde halt() : il envoie la page avec le code 403 PUIS arrête la requête,
// pour que la page protégée ne s'exécute jamais.
// Utilisée par RoleMiddleware et CommandeController : $this->app->accesRefuse('raison');
// ---------------------------------------------------------------------------
$app->map('accesRefuse', function (string $message) use ($app) {
    $contenu = $app->view()->fetch('403', ['message' => $message]);
    $page = $app->view()->fetch('layout', ['title' => 'Accès refusé', 'content' => $contenu]);

    $app->halt(403, $page);
});

// ---------------------------------------------------------------------------
// Injection de dépendances (Dice) pour les contrôleurs
// ---------------------------------------------------------------------------
$substitutions = [
    Engine::class => $app,
    Config::class => $config,
];
if ($db instanceof SimplePdo) {
    $substitutions[SimplePdo::class] = $db;
}

$container = (new Dice())->addRule('*', ['substitutions' => $substitutions]);

$app->registerContainerHandler(function ($class, $params) use ($container) {
    return $container->create($class, $params);
});
