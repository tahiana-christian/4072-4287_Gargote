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
            --fond: #f4f4f5;
            --carte: #ffffff;
            --texte: #18181b;
            --doux: #71717a;
            --bordure: #d4d4d8;
            --bordure-champ: #a1a1aa;
            --bouton: #3f3f46;
            --lien: #2563eb;
            --danger: #b91c1c;
            --erreur: #dc2626;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            font-size: 15px;
            background: var(--fond);
            color: var(--texte);
            line-height: 1.5;
            min-height: 100vh;
        }
        a { color: var(--lien); text-decoration: underline; }

        /* En-tête */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 64px;
            padding: 0 40px;
            background: var(--carte);
            border-bottom: 1px solid var(--bordure);
        }
        header .brand { font-size: 22px; font-weight: 700; }
        header nav { display: flex; gap: 8px; }
        header nav a { padding: 6px 12px; border-radius: 6px; color: var(--texte); text-decoration: none; }
        header nav a:hover { background: #e4e4e7; }

        /* Cartes */
        main { max-width: 1040px; margin: 0 auto; padding: 48px 20px; }
        .card {
            margin: 0 auto 1rem;
            padding: 32px 40px;
            background: var(--carte);
            border: 1px solid var(--bordure);
            border-radius: 10px;
        }
        .card.etroite { max-width: 500px; }
        .card.moyenne { max-width: 600px; }
        h1 { margin: 0 0 24px; font-size: 28px; }
        .titre-ligne { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
        .titre-ligne h1 { margin: 0; }
        .muted { color: var(--doux); font-size: 14px; }
        .detail p { margin: 0 0 14px; font-size: 18px; }

        /* Formulaires */
        .champ { margin-bottom: 18px; }
        .champ label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: 600; }
        .champ input, .champ select { width: 100%; height: 42px; padding: 0 14px; border: 1px solid var(--bordure-champ); border-radius: 6px; background: #fafafa; font: inherit; color: inherit; }
        .champ:has(.erreur-champ) input, .champ:has(.erreur-champ) select { border-color: var(--erreur); }
        .champ .muted { margin: 6px 0 0; font-size: 13px; }
        .erreur-champ { margin: 6px 0 0; color: var(--erreur); font-size: 13px; }
        .etroite form > button { width: 100%; }
        .actions { display: flex; align-items: center; gap: 20px; }

        /* Boutons */
        button, .bouton { display: inline-block; padding: 11px 22px; border: none; border-radius: 6px; background: var(--bouton); color: #fff; font: inherit; font-weight: 600; cursor: pointer; text-decoration: none; }
        .danger { background: var(--danger); }
        .bouton.petit { padding: 5px 16px; font-size: 13px; }
        button:disabled { opacity: 0.6; cursor: wait; }

        /* Commandes */
        h2 { margin: 28px 0 8px; font-size: 20px; }
        .infos p { margin: 0 0 6px; }
        .form-ligne { display: flex; align-items: center; gap: 8px; }
        .form-ligne input { width: 70px; height: 32px; padding: 0 8px; border: 1px solid var(--bordure-champ); border-radius: 6px; font: inherit; }
        .form-ajout { max-width: 420px; }
        .total { margin: 16px 0 0; font-size: 20px; font-weight: 700; text-align: right; }
        .actions-commande { margin-top: 28px; }

        /* Messages */
        .alerte { margin: 0 0 20px; padding: 12px 16px; border-radius: 6px; }
        .alerte.succes { background: #dcfce7; border: 1px solid #16a34a; color: #14532d; }
        .alerte.erreur { background: #fee2e2; border: 1px solid var(--erreur); color: #7f1d1d; }
        .vide { padding: 40px; border: 1px dashed var(--bordure-champ); border-radius: 8px; background: #fafafa; color: var(--doux); font-style: italic; text-align: center; }

        /* Tableaux et pagination */
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th { background: var(--fond); text-align: left; padding: 12px 16px; font-size: 14px; }
        td { padding: 8px 16px; border-top: 1px solid var(--bordure); }
        tr:last-child td { border-bottom: 1px solid var(--bordure); }
        .nombre { text-align: right; }
        .pagination { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 20px; }
        .pagination a, .pagination .page-actuelle { padding: 6px 12px; border: 1px solid var(--bordure-champ); border-radius: 6px; background: var(--carte); color: var(--texte); font-size: 14px; text-decoration: none; }
        .pagination .page-actuelle { background: var(--bouton); border-color: var(--bouton); color: #fff; font-weight: 700; }

        /* Tableau de bord */
        .indicateurs { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-top: 20px; }
        .indicateur { padding: 18px 20px; border: 1px solid var(--bordure); border-radius: 8px; }
        .indicateur p { margin: 0; }
        .indicateur .libelle { font-weight: 600; }
        .indicateur .valeur { margin: 6px 0; font-size: 30px; font-weight: 700; }
        .form-periode { display: flex; flex-wrap: wrap; align-items: flex-start; gap: 16px; }
        .form-periode .champ { width: 180px; margin-bottom: 0; }
        .form-periode button { margin-top: 27px; }
        .form-periode > a { margin-top: 38px; }
        .graphique { display: block; width: 100%; height: auto; margin-top: 12px; }
        .graphique rect { fill: var(--bouton); }
        .graphique .axe { stroke: var(--bordure-champ); }
        .graphique text { font-size: 11px; fill: var(--doux); text-anchor: middle; }
        details { margin-top: 12px; }
        summary { cursor: pointer; color: var(--lien); }
    </style>
</head>
<body>
    <header>
        <div class="brand">Gargantua</div>
        <nav>
            <a href="<?= $base_url ?>">Accueil</a>

            <?php if (isset($_SESSION['user'])): ?>
                <?php if (in_array($_SESSION['user']['role'] ?? '', ['Gestionnaire', 'Administrateur'], true)): ?>
                    <a href="<?= $base_url ?>tableau-de-bord">Tableau de bord</a>
                    <a href="<?= $base_url ?>clients">Clients</a>
                <?php endif; ?>

                <a href="<?= $base_url ?>commandes">Commandes</a>
                <a href="<?= $base_url ?>plats">Plats</a>
                <a href="<?= $base_url ?>profil">Profil</a>
                <a href="<?= $base_url ?>deconnexion">Déconnexion</a>
            <?php else: ?>
                <a href="<?= $base_url ?>inscription">Inscription</a>
                <a href="<?= $base_url ?>connexion">Connexion</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>
        <?= $content ?>
    </main>

    <script nonce="<?= $csp_nonce ?>">
        // Évite le double envoi : le bouton est désactivé dès que le formulaire part.
        document.addEventListener('submit', function (event) {
            const bouton = event.target.querySelector('button[type="submit"]');
            if (bouton) {
                bouton.disabled = true;
            }
        });

        // Si on revient sur la page avec « retour », les boutons sont réactivés.
        window.addEventListener('pageshow', function () {
            document.querySelectorAll('button[type="submit"]').forEach(function (bouton) {
                bouton.disabled = false;
            });
        });
    </script>
</body>
</html>
