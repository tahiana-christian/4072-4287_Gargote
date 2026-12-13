<?php

declare(strict_types=1);

namespace App\Model;

use flight\database\SimplePdo;

class Plat
{
    /** @var SimplePdo */
    private $db;

    public function __construct(SimplePdo $db)
    {
        $this->db = $db;
    }

    // ===== DÉBUT : REQUÊTE AVEC PAGINATION =====

    public function compter(): int
    {
        return (int) $this->db->fetchField('SELECT COUNT(*) FROM plat');
    }

    /**
     * @return array<int,mixed>
     */
    public function listerPage(int $limite, int $offset): array
    {
        return $this->db->fetchAll(
            'SELECT plat.id, plat.nom_plat, plat.prix, categorie.nom_categorie
             FROM plat
             JOIN categorie ON categorie.id = plat.id_categorie
             ORDER BY plat.nom_plat
             LIMIT ? OFFSET ?',
            [$limite, $offset]
        );
    }

    // ===== FIN : REQUÊTE AVEC PAGINATION =====

    public function listerCategorie(): array
    {
        return $this->db->fetchAll(
            'SELECT id, nom_categorie FROM categorie'
        );
    }

    public function categorieExiste(int $id): bool
    {
        return (int) $this->db->fetchField('SELECT COUNT(*) FROM categorie WHERE id = ?', [$id]) > 0;
    }

    public function creer(string $nom_plat, float $prix, int $id_categorie): void
    {
        $this->db->runQuery(
            'INSERT INTO plat (nom_plat, prix, id_categorie) VALUES (?, ?, ?)',
            [$nom_plat, $prix, $id_categorie]
        );
    }

    public function listerTous(): array
    {
        return $this->db->fetchAll('SELECT id, nom_plat, prix FROM plat ORDER BY nom_plat');
    }

    public function existe(int $id): bool
    {
        return (int) $this->db->fetchField('SELECT COUNT(*) FROM plat WHERE id = ?', [$id]) > 0;
    }
}