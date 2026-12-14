<?php
/**
 * Mise en page commune.
 * Design adapté du modèle « Sedap » de ThemeWagon (https://themewagon.com/themes/sedap/) :
 * le style est réécrit en CSS simple, sans Tailwind ni fichier externe.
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
        /* Couleurs de Sedap. Le vert et le rouge d'origine (#00b074, #ff5b5b) sont trop clairs
           pour du texte sur fond blanc : on garde une version plus foncée pour le texte et les boutons. */
        :root {
            --fond: #f3f2f7;
            --carte: #ffffff;
            --texte: #333333;
            --doux: #6b6b7b;
            --bordure: #ebeaf1;
            --bordure-champ: #d5d4de;
            --principal: #00b074;        /* décor : point du logo, icônes, barres du graphique */
            --principal-fonce: #007a52;  /* texte et boutons (contraste 5,4 sur blanc) */
            --principal-clair: #e6f7f0;  /* fond des pastilles et survol du menu */
            --bouton: #007a52;
            --lien: #007a52;
            --danger: #d63031;
            --erreur: #c62828;
            --ombre: 0 4px 8px rgba(0, 0, 0, 0.04);
        }
        * { box-sizing: border-box; }
        body {
            display: flex;
            margin: 0;
            font-family: "Barlow", "Segoe UI", Arial, sans-serif;
            font-size: 15px;
            background: var(--fond);
            color: var(--texte);
            line-height: 1.5;
            min-height: 100vh;
        }
        a { color: var(--lien); }

        /* Menu latéral (à la place de l'ancien en-tête) */
        .menu-lateral {
            position: sticky;
            top: 0;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            width: 260px;
            height: 100vh;
            padding: 36px 24px 24px;
            background: var(--carte);
        }
        .brand { font-size: 34px; font-weight: 700; line-height: 1; }
        .brand span { color: var(--principal); }
        .sous-titre { margin: 8px 0 36px; color: var(--doux); font-size: 14px; }
        .menu-lateral nav { display: flex; flex-direction: column; gap: 6px; }
        .menu-lateral nav a {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 11px 16px;
            border-radius: 8px;
            color: var(--doux);
            font-weight: 500;
            text-decoration: none;
        }
        .menu-lateral nav a:hover { background: var(--principal-clair); color: var(--principal-fonce); }
        .menu-lateral nav svg { width: 20px; height: 20px; flex-shrink: 0; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .credit { margin: auto 0 0; color: var(--doux); font-size: 12px; }

        /* Cartes */
        main { flex: 1; min-width: 0; max-width: 1140px; padding: 40px; }
        .card {
            margin: 0 auto 20px;
            padding: 28px 32px;
            background: var(--carte);
            border-radius: 14px;
            box-shadow: var(--ombre);
            overflow-x: auto;
        }
        .card.etroite { max-width: 500px; }
        .card.moyenne { max-width: 600px; }
        h1 { margin: 0 0 20px; font-size: 28px; }
        .titre-ligne { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 16px; }
        .titre-ligne h1 { margin: 0; }
        .muted { color: var(--doux); font-size: 14px; }
        .detail p { margin: 0 0 14px; font-size: 18px; }
        .profil-informations p { margin: 0 0 14px; font-size: 18px; }

        /* Formulaires */
        .champ { margin-bottom: 18px; }
        .champ label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: 600; }
        .champ input, .champ select { width: 100%; height: 44px; padding: 0 16px; border: 1px solid var(--bordure-champ); border-radius: 12px; background: #fdfdfd; font: inherit; color: inherit; }
        .champ input:focus, .champ select:focus { outline: 2px solid var(--principal); outline-offset: 1px; }
        .champ:has(.erreur-champ) input, .champ:has(.erreur-champ) select { border-color: var(--erreur); }
        .champ .muted { margin: 6px 0 0; font-size: 13px; }
        .erreur-champ { margin: 6px 0 0; color: var(--erreur); font-size: 13px; }
        .erreur-champ::before { content: "⚠ "; }
        .etroite form > button { width: 100%; }
        .actions { display: flex; align-items: center; gap: 20px; }

        /* Boutons */
        button, .bouton { display: inline-block; padding: 11px 22px; border: none; border-radius: 12px; background: var(--bouton); color: #fff; font: inherit; font-weight: 600; cursor: pointer; text-decoration: none; }
        button:hover, .bouton:hover { filter: brightness(1.1); }
        .danger { background: var(--danger); }
        .bouton.petit { padding: 5px 16px; font-size: 13px; }
        button:disabled { opacity: 0.6; cursor: wait; }

        /* Commandes */
        h2 { margin: 28px 0 8px; font-size: 20px; }
        .infos p { margin: 0 0 6px; }
        .form-ligne { display: flex; align-items: center; gap: 8px; }
        .form-ligne input { width: 70px; height: 32px; padding: 0 8px; border: 1px solid var(--bordure-champ); border-radius: 8px; font: inherit; }
        .form-ajout { max-width: 420px; }
        .total { margin: 16px 0 0; font-size: 20px; font-weight: 700; text-align: right; }
        .actions-commande { margin-top: 28px; }

        /* Messages : une couleur, mais aussi un symbole, pour ne pas compter sur la couleur seule */
        .alerte { margin: 0 0 20px; padding: 12px 16px; border-radius: 12px; }
        .alerte.succes { background: var(--principal-clair); border: 1px solid var(--principal); color: #0b5a3d; }
        .alerte.succes::before { content: "✓ "; font-weight: 700; }
        .alerte.erreur { background: #fdecec; border: 1px solid var(--erreur); color: #7f1d1d; }
        .alerte.erreur::before { content: "⚠ "; }
        .vide { padding: 40px; border: 1px dashed var(--bordure-champ); border-radius: 12px; background: #fafafc; color: var(--doux); text-align: center; }

        /* Tableaux et pagination */
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th { padding: 12px 16px; border-bottom: 1px solid var(--bordure); color: var(--doux); font-size: 14px; font-weight: 600; text-align: left; }
        td { padding: 12px 16px; border-bottom: 1px solid var(--bordure); }
        tbody tr:hover { background: #fafafc; }
        .nombre { text-align: right; }
        .pagination { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 20px; }
        .pagination a, .pagination .page-actuelle { padding: 6px 12px; border: 1px solid var(--bordure-champ); border-radius: 8px; background: var(--carte); color: var(--texte); font-size: 14px; text-decoration: none; }
        .pagination .page-actuelle { background: var(--bouton); border-color: var(--bouton); color: #fff; font-weight: 700; }

        /* Tableau de bord */
        .indicateurs { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-top: 20px; }
        .indicateur { display: flex; align-items: center; gap: 18px; padding: 20px; border: 1px solid var(--bordure); border-radius: 14px; }
        .indicateur p { margin: 0; }
        .indicateur .libelle { font-weight: 600; }
        .indicateur .valeur { font-size: 30px; font-weight: 700; line-height: 1.2; }
        .pastille { display: flex; flex-shrink: 0; justify-content: center; align-items: center; width: 64px; height: 64px; border-radius: 50%; background: var(--principal-clair); }
        .pastille svg { width: 28px; height: 28px; fill: none; stroke: var(--principal-fonce); stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .form-periode { display: flex; flex-wrap: wrap; align-items: flex-start; gap: 16px; }
        .form-periode .champ { width: 180px; margin-bottom: 0; }
        .form-periode button { margin-top: 27px; }
        .form-periode > a { margin-top: 38px; }
        .graphique { display: block; width: 100%; height: auto; margin-top: 12px; }
        .graphique rect { fill: var(--principal); }
        .graphique .axe { stroke: var(--bordure-champ); }
        .graphique text { font-size: 11px; fill: var(--doux); text-anchor: middle; }
        details { margin-top: 12px; }
        summary { cursor: pointer; color: var(--lien); }

        /* Accueil : raccourcis */
        .bienvenue h1 { margin-bottom: 4px; }
        .raccourcis { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-top: 24px; }
        .raccourcis a { padding: 18px 20px; border: 1px solid var(--bordure); border-radius: 14px; color: var(--texte); font-weight: 600; text-decoration: none; }
        .raccourcis a:hover { border-color: var(--principal); background: var(--principal-clair); }
        .raccourcis span { display: block; color: var(--doux); font-size: 13px; font-weight: 400; }

        /* Pages de connexion et d'inscription */
        .page-auth { display: flex; flex-wrap: wrap; align-items: stretch; gap: 24px; }
        .page-auth .card { flex: 1 1 360px; margin: 0; }
        .panneau-accueil { flex: 1 1 300px; padding: 36px; border-radius: 14px; background: var(--principal-fonce); color: #fff; }
        .panneau-accueil .marque { margin: 0; font-size: 34px; font-weight: 700; line-height: 1; }
        .panneau-accueil .marque span { color: #ffd166; }
        .panneau-accueil h2 { margin: 48px 0 12px; font-size: 26px; }
        .panneau-accueil p { margin: 0; }

        /* Téléphone : le menu passe au-dessus du contenu */
        @media (max-width: 900px) {
            body { display: block; }
            .menu-lateral { position: static; width: auto; height: auto; padding: 20px; }
            .sous-titre { margin-bottom: 16px; }
            .menu-lateral nav { flex-direction: row; flex-wrap: wrap; }
            .menu-lateral nav a { padding: 8px 12px; }
            .credit { margin-top: 12px; }
            main { padding: 20px; }
            .card { padding: 20px; }
        }
    </style>
</head>
<body>
    <aside class="menu-lateral">
        <div class="brand">Gargantua<span>.</span></div>
        <p class="sous-titre">Gestion de la gargote</p>

        <nav>
            <a href="<?= $base_url ?>">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 11l9-7 9 7v9a1 1 0 0 1-1 1h-5v-6h-6v6H4a1 1 0 0 1-1-1z"></path></svg>
                Accueil
            </a>

            <?php if (isset($_SESSION['user'])): ?>
                <?php if (in_array($_SESSION['user']['role'] ?? '', ['Gestionnaire', 'Administrateur'], true)): ?>
                    <a href="<?= $base_url ?>tableau-de-bord">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20V11M10 20V4M16 20v-7M2 20h20"></path></svg>
                        Tableau de bord
                    </a>
                    <a href="<?= $base_url ?>clients">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM2 21c0-4 3-6 7-6s7 2 7 6M16 3.5a4 4 0 0 1 0 7M18 15c2.5.5 4 2.5 4 6"></path></svg>
                        Clients
                    </a>
                <?php endif; ?>

                <a href="<?= $base_url ?>commandes">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 6h12M8 12h12M8 18h12M3 6h1M3 12h1M3 18h1"></path></svg>
                    Commandes
                </a>
                <a href="<?= $base_url ?>plats">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 11h18a9 9 0 0 1-18 0zM9 7c0-2 2-2 2-4M14 7c0-2 2-2 2-4"></path></svg>
                    Plats
                </a>
                <a href="<?= $base_url ?>profil">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 21c0-4 4-6 8-6s8 2 8 6"></path></svg>
                    Profil
                </a>
                <a href="<?= $base_url ?>deconnexion">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 4h4a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1h-4M10 17l5-5-5-5M15 12H3"></path></svg>
                    Déconnexion
                </a>
            <?php else: ?>
                <a href="<?= $base_url ?>inscription">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM2 21c0-4 4-6 8-6M19 14v6M16 17h6"></path></svg>
                    Inscription
                </a>
                <a href="<?= $base_url ?>connexion">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 4H5a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h4M14 17l5-5-5-5M19 12H8"></path></svg>
                    Connexion
                </a>
            <?php endif; ?>
        </nav>

        <p class="credit">Design adapté de <a href="https://themewagon.com/themes/sedap/">Sedap</a> par ThemeWagon</p>
    </aside>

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
