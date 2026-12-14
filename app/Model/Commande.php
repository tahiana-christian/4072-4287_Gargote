<?php

declare(strict_types=1);

namespace App\Model;

use flight\database\SimplePdo;
use RuntimeException;

class Commande
{
    /** @var SimplePdo */
    private $db;

    public function __construct(SimplePdo $db)
    {
        $this->db = $db;
    }

    // ===== DÉBUT : REQUÊTE AVEC PAGINATION =====

    /**
     * $idUser = null : toutes les commandes (gestionnaire).
     * $idUser = un id : seulement les commandes de cet utilisateur.
     */
    public function compter(?int $idUser): int
    {
        return (int) $this->db->fetchField(
            'SELECT COUNT(*) FROM commande WHERE (? IS NULL OR id_user = ?)',
            [$idUser, $idUser]
        );
    }

    /**
     * @return array<int,mixed>
     */
    public function listerPage(int $limite, int $offset, ?int $idUser): array
    {
        return $this->db->fetchAll(
            'SELECT commande.id, commande.date_commande, commande.total,
                    client.nom, client.prenom, table_gargote.numero_table,
                    user.login, etat.nom_etat
             FROM commande
             JOIN client ON client.id = commande.id_client
             JOIN table_gargote ON table_gargote.id = commande.id_table_gargote
             JOIN user ON user.id = commande.id_user
             JOIN etat ON etat.id = commande.id_etat_actuel
             WHERE (? IS NULL OR commande.id_user = ?)
             ORDER BY commande.date_commande DESC
             LIMIT ? OFFSET ?',
            [$idUser, $idUser, $limite, $offset]
        );
    }

    // ===== FIN : REQUÊTE AVEC PAGINATION =====

    // ===== DÉBUT : TABLEAU DE BORD =====
    // Les périodes vont de $debut (inclus) à $finExclue (exclue), au format AAAA-MM-JJ.
    // Exemple pour le 13/12 : de '2026-12-13' à '2026-12-14', donc toute la journée du 13.

    /**
     * Nombre de commandes passées dans la période, sans les commandes annulées.
     */
    public function compterEntre(string $debut, string $finExclue): int
    {
        return (int) $this->db->fetchField(
            "SELECT COUNT(*)
             FROM commande
             JOIN etat ON etat.id = commande.id_etat_actuel
             WHERE commande.date_commande >= ? AND commande.date_commande < ?
               AND etat.nom_etat <> 'Annulée'",
            [$debut, $finExclue]
        );
    }

    /**
     * Chiffre d'affaires : somme des totaux des commandes validées ou livrées.
     * Un brouillon n'est pas encore confirmé, une commande annulée ne rapporte rien.
     */
    public function chiffreAffaires(string $debut, string $finExclue): float
    {
        return (float) $this->db->fetchField(
            "SELECT COALESCE(SUM(commande.total), 0)
             FROM commande
             JOIN etat ON etat.id = commande.id_etat_actuel
             WHERE commande.date_commande >= ? AND commande.date_commande < ?
               AND etat.nom_etat IN ('Validée', 'Livrée')",
            [$debut, $finExclue]
        );
    }

    /**
     * Même calcul que chiffreAffaires(), mais jour par jour (pour le graphique).
     * Les jours sans vente n'apparaissent pas : le contrôleur les ajoute avec 0.
     *
     * @return array<int,mixed>
     */
    public function chiffreAffairesParJour(string $debut, string $finExclue): array
    {
        return $this->db->fetchAll(
            "SELECT date(commande.date_commande) AS jour, SUM(commande.total) AS montant
             FROM commande
             JOIN etat ON etat.id = commande.id_etat_actuel
             WHERE commande.date_commande >= ? AND commande.date_commande < ?
               AND etat.nom_etat IN ('Validée', 'Livrée')
             GROUP BY jour",
            [$debut, $finExclue]
        );
    }

    /**
     * Commandes pas encore livrées : en brouillon ou validées, quelle que soit leur date.
     */
    public function compterEnAttente(): int
    {
        return (int) $this->db->fetchField(
            "SELECT COUNT(*)
             FROM commande
             JOIN etat ON etat.id = commande.id_etat_actuel
             WHERE etat.nom_etat IN ('Brouillon', 'Validée')"
        );
    }

    // ===== FIN : TABLEAU DE BORD =====

    /**
     * @return array<string,mixed>|null
     */
    public function trouverParId(int $id): ?array
    {
        $commande = $this->db->fetchRow(
            'SELECT commande.id, commande.date_commande, commande.total, commande.id_user,
                    client.nom, client.prenom, client.telephone,
                    table_gargote.numero_table, user.login, etat.nom_etat
             FROM commande
             JOIN client ON client.id = commande.id_client
             JOIN table_gargote ON table_gargote.id = commande.id_table_gargote
             JOIN user ON user.id = commande.id_user
             JOIN etat ON etat.id = commande.id_etat_actuel
             WHERE commande.id = ?',
            [$id]
        );

        return $commande === null ? null : $commande->getData();
    }

    /**
     * @return array<int,mixed>
     */
    public function lignes(int $idCommande): array
    {
        return $this->db->fetchAll(
            'SELECT commande_ligne.id, commande_ligne.quantite, commande_ligne.prix_unitaire,
                    commande_ligne.quantite * commande_ligne.prix_unitaire AS sous_total,
                    plat.nom_plat
             FROM commande_ligne
             JOIN plat ON plat.id = commande_ligne.id_plat
             WHERE commande_ligne.id_commande = ?
             ORDER BY commande_ligne.id',
            [$idCommande]
        );
    }

    /**
     * @return array<int,mixed>
     */
    public function listerTables(): array
    {
        return $this->db->fetchAll('SELECT id, numero_table FROM table_gargote ORDER BY numero_table');
    }

    public function tableExiste(int $idTable): bool
    {
        return (int) $this->db->fetchField('SELECT COUNT(*) FROM table_gargote WHERE id = ?', [$idTable]) > 0;
    }

    public function platDejaPresent(int $idCommande, int $idPlat): bool
    {
        return (int) $this->db->fetchField(
            'SELECT COUNT(*) FROM commande_ligne WHERE id_commande = ? AND id_plat = ?',
            [$idCommande, $idPlat]
        ) > 0;
    }

    /**
     * Crée une commande vide à l'état « Brouillon » et renvoie son id.
     */
    public function creer(int $idClient, int $idTable, int $idUser): int
    {
        return $this->db->transaction(function () use ($idClient, $idTable, $idUser) {
            $idBrouillon = $this->idEtat('Brouillon');

            $this->db->runQuery(
                'INSERT INTO commande (id_client, id_table_gargote, id_user, id_etat_actuel) VALUES (?, ?, ?, ?)',
                [$idClient, $idTable, $idUser, $idBrouillon]
            );
            $idCommande = (int) $this->db->lastInsertId();

            $this->db->runQuery(
                'INSERT INTO etat_commande (id_etat, id_commande) VALUES (?, ?)',
                [$idBrouillon, $idCommande]
            );

            return $idCommande;
        });
    }

    /**
     * Le prix unitaire est copié depuis la table plat au moment de l'ajout :
     * si le prix du plat change plus tard, la commande garde l'ancien prix.
     */
    public function ajouterLigne(int $idCommande, int $idPlat, int $quantite): void
    {
        $this->db->transaction(function () use ($idCommande, $idPlat, $quantite) {
            $this->db->runQuery(
                'INSERT INTO commande_ligne (id_commande, id_plat, quantite, prix_unitaire)
                SELECT ?, id, ?, prix FROM plat WHERE id = ?',
                [$idCommande, $quantite, $idPlat]
            );
            $this->recalculerTotal($idCommande);
        });
    }

    public function modifierQuantite(int $idCommande, int $idLigne, int $quantite): void
    {
        $this->db->transaction(function () use ($idCommande, $idLigne, $quantite) {
            $this->db->runQuery(
                'UPDATE commande_ligne SET quantite = ? WHERE id = ? AND id_commande = ?',
                [$quantite, $idLigne, $idCommande]
            );
            $this->recalculerTotal($idCommande);
        });
    }

    public function supprimerLigne(int $idCommande, int $idLigne): void
    {
        $this->db->transaction(function () use ($idCommande, $idLigne) {
            $this->db->runQuery(
                'DELETE FROM commande_ligne WHERE id = ? AND id_commande = ?',
                [$idLigne, $idCommande]
            );
            $this->recalculerTotal($idCommande);
        });
    }

    /**
     * Met à jour l'état actuel et garde une trace dans l'historique etat_commande.
     */
    public function changerEtat(int $idCommande, string $nomEtat): void
    {
        $this->db->transaction(function () use ($idCommande, $nomEtat) {
            $idEtat = $this->idEtat($nomEtat);

            $this->db->runQuery('UPDATE commande SET id_etat_actuel = ? WHERE id = ?', [$idEtat, $idCommande]);
            $this->db->runQuery(
                'INSERT INTO etat_commande (id_etat, id_commande) VALUES (?, ?)',
                [$idEtat, $idCommande]
            );
        });
    }

    /**
     * Le total est toujours recalculé à partir des lignes enregistrées.
     */
    private function recalculerTotal(int $idCommande): void
    {
        $this->db->runQuery(
            'UPDATE commande
             SET total = (SELECT COALESCE(SUM(quantite * prix_unitaire), 0)
                          FROM commande_ligne WHERE id_commande = ?)
             WHERE id = ?',
            [$idCommande, $idCommande]
        );
    }

    private function idEtat(string $nomEtat): int
    {
        $id = $this->db->fetchField('SELECT id FROM etat WHERE nom_etat = ?', [$nomEtat]);

        if ($id === false) {
            throw new RuntimeException("État « $nomEtat » introuvable dans la table etat");
        }

        return (int) $id;
    }
}
