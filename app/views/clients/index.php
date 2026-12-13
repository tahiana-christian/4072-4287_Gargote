<?php
/**
 * @var array<int,mixed> $clients
 * @var int $total
 * @var int $page
 * @var int $nbPages
 * @var bool $supprime
 * @var string $base_url
 */
?>
<div class="card">
    <div class="titre-ligne">
        <h1>Clients</h1>
        <a class="bouton" href="<?= $base_url ?>inscription/client">Ajouter client</a>
    </div>

    <?php if (($_SESSION['user']['role'] ?? '') === 'Administrateur'): ?>
        <p><a href="<?= $base_url ?>clients/supprimes">Voir les clients supprimés</a></p>
    <?php endif; ?>

    <?php if ($supprime): ?>
        <p class="alerte succes">Le client a bien été supprimé.</p>
    <?php endif; ?>

    <?php if ($total === 0): ?>
        <p class="vide">Aucun client enregistré pour le moment.</p>
    <?php else: ?>
        <p class="muted"><?= $total ?> client(s) au total</p>
        <table>
            <thead>
                <tr><th>Nom</th><th style="width: 220px">Action</th></tr>
            </thead>
            <tbody>
                <?php $peutSupprimer = ($_SESSION['user']['role'] ?? '') === 'Administrateur'; ?>
                <?php foreach ($clients as $client): ?>
                    <tr>
                        <td><a href="<?= $base_url ?>clients/<?= $client['id'] ?>"><?= htmlspecialchars($client['nom']) ?></a></td>
                        <td>
                            <?php if ($peutSupprimer): ?>
                                <a class="bouton danger petit" href="<?= $base_url ?>clients/<?= $client['id'] ?>/supprimer">Supprimer</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php $this->render('partials/pagination', ['page' => $page, 'nbPages' => $nbPages, 'lien' => 'clients']); ?>
    <?php endif; ?>
</div>