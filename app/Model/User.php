<?php

declare(strict_types=1);

namespace App\Model;

use flight\database\SimplePdo;

class User
{
    /** @var SimplePdo */
    private $db;

    public function __construct(SimplePdo $db)
    {
        $this->db = $db;
    }

    /**
     * $idIgnore : utilisateur à ne pas compter (soi-même, quand on modifie son profil).
     * 0 = personne à ignorer (inscription).
     */
    public function loginExiste(string $login, int $idIgnore = 0): bool
    {
        return $this->db->fetchField('SELECT COUNT(*) FROM user WHERE login = ? AND id <> ?', [$login, $idIgnore]) > 0;
    }

    public function emailExiste(string $email, int $idIgnore = 0): bool
    {
        return $this->db->fetchField('SELECT COUNT(*) FROM user WHERE email = ? AND id <> ?', [$email, $idIgnore]) > 0;
    }

    public function idRole(string $nomRole): ?int
    {
        $id = $this->db->fetchField('SELECT id FROM role WHERE nom_role = ?', [$nomRole]);

        return $id === false ? null : (int) $id;
    }

    public function creer(string $login, string $email, string $motDePasse, int $idRole): void
    {
        $this->db->runQuery(
            'INSERT INTO user (login, password, email, id_role) VALUES (?, ?, ?, ?)',
            [$login, password_hash($motDePasse, PASSWORD_DEFAULT), $email, $idRole]
        );
    }

    public function trouverParLogin(string $login): ?array
    {
        $user = $this->db->fetchRow(
            'SELECT u.id, u.login, u.password, u.email, u.id_role, r.nom_role
             FROM user u JOIN role r ON r.id = u.id_role
             WHERE u.login = ?',
            [$login]
        );

        return $user === null ? null : $user->getData();
    }

    // ===== DÉBUT : PROFIL =====

    /** Hash du mot de passe de l'utilisateur, ou null s'il n'existe plus. */
    public function motDePasseHache(int $id): ?string
    {
        $hash = $this->db->fetchField('SELECT password FROM user WHERE id = ?', [$id]);

        return $hash === false ? null : (string) $hash;
    }

    /** Seuls le login et l'e-mail changent : le rôle n'est jamais modifié ici. */
    public function modifierInformations(int $id, string $login, string $email): void
    {
        $this->db->runQuery('UPDATE user SET login = ?, email = ? WHERE id = ?', [$login, $email, $id]);
    }

    public function modifierMotDePasse(int $id, string $nouveauMotDePasse): void
    {
        $this->db->runQuery(
            'UPDATE user SET password = ? WHERE id = ?',
            [password_hash($nouveauMotDePasse, PASSWORD_DEFAULT), $id]
        );
    }

    /**
     * Enregistre le formulaire du profil : login et e-mail, et le mot de passe s'il est fourni.
     * Une transaction : soit tout est enregistré, soit rien.
     */
    public function enregistrerProfil(int $id, string $login, string $email, ?string $nouveauMotDePasse): void
    {
        $this->db->transaction(function () use ($id, $login, $email, $nouveauMotDePasse) {
            $this->modifierInformations($id, $login, $email);

            if ($nouveauMotDePasse !== null) {
                $this->modifierMotDePasse($id, $nouveauMotDePasse);
            }
        });
    }

    // ===== FIN : PROFIL =====
}