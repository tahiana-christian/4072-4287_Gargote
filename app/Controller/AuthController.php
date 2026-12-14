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
    /** Nombre de mots de passe faux acceptés par la vérification en direct du profil. */
    private const ERREURS_MOT_DE_PASSE_MAX = 10;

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

        $erreurLogin = $this->erreurLogin($user, $saisie['login']);
        if ($erreurLogin !== null) {
            $erreurs['login'] = $erreurLogin;
        }

        $erreurEmail = $this->erreurEmail($user, $saisie['email']);
        if ($erreurEmail !== null) {
            $erreurs['email'] = $erreurEmail;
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
     * Règles du login, communes à l'inscription et au profil.
     * $idIgnore : utilisateur à ne pas compter dans la vérification « déjà utilisé » (soi-même).
     */
    private function erreurLogin(User $user, string $login, int $idIgnore = 0): ?string
    {
        if ($login === '') {
            return 'Le login est obligatoire.';
        }
        if (mb_strlen($login) < 3 || mb_strlen($login) > 30) {
            return 'Le login doit contenir entre 3 et 30 caractères.';
        }
        if ($user->loginExiste($login, $idIgnore)) {
            return 'Ce login est déjà utilisé.';
        }

        return null;
    }

    /** Règles de l'e-mail, communes à l'inscription et au profil. */
    private function erreurEmail(User $user, string $email, int $idIgnore = 0): ?string
    {
        if ($email === '') {
            return "L'e-mail est obligatoire.";
        }
        if (!preg_match('/^[^@\s]+@[a-z0-9.-]+\.[a-z]{2,}$/i', $email)
            || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return "L'e-mail doit avoir la forme nom@domaine.com.";
        }
        if ($user->emailExiste($email, $idIgnore)) {
            return 'Cet e-mail est déjà utilisé.';
        }

        return null;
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

        $this->afficherProfil([], $this->saisieActuelle());
    }

    // ===== DÉBUT : MODIFICATION DU PROFIL =====
    // L'identifiant et le rôle viennent toujours de la session, jamais du formulaire.

    public function modifierProfil(): void
    {
        $id = (int) $_SESSION['user']['id'];
        $data = $this->app->request()->data;
        $saisie = [
            'login' => trim($this->texte($data->login)),
            'email' => trim($this->texte($data->email)),
        ];
        $motDePasseActuel = $this->texte($data->password_actuel);
        $nouveau = $this->texte($data->nouveau_password);
        $confirmation = $this->texte($data->confirmation_password);

        $user = new User($this->db);
        $erreurs = [];

        $erreurLogin = $this->erreurLogin($user, $saisie['login'], $id);
        if ($erreurLogin !== null) {
            $erreurs['login'] = $erreurLogin;
        }

        $erreurEmail = $this->erreurEmail($user, $saisie['email'], $id);
        if ($erreurEmail !== null) {
            $erreurs['email'] = $erreurEmail;
        }

        // Le mot de passe actuel est demandé pour changer d'e-mail (s'il est valide) ou de mot de passe.
        $changeEmail = $erreurEmail === null && $saisie['email'] !== $_SESSION['user']['email'];
        $changeMotDePasse = $nouveau !== '' || $confirmation !== '';

        if (($changeEmail || $changeMotDePasse) && !$this->bonMotDePasse($user, $id, $motDePasseActuel)) {
            $erreurs['password_actuel'] = $motDePasseActuel === ''
                ? "Saisissez votre mot de passe actuel pour changer d'e-mail ou de mot de passe."
                : 'Le mot de passe actuel est incorrect.';
        }

        if ($changeMotDePasse) {
            $erreurs = array_merge($erreurs, $this->erreursNouveauMotDePasse($motDePasseActuel, $nouveau, $confirmation));
        }

        if ($erreurs !== []) {
            // Les mots de passe ne sont jamais réaffichés dans la page.
            $this->afficherProfil($erreurs, $saisie);
            return;
        }

        try {
            $user->enregistrerProfil($id, $saisie['login'], $saisie['email'], $changeMotDePasse ? $nouveau : null);
        } catch (Throwable $e) {
            Debugger::log($e);
            $this->afficherProfil(['general' => "La modification n'a pas pu aboutir. Réessayez plus tard."], $saisie);
            return;
        }

        // La session doit suivre la base, sinon le menu afficherait l'ancien login.
        $_SESSION['user']['login'] = $saisie['login'];
        $_SESSION['user']['email'] = $saisie['email'];

        if ($changeMotDePasse) {
            // Nouvel identifiant de session après un changement de mot de passe.
            session_regenerate_id(true);
            $this->app->redirect('/profil?succes=mot-de-passe');
            return;
        }

        $this->app->redirect('/profil?succes=infos');
    }

    /**
     * Appelée par le script de la page profil pendant la saisie du mot de passe actuel.
     * Répond seulement { "correct": true / false } : le bloc « Changer mon mot de passe » s'affiche si c'est correct.
     * Au-delà de 10 erreurs dans la session, on ne vérifie plus, pour qu'on ne puisse pas deviner le mot de passe en boucle.
     */
    public function verifierMotDePasseActuel(): void
    {
        $erreursDejaFaites = (int) ($_SESSION['erreurs_mot_de_passe'] ?? 0);
        if ($erreursDejaFaites >= self::ERREURS_MOT_DE_PASSE_MAX) {
            $this->app->json(['correct' => false, 'bloque' => true]);
            return;
        }

        $id = (int) $_SESSION['user']['id'];
        $motDePasse = $this->texte($this->app->request()->data->password_actuel);
        $correct = $this->bonMotDePasse(new User($this->db), $id, $motDePasse);

        if ($correct) {
            unset($_SESSION['erreurs_mot_de_passe']);
        } else {
            $_SESSION['erreurs_mot_de_passe'] = $erreursDejaFaites + 1;
        }

        $this->app->json(['correct' => $correct, 'bloque' => false]);
    }

    /** @return array<string,string> Erreurs du nouveau mot de passe (vide si tout va bien). */
    private function erreursNouveauMotDePasse(string $actuel, string $nouveau, string $confirmation): array
    {
        if (mb_strlen($nouveau) < 8) {
            return ['nouveau_password' => 'Le nouveau mot de passe doit contenir au moins 8 caractères.'];
        }
        if ($nouveau === $actuel) {
            return ['nouveau_password' => "Le nouveau mot de passe doit être différent de l'actuel."];
        }
        if ($nouveau !== $confirmation) {
            return ['confirmation_password' => 'Les deux mots de passe ne correspondent pas.'];
        }

        return [];
    }

    /** Une valeur envoyée par le navigateur, ou '' si ce n'est pas du texte (ex : champ[]=… dans l'adresse). */
    private function texte(mixed $valeur): string
    {
        return is_string($valeur) ? $valeur : '';
    }

    private function bonMotDePasse(User $user, int $id, string $motDePasse): bool
    {
        $hash = $user->motDePasseHache($id);

        return $hash !== null && password_verify($motDePasse, $hash);
    }

    /** @return array<string,string> */
    private function saisieActuelle(): array
    {
        return [
            'login' => (string) $_SESSION['user']['login'],
            'email' => (string) $_SESSION['user']['email'],
        ];
    }

    /**
     * @param array<string,string> $erreurs
     * @param array<string,string> $saisie
     */
    private function afficherProfil(array $erreurs, array $saisie): void
    {
        $messages = [
            'infos' => 'Vos informations ont bien été modifiées.',
            'mot-de-passe' => 'Vos informations et votre nouveau mot de passe ont bien été enregistrés.',
        ];
        $succes = $this->texte($this->app->request()->query->succes);

        $this->app->render('auth/profil', [
            'utilisateur' => $_SESSION['user'],
            'erreurs' => $erreurs,
            'saisie' => $saisie,
            'message' => $messages[$succes] ?? null,
        ], 'content');

        $this->app->render('layout', [
            'title' => 'Mon profil',
        ]);
    }

    // ===== FIN : MODIFICATION DU PROFIL =====
}