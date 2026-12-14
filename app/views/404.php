<?php
/**
 * Page introuvable (erreur 404).
 * Affichée par $app->notFound() : adresse inexistante ou identifiant inconnu (ex : /clients/999).
 *
 * @var string $base_url
 */
?>
<div class="card moyenne">
    <h1>Page introuvable</h1>

    <p class="alerte erreur">Erreur 404 : cette page n'existe pas ou l'élément demandé n'existe plus.</p>

    <p class="muted">Vérifiez l'adresse, ou repartez depuis l'accueil.</p>

    <a class="bouton" href="<?= $base_url ?>">Retour à l'accueil</a>
</div>
