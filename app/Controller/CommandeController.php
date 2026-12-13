<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Client;
use App\Model\Commande;
use App\Model\Plat;
use flight\database\SimplePdo;
use flight\Engine;
use Throwable;
use Tracy\Debugger;

class CommandeController
{
    private const PAR_PAGE = 10;

    private const SAISIE_LIGNE_VIDE = ['id_plat' => '', 'quantite' => '1'];

    /** Messages affichés après une redirection (?succes=...). */
    private const MESSAGES = [
        'creee' => 'La commande a été créée. Ajoutez maintenant les plats.',
        'ligne-ajoutee' => 'Le plat a été ajouté à la commande.',
        'ligne-modifiee' => 'La quantité a été modifiée.',
        'ligne-supprimee' => 'Le plat a été retiré de la commande.',
        'validee' => 'La commande a été validée.',
        'livree' => 'La commande a été marquée comme livrée.',
        'annulee' => 'La commande a été annulée.',
    ];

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

    public function index(): void
    {
        $commande = new Commande($this->db);

        // Un utilisateur ne voit que ses commandes ; le gestionnaire les voit toutes.
        $idUser = $this->peutToutGerer() ? null : $this->idUtilisateur();

        // ===== DÉBUT : PAGINATION =====
        $total = $commande->compter($idUser);
        $nbPages = max(1, (int) ceil($total / self::PAR_PAGE));

        $page = (int) ($this->app->request()->query->page ?? 1);
        $page = min(max($page, 1), $nbPages);

        $offset = ($page - 1) * self::PAR_PAGE;
        // ===== FIN : PAGINATION =====

        $this->app->render('commandes/index', [
            'commandes' => $commande->listerPage(self::PAR_PAGE, $offset, $idUser),
            'total' => $total,
            'page' => $page,
            'nbPages' => $nbPages,
            'toutes' => $idUser === null,
        ], 'content');
        $this->app->render('layout', ['title' => 'Commandes']);
    }

    public function afficherCreation(): void
    {
        $this->afficherFormulaireCreation([], ['id_client' => '', 'id_table' => '']);
    }

    public function creer(): void
    {
        $data = $this->app->request()->data;
        $saisie = [
            'id_client' => (string) $data->id_client,
            'id_table' => (string) $data->id_table,
        ];

        $commandeModel = new Commande($this->db);
        $client = (new Client($this->db))->trouverParId((int) $saisie['id_client']);
        $erreurs = [];

        if ($client === null || (int) $client['etat_actuel'] !== 1) {
            $erreurs['id_client'] = 'Choisissez un client dans la liste.';
        }

        if (!$commandeModel->tableExiste((int) $saisie['id_table'])) {
            $erreurs['id_table'] = 'Choisissez une table dans la liste.';
        }

        if ($erreurs !== []) {
            $this->afficherFormulaireCreation($erreurs, $saisie);
            return;
        }

        try {
            $idCommande = $commandeModel->creer((int) $saisie['id_client'], (int) $saisie['id_table'], $this->idUtilisateur());
        } catch (Throwable $e) {
            Debugger::log($e);
            $this->afficherFormulaireCreation(['general' => "La commande n'a pas pu être créée. Réessayez plus tard."], $saisie);
            return;
        }

        $this->app->redirect('/commandes/' . $idCommande . '?succes=creee');
    }

    public function afficherDetail(string $id): void
    {
        $commande = $this->chargerCommande($id);

        if ($commande !== null) {
            $this->afficherPageDetail($commande, [], self::SAISIE_LIGNE_VIDE);
        }
    }

    public function ajouterLigne(string $id): void
    {
        $commande = $this->chargerCommandeModifiable($id);
        if ($commande === null) {
            return;
        }

        $data = $this->app->request()->data;
        $saisie = [
            'id_plat' => (string) $data->id_plat,
            'quantite' => trim((string) $data->quantite),
        ];

        $commandeModel = new Commande($this->db);
        $quantite = $this->lireQuantite($saisie['quantite']);
        $erreurs = [];

        if (!(new Plat($this->db))->existe((int) $saisie['id_plat'])) {
            $erreurs['id_plat'] = 'Choisissez un plat dans la liste.';
        } elseif ($commandeModel->platDejaPresent((int) $commande['id'], (int) $saisie['id_plat'])) {
            $erreurs['id_plat'] = 'Ce plat est déjà dans la commande : modifiez plutôt sa quantité.';
        }

        if ($quantite === null) {
            $erreurs['quantite'] = 'La quantité doit être un nombre entier entre 1 et 99.';
        }

        if ($erreurs !== []) {
            $this->afficherPageDetail($commande, $erreurs, $saisie);
            return;
        }

        $this->executer($commande, 'ligne-ajoutee', function () use ($commandeModel, $commande, $saisie, $quantite) {
            $commandeModel->ajouterLigne((int) $commande['id'], (int) $saisie['id_plat'], $quantite);
        });
    }

    public function modifierLigne(string $id, string $idLigne): void
    {
        $commande = $this->chargerCommandeModifiable($id);
        if ($commande === null) {
            return;
        }

        $quantite = $this->lireQuantite(trim((string) $this->app->request()->data->quantite));

        if ($quantite === null) {
            $this->afficherPageDetail($commande, ['general' => 'La quantité doit être un nombre entier entre 1 et 99.'], self::SAISIE_LIGNE_VIDE);
            return;
        }

        $this->executer($commande, 'ligne-modifiee', function () use ($commande, $idLigne, $quantite) {
            (new Commande($this->db))->modifierQuantite((int) $commande['id'], (int) $idLigne, $quantite);
        });
    }

    public function supprimerLigne(string $id, string $idLigne): void
    {
        $commande = $this->chargerCommandeModifiable($id);
        if ($commande === null) {
            return;
        }

        $this->executer($commande, 'ligne-supprimee', function () use ($commande, $idLigne) {
            (new Commande($this->db))->supprimerLigne((int) $commande['id'], (int) $idLigne);
        });
    }

    public function valider(string $id): void
    {
        $this->changerEtat($id, ['Brouillon'], 'Validée', 'validee');
    }

    public function livrer(string $id): void
    {
        $this->changerEtat($id, ['Validée'], 'Livrée', 'livree');
    }

    public function confirmerAnnulation(string $id): void
    {
        $commande = $this->chargerCommande($id);
        if ($commande === null) {
            return;
        }

        if (!in_array($commande['nom_etat'], ['Brouillon', 'Validée'], true)) {
            $this->afficherPageDetail($commande, ['general' => $this->messageEtatImpossible($commande)], self::SAISIE_LIGNE_VIDE);
            return;
        }

        $this->app->render('commandes/annuler', ['commande' => $commande], 'content');
        $this->app->render('layout', ['title' => 'Annuler une commande']);
    }

    public function annuler(string $id): void
    {
        $this->changerEtat($id, ['Brouillon', 'Validée'], 'Annulée', 'annulee');
    }

    /**
     * Passe la commande à un nouvel état, seulement depuis les états de départ autorisés.
     *
     * @param array<int,string> $etatsDepart
     */
    private function changerEtat(string $id, array $etatsDepart, string $nouvelEtat, string $codeSucces): void
    {
        $commande = $this->chargerCommande($id);
        if ($commande === null) {
            return;
        }

        $commandeModel = new Commande($this->db);
        $erreur = null;

        if (!in_array($commande['nom_etat'], $etatsDepart, true)) {
            $erreur = $this->messageEtatImpossible($commande);
        } elseif ($nouvelEtat === 'Validée' && $commandeModel->lignes((int) $commande['id']) === []) {
            $erreur = 'Ajoutez au moins un plat avant de valider la commande.';
        }

        if ($erreur !== null) {
            $this->afficherPageDetail($commande, ['general' => $erreur], self::SAISIE_LIGNE_VIDE);
            return;
        }

        $this->executer($commande, $codeSucces, function () use ($commandeModel, $commande, $nouvelEtat) {
            $commandeModel->changerEtat((int) $commande['id'], $nouvelEtat);
        });
    }

    /**
     * Lance l'action, puis revient sur le détail avec un message.
     * En cas d'erreur, l'erreur technique va dans app/log et l'utilisateur voit un message simple.
     *
     * @param array<string,mixed> $commande
     */
    private function executer(array $commande, string $codeSucces, callable $action): void
    {
        try {
            $action();
        } catch (Throwable $e) {
            Debugger::log($e);
            $this->afficherPageDetail($commande, ['general' => "L'opération n'a pas pu aboutir. Réessayez plus tard."], self::SAISIE_LIGNE_VIDE);
            return;
        }

        $this->app->redirect('/commandes/' . $commande['id'] . '?succes=' . $codeSucces);
    }

    /**
     * Renvoie la commande si elle existe et si la personne connectée a le droit d'y toucher.
     * Sinon, affiche la page 404 ou 403 et renvoie null.
     *
     * @return array<string,mixed>|null
     */
    private function chargerCommande(string $id): ?array
    {
        $commande = (new Commande($this->db))->trouverParId((int) $id);

        if ($commande === null) {
            $this->app->notFound();
            return null;
        }

        if (!$this->peutToutGerer() && (int) $commande['id_user'] !== $this->idUtilisateur()) {
            $this->app->halt(403, 'Accès refusé : cette commande appartient à un autre utilisateur.');
            return null;
        }

        return $commande;
    }

    /**
     * Comme chargerCommande(), mais les lignes ne se modifient qu'à l'état « Brouillon ».
     *
     * @return array<string,mixed>|null
     */
    private function chargerCommandeModifiable(string $id): ?array
    {
        $commande = $this->chargerCommande($id);

        if ($commande !== null && $commande['nom_etat'] !== 'Brouillon') {
            $this->afficherPageDetail($commande, ['general' => $this->messageEtatImpossible($commande)], self::SAISIE_LIGNE_VIDE);
            return null;
        }

        return $commande;
    }

    /**
     * @param array<string,mixed> $commande
     */
    private function messageEtatImpossible(array $commande): string
    {
        return 'Action impossible : cette commande est « ' . $commande['nom_etat'] . ' ».';
    }

    private function lireQuantite(string $valeur): ?int
    {
        $quantite = filter_var($valeur, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 99]]);

        return $quantite === false ? null : $quantite;
    }

    private function idUtilisateur(): int
    {
        return (int) $_SESSION['user']['id'];
    }

    private function peutToutGerer(): bool
    {
        return in_array($_SESSION['user']['role'] ?? '', ['Gestionnaire', 'Administrateur'], true);
    }

    /**
     * @param array<string,string> $erreurs
     * @param array<string,string> $saisie
     */
    private function afficherFormulaireCreation(array $erreurs, array $saisie): void
    {
        $this->app->render('commandes/creer', [
            'clients' => (new Client($this->db))->listerActifs(),
            'tables' => (new Commande($this->db))->listerTables(),
            'erreurs' => $erreurs,
            'saisie' => $saisie,
        ], 'content');
        $this->app->render('layout', ['title' => 'Nouvelle commande']);
    }

    /**
     * @param array<string,mixed>  $commande
     * @param array<string,string> $erreurs
     * @param array<string,string> $saisie
     */
    private function afficherPageDetail(array $commande, array $erreurs, array $saisie): void
    {
        $succes = (string) $this->app->request()->query->succes;

        $this->app->render('commandes/detail', [
            'commande' => $commande,
            'lignes' => (new Commande($this->db))->lignes((int) $commande['id']),
            'plats' => (new Plat($this->db))->listerTous(),
            'erreurs' => $erreurs,
            'saisie' => $saisie,
            'message' => $erreurs === [] ? (self::MESSAGES[$succes] ?? null) : null,
            'peutGerer' => $this->peutToutGerer(),
        ], 'content');
        $this->app->render('layout', ['title' => 'Commande n° ' . $commande['id']]);
    }
}
