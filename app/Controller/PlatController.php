<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Plat;
use flight\database\SimplePdo;
use flight\Engine;
use Throwable;
use Tracy\Debugger;

class PlatController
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
        $plat = new Plat($this->db);

        $query = $this->app->request()->query;

        $recherche = trim((string) ($query->recherche ?? ''));
        $id_categorie = (int) ($query->categorie ?? 0);
        $tri = (string) ($query->tri ?? 'nom_asc');


        $plats = $plat->lister();


        if ($recherche !== '') {
            $plats = array_filter($plats, function ($p) use ($recherche) {
                return stripos($p['nom_plat'], $recherche) !== false;
            });
        }


        if ($id_categorie > 0) {
            $plats = array_filter($plats, function ($p) use ($id_categorie) {
                return (int) $p['id_categorie'] === $id_categorie;
            });
        }


        switch ($tri) {
            case 'nom_desc':
                usort($plats, function ($a, $b) {
                    return strcasecmp($b['nom_plat'], $a['nom_plat']);
                });
                break;

            case 'prix_asc':
                usort($plats, function ($a, $b) {
                    return (float) $a['prix'] <=> (float) $b['prix'];
                });
                break;

            case 'prix_desc':
                usort($plats, function ($a, $b) {
                    return (float) $b['prix'] <=> (float) $a['prix'];
                });
                break;

            default:
                $tri = 'nom_asc';

                usort($plats, function ($a, $b) {
                    return strcasecmp($a['nom_plat'], $b['nom_plat']);
                });
                break;
        }


        $total = count($plats);
        $nbPages = max(1, (int) ceil($total / self::PAR_PAGE));

        $page = (int) ($query->page ?? 1);
        $page = min(max($page, 1), $nbPages);

        $offset = ($page - 1) * self::PAR_PAGE;

        $plats = array_slice(
            array_values($plats),
            $offset,
            self::PAR_PAGE
        );


        $this->app->render('plats/index', [
            'plats' => $plats,
            'total' => $total,
            'page' => $page,
            'nbPages' => $nbPages,
            'categories' => $plat->listerCategorie(),
            'recherche' => $recherche,
            'id_categorie' => $id_categorie,
            'tri' => $tri,
        ], 'content');

        $this->app->render('layout', ['title' => 'Plats']);
    }

    public function afficherAjout(): void
    {
        $this->afficherFormulaire([], [
            'nom_plat' => '',
            'prix' => '',
            'id_categorie' => '',
        ]);
    }

    /**
     * @param array<string,string> $erreurs
     * @param array<string,string> $saisie
     */
    private function afficherFormulaire(array $erreurs, array $saisie): void
    {
        $plat = new Plat($this->db);

        $this->app->render('plats/ajouter', [
            'erreurs' => $erreurs,
            'saisie' => $saisie,
            'succes' => $this->app->request()->query->succes === '1',
            'categories' => $plat->listerCategorie(),
        ], 'content');

        $this->app->render('layout', ['title' => 'Ajouter un plat']);
    }

    /**
     * @return array<string,string>
     */
    private function lireSaisie(): array
    {
        $data = $this->app->request()->data;

        return [
            'nom_plat' => trim((string) $data->nom_plat),
            'prix' => trim((string) $data->prix),
            'id_categorie' => trim((string) $data->id_categorie),
        ];
    }

    /**
     * @param array<string,string> $saisie
     * @return array<string,string>
     */
    private function valider(array $saisie): array
    {
        $erreurs = [];

        if ($saisie['nom_plat'] === '') {
            $erreurs['nom_plat'] = 'Le nom du plat est obligatoire.';
        }

        if ($saisie['prix'] === '' || !is_numeric($saisie['prix'])) {
            $erreurs['prix'] = 'Veuillez saisir un prix valide.';
        } elseif ((float) $saisie['prix'] <= 0) {
            $erreurs['prix'] = 'Le prix doit être supérieur à 0.';
        }

        $plat = new Plat($this->db);
        if (!ctype_digit($saisie['id_categorie']) || !$plat->categorieExiste((int) $saisie['id_categorie'])) {
            $erreurs['id_categorie'] = 'Veuillez choisir une catégorie valide.';
        }

        return $erreurs;
    }

    public function ajouter(): void
    {
        $saisie = $this->lireSaisie();
        $erreurs = $this->valider($saisie);

        if ($erreurs !== []) {
            $this->afficherFormulaire($erreurs, $saisie);
            return;
        }

        $plat = new Plat($this->db);

        try {
            $plat->creer($saisie['nom_plat'], (float) $saisie['prix'], (int) $saisie['id_categorie']);
        } catch (Throwable $e) {
            Debugger::log($e);
            $this->afficherFormulaire(['general' => "L'ajout du plat n'a pas pu aboutir."], $saisie);
            return;
        }

        $this->app->redirect('/ajout/plat?succes=1');
    }
}