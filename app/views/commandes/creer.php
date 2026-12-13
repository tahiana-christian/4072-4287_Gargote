<?php
/**
 * @var array<int,mixed> $clients
 * @var array<int,mixed> $tables
 * @var array<string,string> $erreurs
 * @var array<string,string> $saisie
 * @var string $base_url
 */
?>
<div class="card etroite">
    <h1>Nouvelle commande</h1>

    <?php if (isset($erreurs['general'])): ?>
        <p class="alerte erreur"><?= htmlspecialchars($erreurs['general']) ?></p>
    <?php endif; ?>

    <?php if ($clients === []): ?>
        <p class="vide">Aucun client actif. Un gestionnaire doit d'abord ajouter un client.</p>
    <?php else: ?>
        <form method="post" action="<?= $base_url ?>commandes" novalidate>
            <div class="champ">
                <label for="id_client">Client</label>
                <select id="id_client" name="id_client" required>
                    <option value="">Choisir un client</option>
                    <?php foreach ($clients as $client): ?>
                        <option value="<?= (int) $client['id'] ?>" <?= $saisie['id_client'] === (string) $client['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($client['nom'] . ' ' . $client['prenom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($erreurs['id_client'])): ?>
                    <p class="erreur-champ"><?= htmlspecialchars($erreurs['id_client']) ?></p>
                <?php endif; ?>
            </div>

            <div class="champ">
                <label for="id_table">Table</label>
                <select id="id_table" name="id_table" required>
                    <option value="">Choisir une table</option>
                    <?php foreach ($tables as $table): ?>
                        <option value="<?= (int) $table['id'] ?>" <?= $saisie['id_table'] === (string) $table['id'] ? 'selected' : '' ?>>
                            Table <?= (int) $table['numero_table'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($erreurs['id_table'])): ?>
                    <p class="erreur-champ"><?= htmlspecialchars($erreurs['id_table']) ?></p>
                <?php endif; ?>
            </div>

            <button type="submit">Créer la commande</button>
        </form>
    <?php endif; ?>

    <p class="muted"><a href="<?= $base_url ?>commandes">Retour aux commandes</a></p>
</div>
