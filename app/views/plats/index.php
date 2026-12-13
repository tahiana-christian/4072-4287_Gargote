<?php
/**
 * @var array<int,mixed> $plats
 * @var int $total
 * @var int $page
 * @var int $nbPages
 * @var string $base_url
 */
?>
<div class="card">
    <h1>Plats</h1>
    <?php if (in_array($_SESSION['user']['role'] ?? '', ['Gestionnaire', 'Administrateur'], true)): ?>
        <a class="bouton" href="<?= $base_url ?>ajout/plat">Ajouter plat</a>
    <?php endif; ?>

    <?php if ($total === 0): ?>
        <p class="vide">Aucun plat enregistré pour le moment.</p>
    <?php else: ?>
        <p class="muted"><?= $total ?> plat(s) au total</p>
        <table>
            <thead>
                <tr><th>Plat</th><th>Catégorie</th><th class="nombre">Prix (Ar)</th></tr>
            </thead>
            <tbody>
                <?php foreach ($plats as $plat): ?>
                    <tr>
                        <td><?= htmlspecialchars($plat['nom_plat']) ?></td>
                        <td><?= htmlspecialchars($plat['nom_categorie']) ?></td>
                        <td class="nombre"><?= number_format((float) $plat['prix'], 0, ',', ' ') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php $this->render('partials/pagination', ['page' => $page, 'nbPages' => $nbPages, 'lien' => 'plats']); ?>
    <?php endif; ?>
</div>