<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Plat;
use flight\database\SimplePdo;
use flight\Engine;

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

        // ===== DÉBUT : PAGINATION =====
        $total = $plat->compter();
        $nbPages = max(1, (int) ceil($total / self::PAR_PAGE));

        $page = (int) ($this->app->request()->query->page ?? 1);
        $page = min(max($page, 1), $nbPages);

        $offset = ($page - 1) * self::PAR_PAGE;
        // ===== FIN : PAGINATION =====

        $this->app->render('plats/index', [
            'plats' => $plat->listerPage(self::PAR_PAGE, $offset),
            'total' => $total,
            'page' => $page,
            'nbPages' => $nbPages,
        ], 'content');
        $this->app->render('layout', ['title' => 'Plats']);
    }
}