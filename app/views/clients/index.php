<?php
/**
 * @var array<int,mixed> $clients
 * @var int $total
 * @var int $page
 * @var int $nbPages
 * @var string $base_url
 */
?>
<div class="card">
    <h1>Clients</h1>

    <?php if ($total === 0): ?>
        <p class="vide">Aucun client enregistré pour le moment.</p>
    <?php else: ?>
        <p class="muted"><?= $total ?> client(s) au total</p>
        <table>
            <thead>
                <tr><th>Nom</th><th>Prénom</th><th>Téléphone</th></tr>
            </thead>
            <tbody>
                <?php foreach ($clients as $client): ?>
                    <tr>
                        <td><?= htmlspecialchars($client['nom']) ?></td>
                        <td><?= htmlspecialchars((string) $client['prenom']) ?></td>
                        <td><?= htmlspecialchars((string) $client['telephone']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php $this->render('partials/pagination', ['page' => $page, 'nbPages' => $nbPages, 'lien' => 'clients']); ?>
    <?php endif; ?>
</div>