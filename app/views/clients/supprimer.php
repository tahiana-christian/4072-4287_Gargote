<?php
/**
 * @var array<string,mixed> $client
 * @var string|null $erreur
 * @var string $base_url
 */
$id = (int) $client['id'];
?>
<div class="card moyenne">
    <h1>Supprimer un client</h1>

    <?php if ($erreur !== null): ?>
        <p class="alerte erreur"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <p>
        Voulez-vous vraiment supprimer
        <strong><?= htmlspecialchars((string) $client['nom'] . ' ' . (string) $client['prenom']) ?></strong>
        (<?= htmlspecialchars((string) $client['telephone']) ?>) ?
    </p>

    <form class="actions" method="post" action="<?= $base_url ?>clients/<?= $id ?>/supprimer">
        <button type="submit" class="danger">Oui, supprimer</button>
        <a href="<?= $base_url ?>clients/<?= $id ?>">Annuler</a>
    </form>
</div>
