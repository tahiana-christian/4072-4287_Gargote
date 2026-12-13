<?php
/**
 * @var array<int,mixed> $commandes
 * @var int $total
 * @var int $page
 * @var int $nbPages
 * @var bool $toutes
 * @var string $base_url
 */
?>
<div class="card">
    <div class="titre-ligne">
        <h1>Commandes</h1>
        <a class="bouton" href="<?= $base_url ?>commandes/nouvelle">Nouvelle commande</a>
    </div>

    <p class="muted"><?= $toutes ? 'Toutes les commandes' : 'Vos commandes' ?> : <?= $total ?> au total</p>

    <?php if ($total === 0): ?>
        <p class="vide">Aucune commande pour le moment. Cliquez sur « Nouvelle commande » pour en créer une.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>N°</th><th>Date</th><th>Client</th><th>Table</th>
                    <th>Serveur</th><th>Statut</th><th class="nombre">Total (Ar)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($commandes as $commande): ?>
                    <tr>
                        <td><a href="<?= $base_url ?>commandes/<?= (int) $commande['id'] ?>">n° <?= (int) $commande['id'] ?></a></td>
                        <td><?= htmlspecialchars((string) $commande['date_commande']) ?></td>
                        <td><?= htmlspecialchars($commande['nom'] . ' ' . $commande['prenom']) ?></td>
                        <td><?= (int) $commande['numero_table'] ?></td>
                        <td><?= htmlspecialchars((string) $commande['login']) ?></td>
                        <td><?= htmlspecialchars((string) $commande['nom_etat']) ?></td>
                        <td class="nombre"><?= number_format((float) $commande['total'], 0, ',', ' ') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php $this->render('partials/pagination', ['page' => $page, 'nbPages' => $nbPages, 'lien' => 'commandes']); ?>
    <?php endif; ?>
</div>
