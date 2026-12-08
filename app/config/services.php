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
