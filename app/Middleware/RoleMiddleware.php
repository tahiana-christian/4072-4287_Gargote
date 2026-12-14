<?php

declare(strict_types=1);

namespace App\Middleware;

use flight\Engine;

/**
 * Laisse passer la requête seulement si le rôle de la personne fait partie
 * des rôles autorisés. Une personne non connectée a le rôle « Visiteur ».
 */
class RoleMiddleware
{
    /** @var Engine<object> */
    private $app;

    /** @var array<int,string> */
    private $rolesAutorises;

    public function __construct(Engine $app, array $rolesAutorises)
    {
        $this->app = $app;
        $this->rolesAutorises = $rolesAutorises;
    }

    public function before(array $params): void
    {
        $role = $this->roleActuel();

        if (in_array($role, $this->rolesAutorises, true)) {
            return;
        }

        if ($role === 'Visiteur') {
            // Pas connecté : on l'envoie vers la connexion.
            $this->app->redirect('/connexion');
            exit;
        }

        if ($this->rolesAutorises === ['Visiteur']) {
            // Déjà connecté : inutile de revoir connexion ou inscription.
            $this->app->redirect('/');
            exit;
        }

        // Connecté, mais sans le bon rôle : page 403, et la requête s'arrête (voir services.php).
        $this->app->accesRefuse("vous n'avez pas les droits pour cette page.");
    }

    private function roleActuel(): string
    {
        if (!isset($_SESSION['user']['id_role'])) {
            return 'Visiteur';
        }

        $nomRole = $this->app->db()->fetchField(
            'SELECT nom_role FROM role WHERE id = ?',
            [$_SESSION['user']['id_role']]
        );

        return $nomRole ? (string) $nomRole : 'Visiteur';
    }
}