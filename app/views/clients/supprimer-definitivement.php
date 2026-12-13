<?php
/**
 * @var array<string,mixed> $client
 * @var string|null $erreur
 * @var string $base_url
 */
$id = (int) $client['id'];
?>
<div class="card moyenne">
    <h1>Supprimer définitivement un client</h1>

    <?php if ($erreur !== null): ?>
        <p class="alerte erreur"><?= htmlspecialchars($erreur) ?></p>
        <p><a href="<?= $base_url ?>clients/supprimes">Retour aux clients supprimés</a></p>
    <?php else: ?>
        <p>
            Voulez-vous vraiment effacer
            <strong><?= htmlspecialchars((string) $client['nom'] . ' ' . (string) $client['prenom']) ?></strong>
            (<?= htmlspecialchars((string) $client['telephone']) ?>) ?
        </p>
        <p class="muted">Le client et son historique seront effacés de la base. Cette action est irréversible.</p>

        <form class="actions" method="post" action="<?= $base_url ?>clients/<?= $id ?>/supprimer-definitivement">
            <button type="submit" class="danger">Oui, supprimer définitivement</button>
            <a href="<?= $base_url ?>clients/supprimes">Annuler</a>
        </form>
    <?php endif; ?>
</div>
