<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Client;
use flight\database\SimplePdo;
use flight\Engine;
use Throwable;
use Tracy\Debugger;

class ClientController
{
    private const PAR_PAGE = 10;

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
        $client = new Client($this->db);

        // ===== DÉBUT : PAGINATION =====
        $total = $client->compter();
        $nbPages = max(1, (int) ceil($total / self::PAR_PAGE));

        $page = (int) ($this->app->request()->query->page ?? 1);
        $page = min(max($page, 1), $nbPages);

        $offset = ($page - 1) * self::PAR_PAGE;
        // ===== FIN : PAGINATION =====

        $this->app->render('clients/index', [
            'clients' => $client->listerPage(self::PAR_PAGE, $offset),
            'total' => $total,
            'page' => $page,
            'nbPages' => $nbPages,
            'supprime' => $this->app->request()->query->supprime === '1',
        ], 'content');
        $this->app->render('layout', ['title' => 'Clients']);
    }

    public function afficherInscription(): void
    {
        $this->afficherFormulaire([], ['nom' => '', 'prenom' => '', 'telephone' => '']);
    }
    
    /**
     * @param array<string,string> $erreurs
     * @param array<string,string> $saisie
     */
    private function afficherFormulaire(array $erreurs, array $saisie): void
    {
        $this->app->render('clients/inscription', [
            'erreurs' => $erreurs,
            'saisie' => $saisie,
            'succes' => $this->app->request()->query->succes === '1',
        ], 'content');
        $this->app->render('layout', ['title' => 'Inscription']);
    }

    /**
     * @return array<string,string>
     */
    private function lireSaisie(): array
    {
        $data = $this->app->request()->data;

        return [
            'nom' => trim((string) $data->nom),
            'prenom' => trim((string) $data->prenom),
            'telephone' => trim((string) $data->telephone),
        ];
    }

    /**
     * Règles communes à la création et à la modification.
     *
     * @param array<string,string> $saisie
     * @return array<string,string>
     */
    private function valider(array $saisie, Client $client, int $saufId = 0): array
    {
        $erreurs = [];

        if ($saisie['nom'] === '') {
            $erreurs['nom'] = 'Le nom est obligatoire.';
        }

        if ($saisie['prenom'] === '') {
            $erreurs['prenom'] = "Le prenom est obligatoire.";
        }

        if ($saisie['telephone'] === '') {
            $erreurs['telephone'] = "Le telephone est obligatoire.";
        } elseif (!preg_match('/^[0-9]{10}$/', $saisie['telephone'])) {
            $erreurs['telephone'] = 'Le telephone doit contenir 10 chiffres.';
        } elseif ($client->telephoneExiste($saisie['telephone'], $saufId)) {
            $erreurs['telephone'] = 'Ce numero est deja utilise.';
        }

        return $erreurs;
    }

    public function inscrire(): void
    {
        $saisie = $this->lireSaisie();
        $client = new Client($this->db);
        $erreurs = $this->valider($saisie, $client);

        if ($erreurs !== []) {
            $this->afficherFormulaire($erreurs, $saisie);
            return;
        }

        try {
            $client->creer($saisie['nom'], $saisie['prenom'], $saisie['telephone']);
        } catch (Throwable $e) {
            Debugger::log($e);
            $this->afficherFormulaire(['general' => "L'inscription n'a pas pu aboutir. Réessayez plus tard."], $saisie);
            return;
        }

        $this->app->redirect('/inscription/client?succes=1');
    }

    public function afficherDetail(string $id): void
    {
        $client = $this->trouverClientActif(new Client($this->db), $id);

        if ($client === null) {
            $this->app->notFound();
            return;
        }

        $this->app->render('clients/detail', [
            'client' => $client,
            'modifie' => $this->app->request()->query->modifie === '1',
        ], 'content');

        $this->app->render('layout', [
            'title' => 'Detail'
        ]);
    }

    public function afficherModification(string $id): void
    {
        $client = $this->trouverClientActif(new Client($this->db), $id);

        if ($client === null) {
            $this->app->notFound();
            return;
        }

        $this->afficherFormulaireModification((int) $id, [], [
            'nom' => (string) $client['nom'],
            'prenom' => (string) $client['prenom'],
            'telephone' => (string) $client['telephone'],
        ]);
    }

    public function modifier(string $id): void
    {
        $clientModel = new Client($this->db);

        if ($this->trouverClientActif($clientModel, $id) === null) {
            $this->app->notFound();
            return;
        }

        $saisie = $this->lireSaisie();
        $erreurs = $this->valider($saisie, $clientModel, (int) $id);

        if ($erreurs !== []) {
            $this->afficherFormulaireModification((int) $id, $erreurs, $saisie);
            return;
        }

        try {
            $clientModel->modifier((int) $id, $saisie['nom'], $saisie['prenom'], $saisie['telephone']);
        } catch (Throwable $e) {
            Debugger::log($e);
            $this->afficherFormulaireModification((int) $id, ['general' => "La modification n'a pas pu aboutir. Réessayez plus tard."], $saisie);
            return;
        }

        $this->app->redirect('/clients/' . $id . '?modifie=1');
    }

    /**
     * @param array<string,string> $erreurs
     * @param array<string,string> $saisie
     */
    private function afficherFormulaireModification(int $id, array $erreurs, array $saisie): void
    {
        $this->app->render('clients/modifier', [
            'id' => $id,
            'erreurs' => $erreurs,
            'saisie' => $saisie,
        ], 'content');
        $this->app->render('layout', ['title' => 'Modifier un client']);
    }

     /**
     * Renvoie le client s'il existe et n'est pas déjà supprimé, sinon null.
     *
     * @return array<string,mixed>|null
     */
    private function trouverClientActif(Client $clientModel, string $id): ?array
    {
        $client = $clientModel->trouverParId((int) $id);

        if ($client === null || $client['deleted_at'] !== null) {
            return null;
        }

        return $client;
    }

    /**
     * Renvoie le client seulement s'il a déjà été supprimé logiquement, sinon null.
     *
     * @return array<string,mixed>|null
     */
    private function trouverClientSupprime(Client $clientModel, string $id): ?array
    {
        $client = $clientModel->trouverParId((int) $id);

        if ($client === null || $client['deleted_at'] === null) {
            return null;
        }

        return $client;
    }

    public function confirmerSuppression(string $id): void
    {
        $client = $this->trouverClientActif(new Client($this->db), $id);

        if ($client === null) {
            $this->app->notFound();
            return;
        }

        $this->afficherConfirmation($client, null);
    }

    public function supprimer(string $id): void
    {
        $clientModel = new Client($this->db);
        $client = $this->trouverClientActif($clientModel, $id);

        if ($client === null) {
            $this->app->notFound();
            return;
        }

        try {
            $clientModel->supprimer((int) $id);
        } catch (Throwable $e) {
            Debugger::log($e);
            $this->afficherConfirmation($client, "La suppression n'a pas pu aboutir. Réessayez plus tard.");
            return;
        }

        $this->app->redirect('/clients?supprime=1');
    }

    /**
     * @param array<string,mixed> $client
     */
    private function afficherConfirmation(array $client, ?string $erreur): void
    {
        $this->app->render('clients/supprimer', [
            'client' => $client,
            'erreur' => $erreur,
        ], 'content');
        $this->app->render('layout', ['title' => 'Supprimer un client']);
    }

    public function indexSupprimes(): void
    {
        $client = new Client($this->db);

        // ===== DÉBUT : PAGINATION =====
        $total = $client->compterSupprimes();
        $nbPages = max(1, (int) ceil($total / self::PAR_PAGE));

        $page = (int) ($this->app->request()->query->page ?? 1);
        $page = min(max($page, 1), $nbPages);

        $offset = ($page - 1) * self::PAR_PAGE;
        // ===== FIN : PAGINATION =====

        $this->app->render('clients/supprimes', [
            'clients' => $client->listerSupprimesPage(self::PAR_PAGE, $offset),
            'total' => $total,
            'page' => $page,
            'nbPages' => $nbPages,
            'efface' => $this->app->request()->query->efface === '1',
        ], 'content');
        $this->app->render('layout', ['title' => 'Clients supprimés']);
    }

    public function confirmerSuppressionDefinitive(string $id): void
    {
        $clientModel = new Client($this->db);
        $client = $this->trouverClientSupprime($clientModel, $id);

        if ($client === null) {
            $this->app->notFound();
            return;
        }

        $this->afficherConfirmationDefinitive($client, $this->messageBlocage($clientModel, $client));
    }

    public function supprimerDefinitivement(string $id): void
    {
        $clientModel = new Client($this->db);
        $client = $this->trouverClientSupprime($clientModel, $id);

        if ($client === null) {
            $this->app->notFound();
            return;
        }

        // Règle des données liées : blocage si le client a des commandes.
        $blocage = $this->messageBlocage($clientModel, $client);
        if ($blocage !== null) {
            $this->afficherConfirmationDefinitive($client, $blocage);
            return;
        }

        try {
            $clientModel->supprimerDefinitivement((int) $id);
        } catch (Throwable $e) {
            Debugger::log($e);
            $this->afficherConfirmationDefinitive($client, "La suppression définitive n'a pas pu aboutir. Réessayez plus tard.");
            return;
        }

        $this->app->redirect('/clients/supprimes?efface=1');
    }

    /**
     * Un client lié à des commandes ne peut pas être effacé : les commandes doivent garder leur client.
     *
     * @param array<string,mixed> $client
     */
    private function messageBlocage(Client $clientModel, array $client): ?string
    {
        if ($clientModel->aDesCommandes((int) $client['id'])) {
            return 'Ce client a des commandes : il ne peut pas être supprimé définitivement.';
        }

        return null;
    }

    /**
     * @param array<string,mixed> $client
     */
    private function afficherConfirmationDefinitive(array $client, ?string $erreur): void
    {
        $this->app->render('clients/supprimer-definitivement', [
            'client' => $client,
            'erreur' => $erreur,
        ], 'content');
        $this->app->render('layout', ['title' => 'Supprimer définitivement un client']);
    }
}