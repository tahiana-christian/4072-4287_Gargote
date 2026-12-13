<?php
/**
 * @var array<string,mixed> $commande
 * @var string $base_url
 */
$id = (int) $commande['id'];
?>
<div class="card moyenne">
    <h1>Annuler une commande</h1>

    <p>
        Voulez-vous vraiment annuler la commande <strong>n° <?= $id ?></strong>
        de <strong><?= htmlspecialchars($commande['nom'] . ' ' . $commande['prenom']) ?></strong>
        (total : <?= number_format((float) $commande['total'], 0, ',', ' ') ?> Ar) ?
    </p>
    <p class="muted">La commande reste enregistrée avec le statut « Annulée ». Elle ne pourra plus être modifiée.</p>

    <form class="actions" method="post" action="<?= $base_url ?>commandes/<?= $id ?>/annuler">
        <button type="submit" class="danger">Oui, annuler la commande</button>
        <a href="<?= $base_url ?>commandes/<?= $id ?>">Non, revenir</a>
    </form>
</div>
