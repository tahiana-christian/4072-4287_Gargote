<?php
/**
 * @var array<int,mixed> $clients
 * @var int $total
 * @var int $page
 * @var int $nbPages
 * @var bool $efface
 * @var string $base_url
 */
?>
<div class="card">
    <div class="titre-ligne">
        <h1>Clients supprimés</h1>
        <a href="<?= $base_url ?>clients">Retour aux clients</a>
    </div>

    <?php if ($efface): ?>
        <p class="alerte succes">Le client a été supprimé définitivement.</p>
    <?php endif; ?>

    <?php if ($total === 0): ?>
        <p class="vide">Aucun client supprimé. Les clients supprimés depuis la liste des clients apparaissent ici.</p>
    <?php else: ?>
        <p class="muted"><?= $total ?> client(s) supprimé(s)</p>
        <table>
            <thead>
                <tr><th>Nom</th><th>Téléphone</th><th>Supprimé le</th><th class="col-action large">Action</th></tr>
            </thead>
            <tbody>
                <?php foreach ($clients as $client): ?>
                    <tr>
                        <td><?= htmlspecialchars($client['nom'] . ' ' . $client['prenom']) ?></td>
                        <td><?= htmlspecialchars((string) $client['telephone']) ?></td>
                        <td><?= htmlspecialchars((string) $client['deleted_at']) ?></td>
                        <td>
                            <a class="bouton danger petit" href="<?= $base_url ?>clients/<?= (int) $client['id'] ?>/supprimer-definitivement">Supprimer définitivement</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php $this->render('partials/pagination', ['page' => $page, 'nbPages' => $nbPages, 'lien' => 'clients/supprimes']); ?>
    <?php endif; ?>
</div>
