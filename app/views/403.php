<?php
/**
 * Accès refusé (erreur 403).
 * Affichée par $app->accesRefuse() : rôle insuffisant (RoleMiddleware)
 * ou commande d'un autre utilisateur (CommandeController).
 *
 * @var string $message  Raison du refus
 * @var string $base_url
 */
?>
<div class="card moyenne">
    <h1>Accès refusé</h1>

    <p class="alerte erreur">Erreur 403 : <?= htmlspecialchars($message) ?></p>

    <p class="muted">Si vous pensez avoir besoin de cet accès, adressez-vous à un administrateur.</p>

    <a class="bouton" href="<?= $base_url ?>">Retour à l'accueil</a>
</div>
