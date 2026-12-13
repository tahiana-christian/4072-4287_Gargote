<?php
/**
 * @var array<string,mixed> $commande
 * @var array<int,mixed> $lignes
 * @var array<int,mixed> $plats
 * @var array<string,string> $erreurs
 * @var array<string,string> $saisie
 * @var string|null $message
 * @var bool $peutGerer
 * @var string $base_url
 */
$id = (int) $commande['id'];
$url = $base_url . 'commandes/' . $id;
$modifiable = $commande['nom_etat'] === 'Brouillon';
?>
<div class="card">
    <div class="titre-ligne">
        <h1>Commande n° <?= $id ?></h1>
        <a href="<?= $base_url ?>commandes">Retour aux commandes</a>
    </div>

    <?php if ($message !== null): ?>
        <p class="alerte succes"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <?php if (isset($erreurs['general'])): ?>
        <p class="alerte erreur"><?= htmlspecialchars($erreurs['general']) ?></p>
    <?php endif; ?>

    <div class="infos">
        <p><strong>Client :</strong> <?= htmlspecialchars($commande['nom'] . ' ' . $commande['prenom']) ?> (<?= htmlspecialchars((string) $commande['telephone']) ?>)</p>
        <p><strong>Table :</strong> <?= (int) $commande['numero_table'] ?></p>
        <p><strong>Serveur :</strong> <?= htmlspecialchars((string) $commande['login']) ?></p>
        <p><strong>Date :</strong> <?= htmlspecialchars((string) $commande['date_commande']) ?></p>
        <p><strong>Statut :</strong> <?= htmlspecialchars((string) $commande['nom_etat']) ?></p>
    </div>

    <h2>Plats commandés</h2>

    <?php if ($lignes === []): ?>
        <p class="vide">Aucun plat dans cette commande.<?= $modifiable ? ' Ajoutez-en un avec le formulaire ci-dessous.' : '' ?></p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Plat</th><th class="nombre">Prix unitaire (Ar)</th><th>Quantité</th>
                    <th class="nombre">Sous-total (Ar)</th>
                    <?php if ($modifiable): ?><th>Action</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lignes as $ligne): ?>
                    <tr>
                        <td><?= htmlspecialchars((string) $ligne['nom_plat']) ?></td>
                        <td class="nombre"><?= number_format((float) $ligne['prix_unitaire'], 0, ',', ' ') ?></td>
                        <td>
                            <?php if ($modifiable): ?>
                                <form class="form-ligne" method="post" action="<?= $url ?>/lignes/<?= (int) $ligne['id'] ?>/modifier">
                                    <input type="number" name="quantite" min="1" max="99" required
                                           value="<?= (int) $ligne['quantite'] ?>" aria-label="Quantité">
                                    <button type="submit" class="bouton petit">Modifier</button>
                                </form>
                            <?php else: ?>
                                <?= (int) $ligne['quantite'] ?>
                            <?php endif; ?>
                        </td>
                        <td class="nombre"><?= number_format((float) $ligne['sous_total'], 0, ',', ' ') ?></td>
                        <?php if ($modifiable): ?>
                            <td>
                                <form method="post" action="<?= $url ?>/lignes/<?= (int) $ligne['id'] ?>/supprimer">
                                    <button type="submit" class="bouton petit danger">Retirer</button>
                                </form>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <p class="total">Total : <?= number_format((float) $commande['total'], 0, ',', ' ') ?> Ar</p>

    <?php if ($modifiable): ?>
        <h2>Ajouter un plat</h2>
        <form class="form-ajout" method="post" action="<?= $url ?>/lignes" novalidate>
            <div class="champ">
                <label for="id_plat">Plat</label>
                <select id="id_plat" name="id_plat" required>
                    <option value="">Choisir un plat</option>
                    <?php foreach ($plats as $plat): ?>
                        <option value="<?= (int) $plat['id'] ?>" <?= $saisie['id_plat'] === (string) $plat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars((string) $plat['nom_plat']) ?> (<?= number_format((float) $plat['prix'], 0, ',', ' ') ?> Ar)
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($erreurs['id_plat'])): ?>
                    <p class="erreur-champ"><?= htmlspecialchars($erreurs['id_plat']) ?></p>
                <?php endif; ?>
            </div>

            <div class="champ">
                <label for="quantite">Quantité</label>
                <input type="number" id="quantite" name="quantite" min="1" max="99" required
                       value="<?= htmlspecialchars($saisie['quantite']) ?>">
                <?php if (isset($erreurs['quantite'])): ?>
                    <p class="erreur-champ"><?= htmlspecialchars($erreurs['quantite']) ?></p>
                <?php endif; ?>
            </div>

            <button type="submit">Ajouter</button>
        </form>
    <?php endif; ?>

    <div class="actions actions-commande">
        <?php if ($commande['nom_etat'] === 'Brouillon'): ?>
            <form method="post" action="<?= $url ?>/valider">
                <button type="submit">Valider la commande</button>
            </form>
        <?php elseif ($commande['nom_etat'] === 'Validée'): ?>
            <form method="post" action="<?= $url ?>/livrer">
                <button type="submit">Marquer comme livrée</button>
            </form>
        <?php endif; ?>

        <?php if ($peutGerer && in_array($commande['nom_etat'], ['Brouillon', 'Validée'], true)): ?>
            <a class="bouton danger" href="<?= $url ?>/annuler">Annuler la commande</a>
        <?php endif; ?>
    </div>
</div>
