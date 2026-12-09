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

    public function inscrire(): void
    {
        $data = $this->app->request()->data;
        $saisie = [
            'nom' => trim((string) $data->nom),
            'prenom' => trim((string) $data->prenom),
            'telephone' => trim((string) $data->telephone),
        ];

        $client = new Client($this->db);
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
        } elseif ($client->telephoneExiste($saisie['telephone'])) {
            $erreurs['telephone'] = 'Ce numero est deja utilise.';
        }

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
        $clientModel = new Client($this->db);
        $client = $clientModel->trouverParId((int)$id);

        if ($client === null) {
            $this->app->notFound();
            return;
        }

        $this->app->render('clients/detail', [
            'client' => $client,
        ], 'content');

        $this->app->render('layout', [
            'title' => 'Detail'
        ]);
    }
}