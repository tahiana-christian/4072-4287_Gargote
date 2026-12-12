<?php
/**
 * @var array<string,mixed> $client
 * @var bool $modifie
 * @var string $base_url
 */
?>
<div class="card moyenne detail">
    <?php if ($modifie): ?>
        <p class="alerte succes">Le client a bien été modifié.</p>
    <?php endif; ?>

    <p>Nom : <?= htmlspecialchars((string) $client['nom']) ?></p>
    <p>Prenom : <?= htmlspecialchars((string) $client['prenom']) ?> <br></p>
    <p>Tel : <?= htmlspecialchars((string) $client['telephone']) ?></p>

    <div class="actions">
        <a class="bouton" href="<?= $base_url ?>clients/<?= (int) $client['id'] ?>/modifier">Modifier</a>
        <?php if (in_array($_SESSION['user']['role'] ?? '', ['Gestionnaire', 'Administrateur'], true)): ?>
            <a class="bouton danger" href="<?= $base_url ?>clients/<?= (int) $client['id'] ?>/supprimer">Supprimer</a>
        <?php endif; ?>
    </div>
</div>
