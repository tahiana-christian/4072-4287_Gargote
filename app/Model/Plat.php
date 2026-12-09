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
}