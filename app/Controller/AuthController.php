<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\User;
use flight\database\SimplePdo;
use flight\Engine;
use RuntimeException;
use Throwable;
use Tracy\Debugger;

class AuthController
{
    /** @var Engine<object> */
    private $app;

    /** @var SimplePdo */
    private $db;

    /**
     * @param Engine<object> $app
     */
    public function __construct(Engine $app, SimplePdo $db)
    {
        $this->app = $app;
        $this->db = $db;
    }

    public function afficherInscription(): void
    {
        $this->afficherFormulaire([], ['login' => '', 'email' => '']);
    }

    public function inscrire(): void
    {
        $data = $this->app->request()->data;
        $saisie = [
            'login' => trim((string) $data->login),
            'email' => trim((string) $data->email),
        ];
        $motDePasse = (string) $data->password;
        $confirmation = (string) $data->password_confirmation;

        $user = new User($this->db);
        $erreurs = [];

        if ($saisie['login'] === '') {
            $erreurs['login'] = 'Le login est obligatoire.';
        } elseif (mb_strlen($saisie['login']) < 3 || mb_strlen($saisie['login']) > 30) {
            $erreurs['login'] = 'Le login doit contenir entre 3 et 30 caractères.';
        } elseif ($user->loginExiste($saisie['login'])) {
            $erreurs['login'] = 'Ce login est déjà utilisé.';
        }

        if ($saisie['email'] === '') {
            $erreurs['email'] = "L'e-mail est obligatoire.";
        } elseif (!preg_match('/^[^@\s]+@[a-z0-9.-]+\.[a-z]{2,}$/i', $saisie['email'])
            || filter_var($saisie['email'], FILTER_VALIDATE_EMAIL) === false) {
            $erreurs['email'] = "L'e-mail doit avoir la forme nom@domaine.com.";
        } elseif ($user->emailExiste($saisie['email'])) {
            $erreurs['email'] = 'Cet e-mail est déjà utilisé.';
        }

        if (mb_strlen($motDePasse) < 8) {
            $erreurs['password'] = 'Le mot de passe doit contenir au moins 8 caractères.';
        } elseif ($motDePasse !== $confirmation) {
            $erreurs['password_confirmation'] = 'Les deux mots de passe ne correspondent pas.';
        }

        if ($erreurs !== []) {
            $this->afficherFormulaire($erreurs, $saisie);
            return;
        }

        try {
            $idRole = $user->idRole('Utilisateur');
            if ($idRole === null) {
                throw new RuntimeException('Rôle Utilisateur introuvable');
            }
            $user->creer($saisie['login'], $saisie['email'], $motDePasse, $idRole);
        } catch (Throwable $e) {
            Debugger::log($e);
            $this->afficherFormulaire(['general' => "L'inscription n'a pas pu aboutir. Réessayez plus tard."], $saisie);
            return;
        }

        $this->app->redirect('/inscription?succes=1');
    }

    /**
     * @param array<string,string> $erreurs
     * @param array<string,string> $saisie
     */
    private function afficherFormulaire(array $erreurs, array $saisie): void
    {
        $this->app->render('auth/inscription', [
            'erreurs' => $erreurs,
            'saisie' => $saisie,
            'succes' => $this->app->request()->query->succes === '1',
        ], 'content');
        $this->app->render('layout', ['title' => 'Inscription']);
    }

    public function afficherConnexion(): void
    {
        $this->app->render('auth/connexion', [
            'erreur' => null,
            'login' => '',
        ], 'content');

        $this->app->render('layout', ['title' => 'Connexion']);
    }

    public function connecter(): void
    {
        $data = $this->app->request()->data;

        $login = trim((string) $data->login);
        $motDePasse = (string) $data->password;

        $erreur = null;

        if ($login === '') {
            $erreur = 'Le login est obligatoire.';
        } elseif ($motDePasse === '') {
            $erreur = 'Le mot de passe est obligatoire.';
        }

        if ($erreur !== null) {
            $this->app->render('auth/connexion', [
                'erreur' => $erreur,
                'login' => $login,
            ], 'content');

            $this->app->render('layout', ['title' => 'Connexion']);
            return;
        }

        $userModel = new User($this->db);
        $user = $userModel->trouverParLogin($login);

        if ($user === null || !password_verify($motDePasse, $user['password'])) {
            $this->app->render('auth/connexion', [
                'erreur' => 'Login ou mot de passe incorrect.',
                'login' => $login,
            ], 'content');

            $this->app->render('layout', ['title' => 'Connexion']);
            return;
        }

        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => $user['id'],
            'login' => $user['login'],
            'email' => $user['email'],
            'id_role' => $user['id_role'],
            'role' => $user['nom_role'],
        ];

        $this->app->redirect('/');
    }

    public function deconnecter(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        $this->app->redirect('/connexion');
    }

    public function profil(): void
    {
        if (empty($_SESSION['user'])) {
            $this->app->redirect('/connexion');
            return;
        }

        $this->app->render('auth/profil', [
            'utilisateur' => $_SESSION['user'],
        ], 'content');

        $this->app->render('layout', [
            'title' => 'Mon profil',
        ]);
    }
}