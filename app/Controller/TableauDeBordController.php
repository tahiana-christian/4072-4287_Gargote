<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Commande;
use DateTimeImmutable;
use flight\database\SimplePdo;
use flight\Engine;

class TableauDeBordController
{
    /** Période proposée à l'ouverture : les 7 derniers jours, aujourd'hui compris. */
    private const NB_JOURS_PAR_DEFAUT = 7;

    /** Au-delà, le graphique devient illisible et le calcul plus lourd. */
    private const NB_JOURS_MAX = 92;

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
        $aujourdhui = new DateTimeImmutable('today');

        // La période est lue dans l'adresse (?debut=...&fin=...) : elle reste après un rafraîchissement.
        $query = $this->app->request()->query;
        $saisie = [
            'debut' => $this->lireParametre($query->debut, $aujourdhui->modify('-' . (self::NB_JOURS_PAR_DEFAUT - 1) . ' days')),
            'fin' => $this->lireParametre($query->fin, $aujourdhui),
        ];
        $erreurs = $this->verifierPeriode($saisie);

        $donnees = [
            'commandesDuJour' => $commande->compterEntre($aujourdhui->format('Y-m-d'), $this->lendemain($aujourdhui)),
            'enAttente' => $commande->compterEnAttente(),
            'saisie' => $saisie,
            'erreurs' => $erreurs,
            'chiffreAffaires' => null,
            'jours' => [],
        ];

        // Le chiffre d'affaires et le graphique ne sont calculés que pour une période valide.
        if ($erreurs === []) {
            $debut = $this->lireDate($saisie['debut']);
            $fin = $this->lireDate($saisie['fin']);

            $donnees['chiffreAffaires'] = $commande->chiffreAffaires($saisie['debut'], $this->lendemain($fin));
            $donnees['jours'] = $this->montantsParJour($commande, $debut, $fin);
        }

        $this->app->render('tableau-de-bord', $donnees, 'content');
        $this->app->render('layout', ['title' => 'Tableau de bord']);
    }

    /**
     * Paramètre absent de l'adresse : date par défaut.
     * Paramètre qui n'est pas un texte (ex : ?debut[]=1) : texte vide, refusé ensuite par la vérification.
     *
     * @param mixed $valeur
     */
    private function lireParametre($valeur, DateTimeImmutable $parDefaut): string
    {
        if ($valeur === null) {
            return $parDefaut->format('Y-m-d');
        }

        return is_string($valeur) ? $valeur : '';
    }

    /**
     * @param array<string,string> $saisie
     * @return array<string,string>
     */
    private function verifierPeriode(array $saisie): array
    {
        $erreurs = [];
        $debut = $this->lireDate($saisie['debut']);
        $fin = $this->lireDate($saisie['fin']);

        if ($debut === null) {
            $erreurs['debut'] = 'Saisissez une date de début valide.';
        }

        if ($fin === null) {
            $erreurs['fin'] = 'Saisissez une date de fin valide.';
        } elseif ($debut !== null && $fin < $debut) {
            $erreurs['fin'] = 'La date de fin doit être le même jour ou après la date de début.';
        } elseif ($debut !== null && $debut->diff($fin)->days >= self::NB_JOURS_MAX) {
            $erreurs['fin'] = 'La période ne peut pas dépasser ' . self::NB_JOURS_MAX . ' jours.';
        }

        return $erreurs;
    }

    /**
     * Renvoie la date si le texte est une vraie date au format AAAA-MM-JJ, sinon null.
     * Le second test refuse les dates impossibles comme 2026-02-31.
     */
    private function lireDate(string $texte): ?DateTimeImmutable
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $texte);

        if ($date === false || $date->format('Y-m-d') !== $texte) {
            return null;
        }

        return $date;
    }

    private function lendemain(DateTimeImmutable $jour): string
    {
        return $jour->modify('+1 day')->format('Y-m-d');
    }

    /**
     * Un montant pour chaque jour de la période, avec 0 les jours sans vente,
     * pour que le graphique montre aussi les jours vides.
     *
     * @return array<int,array{jour:string,montant:float}>
     */
    private function montantsParJour(Commande $commande, DateTimeImmutable $debut, DateTimeImmutable $fin): array
    {
        $ventes = [];
        foreach ($commande->chiffreAffairesParJour($debut->format('Y-m-d'), $this->lendemain($fin)) as $ligne) {
            $ventes[$ligne['jour']] = (float) $ligne['montant'];
        }

        $jours = [];
        for ($jour = $debut; $jour <= $fin; $jour = $jour->modify('+1 day')) {
            $cle = $jour->format('Y-m-d');
            $jours[] = ['jour' => $cle, 'montant' => $ventes[$cle] ?? 0.0];
        }

        return $jours;
    }
}
