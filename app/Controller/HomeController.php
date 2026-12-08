<?php

declare(strict_types=1);

namespace App\Controller;

use flight\Engine;

class HomeController
{
    /** @var Engine<object> */
    private $app;

    /**
     * @param Engine<object> $app
     */
    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function index(): void
    {
        // 1. La vue est rendue dans la variable $content
        $this->app->render('welcome', [
            'message' => 'Votre projet Flight PHP fonctionne !',
        ], 'content');

        // 2. Puis la mise en page l'affiche
        $this->app->render('layout', ['title' => 'Accueil']);
    }
}
