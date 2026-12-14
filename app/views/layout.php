<?php
/**
 * Mise en page commune.
 * Design adapté du modèle « Sedap » de ThemeWagon (https://themewagon.com/themes/sedap/) :
 * le style est dans public/assets/css/styles.css (CSS simple, sans Tailwind).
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
    <link rel="stylesheet" href="<?= $base_url ?>assets/css/styles.css">
</head>
<body>
    <aside class="menu-lateral">
        <div class="haut-menu">
            <div class="brand">Gargantua<span>.</span></div>
            <!-- Visible seulement sur petit écran : affiche ou cache les liens -->
            <button type="button" class="bouton-menu" aria-expanded="false" aria-controls="menu-principal">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"></path></svg>
                Menu
            </button>
        </div>
        <p class="sous-titre">Gestion de la gargote</p>

        <nav id="menu-principal">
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

        // Téléphone : le bouton « Menu » ouvre ou ferme la liste des liens.
        const boutonMenu = document.querySelector('.bouton-menu');
        boutonMenu.addEventListener('click', function () {
            const ouvert = document.querySelector('.menu-lateral').classList.toggle('ouvert');
            boutonMenu.setAttribute('aria-expanded', ouvert ? 'true' : 'false');
        });
    </script>
</body>
</html>
