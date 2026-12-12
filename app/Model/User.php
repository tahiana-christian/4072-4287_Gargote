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

    public function loginExiste(string $login): bool
    {
        return $this->db->fetchField('SELECT COUNT(*) FROM user WHERE login = ?', [$login]) > 0;
    }

    public function emailExiste(string $email): bool
    {
        return $this->db->fetchField('SELECT COUNT(*) FROM user WHERE email = ?', [$email]) > 0;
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
}