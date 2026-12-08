<?php
/**
 * @var string $message
 * @var string $base_url
 */
?>
<div class="card">
    <h1>Bienvenue sur Flight PHP</h1>
    <p><?= htmlspecialchars($message) ?></p>
</div>
<div class="card">
    <h2>Étapes suivantes</h2>
    <ol>
        <li>Lancez <code>php runway migrate</code> pour créer la base SQLite et la table <code>posts</code></li>
        <li>Ouvrez <a href="<?= $base_url ?>posts">/posts</a> pour voir l'exemple de modèle</li>
        <li>Ajoutez une route dans <code>app/config/routes.php</code> et un contrôleur dans <code>app/Controller</code></li>
    </ol>
</div>
