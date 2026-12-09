<?php
/**
 * @var array<string,mixed> $client
 * @var string $base_url
 */
?>
<div class="card">
    <p>Nom : <?= htmlspecialchars((string) $client['nom']) ?></p>
    <p>Prenom : <?= htmlspecialchars((string) $client['prenom']) ?> <br></p>
    <p>Tel : <?= htmlspecialchars((string) $client['telephone']) ?></p>
</div>