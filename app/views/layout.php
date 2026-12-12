<?php
/**
 * Mise en page commune.
 *
 * @var string $title   Titre de la page
 * @var string $content HTML de la vue, rendu avant via render(..., 'content')
 * @var string $base_url
 * @var string $csp_nonce
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Flight PHP') ?></title>
    <style nonce="<?= $csp_nonce ?>">
        :root {
            --bg: #0f1419;
            --panel: #1a2332;
            --text: #e7ecf3;
            --muted: #8b9bb4;
            --accent: #3d8bfd;
            --border: #2a3548;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
            min-height: 100vh;
        }
        a { color: var(--accent); text-decoration: none; }
        a:hover { text-decoration: underline; }
        header {
            border-bottom: 1px solid var(--border);
            padding: 1rem 1.5rem;
            display: flex;
            gap: 1.5rem;
            align-items: center;
            background: var(--panel);
        }
        header .brand { font-weight: 700; }
        header nav { display: flex; gap: 1rem; font-size: 0.95rem; }
        main { max-width: 720px; margin: 2rem auto; padding: 0 1.5rem; }
        .card {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1rem;
        }
        h1 { margin-top: 0; font-size: 1.75rem; }
        .muted { color: var(--muted); font-size: 0.9rem; }
        ul.posts { list-style: none; padding: 0; margin: 0; }
        ul.posts li { padding: 0.75rem 0; border-bottom: 1px solid var(--border); }
        ul.posts li:last-child { border-bottom: none; }
                table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 0.5rem; border-bottom: 1px solid var(--border); }
        .nombre { text-align: right; }
        .pagination { display: flex; gap: 0.5rem; margin-top: 1rem; flex-wrap: wrap; }
        .pagination a, .pagination .page-actuelle { padding: 0.3rem 0.7rem; border: 1px solid var(--border); border-radius: 6px; }
        .pagination .page-actuelle { background: var(--accent); color: #fff; font-weight: 700; }
        .champ { margin-bottom: 1rem; }
        .champ label { display: block; margin-bottom: 0.3rem; }
        .champ input { width: 100%; padding: 0.6rem; border-radius: 6px; border: 1px solid var(--border); background: var(--bg); color: var(--text); }
        button, .bouton { display: inline-block; padding: 0.6rem 1.2rem; border: none; border-radius: 6px; background: var(--accent); color: #fff; cursor: pointer; text-decoration: none; }
        button.danger { background: #c2414b; }
        .alerte { padding: 0.75rem 1rem; border-radius: 6px; }
        .alerte.succes { background: #12391f; border: 1px solid #2f8f4e; }
        .alerte.erreur { background: #3d1518; border: 1px solid #c2414b; }
        .erreur-champ { color: #ff8a93; margin: 0.3rem 0 0; font-size: 0.9rem; }
        .vide { color: var(--muted); font-style: italic; }
        code { background: #0b1018; padding: 0.15rem 0.4rem; border-radius: 4px; }
    </style>
</head>
<body>
    <header>
        <div class="brand">FlightPHP</div>
        <nav>
            <a href="<?= $base_url ?>">Accueil</a>
            <a href="<?= $base_url ?>clients">Clients</a>
            <a href="<?= $base_url ?>plats">Plats</a>
            <a href="<?= $base_url ?>inscription">Inscription</a>
            <a href="<?= $base_url ?>connexion">Connexion</a>
            <?php if (isset($_SESSION['user'])): ?>
                <a href="<?= $base_url ?>deconnexion">Deconnexion</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>
        <?= $content ?>
    </main>
</body>
</html>
