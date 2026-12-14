<?php
/**
 * Page d'accueil : un message de bienvenue et des raccourcis selon le rôle.
 * Les raccourcis ne sont que des liens : chaque page vérifie elle-même les droits.
 *
 * @var string $message
 * @var string $base_url
 */

$role = $_SESSION['user']['role'] ?? 'Visiteur';
$gestion = in_array($role, ['Gestionnaire', 'Administrateur'], true);
?>
<div class="card bienvenue">
    <?php if (isset($_SESSION['user'])): ?>
        <h1>Bonjour, <?= htmlspecialchars((string) $_SESSION['user']['login']) ?></h1>
        <p class="muted">Bienvenue sur Gargantua. Que voulez-vous faire ?</p>

        <div class="raccourcis">
            <a href="<?= $base_url ?>commandes/nouvelle">Nouvelle commande<span>Prendre la commande d'un client</span></a>
            <a href="<?= $base_url ?>commandes">Commandes<span><?= $gestion ? 'Toutes les commandes' : 'Vos commandes' ?></span></a>
            <a href="<?= $base_url ?>plats">Plats<span>La carte et les prix</span></a>
            <?php if ($gestion): ?>
                <a href="<?= $base_url ?>tableau-de-bord">Tableau de bord<span>Ventes et commandes en attente</span></a>
                <a href="<?= $base_url ?>clients">Clients<span>Liste et fiches des clients</span></a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <h1>Bienvenue sur Gargantua</h1>
        <p class="muted">L'application de gestion de la gargote : clients, plats et commandes.</p>

        <div class="raccourcis">
            <a href="<?= $base_url ?>connexion">Se connecter<span>Vous avez déjà un compte</span></a>
            <a href="<?= $base_url ?>inscription">Créer un compte<span>Première visite</span></a>
        </div>
    <?php endif; ?>
</div>