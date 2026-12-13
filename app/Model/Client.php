<?php

declare(strict_types=1);

namespace App\Model;

use flight\database\SimplePdo;

class Client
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
        return (int) $this->db->fetchField('SELECT COUNT(*) FROM client WHERE deleted_at IS NULL');
    }

    /**
     * @return array<int,mixed>
     */
    public function listerPage(int $limite, int $offset): array
    {
        return $this->db->fetchAll(
            'SELECT id, nom, prenom, telephone, etat_actuel
             FROM client
             WHERE etat_actuel = 1
             ORDER BY nom, prenom
             LIMIT ? OFFSET ?',
            [$limite, $offset]
        );
    }

    public function compterSupprimes(): int
    {
        return (int) $this->db->fetchField('SELECT COUNT(*) FROM client WHERE deleted_at IS NOT NULL');
    }

    /**
     * Clients supprimés logiquement, les plus récents d'abord.
     *
     * @return array<int,mixed>
     */
    public function listerSupprimesPage(int $limite, int $offset): array
    {
        return $this->db->fetchAll(
            'SELECT id, nom, prenom, telephone, deleted_at
            FROM client
            WHERE deleted_at IS NOT NULL
            ORDER BY deleted_at DESC
            LIMIT ? OFFSET ?',
            [$limite, $offset]
        );
    }

    
    // ===== FIN : REQUÊTE AVEC PAGINATION =====

    /**
     * Tous les clients actifs, pour la liste déroulante d'une commande.
     *
     * @return array<int,mixed>
     */
    public function listerActifs(): array
    {
        return $this->db->fetchAll(
            'SELECT id, nom, prenom FROM client WHERE etat_actuel = 1 ORDER BY nom, prenom'
        );
    }

    public function telephoneExiste(string $telephone, int $saufId = 0): bool
    {
        return (int) $this->db->fetchField(
            'SELECT COUNT(*) FROM client WHERE telephone = ? AND id != ?',
            [$telephone, $saufId]
        ) > 0;
    }

    public function creer(string $nom, string $prenom, string $telephone): void
    {
        $this->db->runQuery(
            'INSERT INTO client (nom, prenom, telephone, etat_actuel) VALUES (?, ?, ?, 1)',
            [$nom, $prenom, $telephone]
        );
    }

    public function modifier(int $id, string $nom, string $prenom, string $telephone): void
    {
        $this->db->runQuery(
            'UPDATE client SET nom = ?, prenom = ?, telephone = ? WHERE id = ?',
            [$nom, $prenom, $telephone, $id]
        );
    }

    public function trouverParId(int $id): ?array
    {
        $client = $this->db->fetchRow(
            'SELECT id, nom, prenom, telephone, etat_actuel FROM client WHERE id = ?',
            [$id]
        );

        return $client === null ? null : $client->getData();
    }

    public function trouverEtatParId(string $nomEtat): ?array
    {
        $etat = $this->db->fetchRow(
            'SELECT id FROM etat WHERE nom_etat = ?',
            [$nomEtat]
        );

        return $etat === null ? null : $etat->getData();
    }

    public function aDesCommandes(int $id): bool
    {
        return (int) $this->db->fetchField('SELECT COUNT(*) FROM commande WHERE id_client = ?', [$id]) > 0;
    }

    /**
     * Suppression logique : la ligne reste en base, on note seulement la date de suppression.
     * L'historique etat_client garde aussi une trace « Supprimé ».
     */
    public function supprimer(int $id): void
    {
        $this->db->transaction(function () use ($id) {
            $this->db->runQuery('UPDATE client SET deleted_at = CURRENT_TIMESTAMP WHERE id = ?', [$id]);
            $this->db->runQuery(
                "INSERT INTO etat_client (id_etat, id_client) SELECT id, ? FROM etat WHERE nom_etat = 'Supprimé'",
                [$id]
            );
        });
    }

    /**
     * Suppression définitive : efface le client et son historique d'états.
     * Le contrôleur vérifie avant qu'il n'a aucune commande.
     */
    public function supprimerDefinitivement(int $id): void
    {
        $this->db->transaction(function () use ($id) {
            $this->db->runQuery('DELETE FROM etat_client WHERE id_client = ?', [$id]);
            $this->db->runQuery('DELETE FROM client WHERE id = ? AND deleted_at IS NOT NULL', [$id]);
        });
    }

    public function modifierEtatClient(int $id): void
    {

        $clientActu = $this->trouverParId($id);
        $etatActu = $clientActu['etat_actuel'];

        $etat = $etatActu == 1 ? 0 : 1;
        $nomEtat = $etatActu == 1 ? 'Supprimé' : 'Actif';
        $newEtat = $this->trouverEtatParId($nomEtat);
        $idEtat = $newEtat['id'];

        $this->db->runQuery(
            'INSERT INTO etat_client (id_etat, id_client) VALUES (?, ?)',
            [$idEtat, $id]
        );

        $this->db->runQuery(
            'UPDATE client SET etat_actuel = ? WHERE id = ?',
            [$etat, $id]
        );
    }
}