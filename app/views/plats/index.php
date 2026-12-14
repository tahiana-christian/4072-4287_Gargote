<?php
/**
 * @var array<int,mixed> $plats
 * @var array<int,mixed> $categories
 * @var int $total
 * @var int $page
 * @var int $nbPages
 * @var int $id_categorie
 * @var string $recherche
 * @var string $tri
 * @var string $base_url
 */
?>

<div class="card">
    <div class="titre-ligne">
        <h1>Plats</h1>

        <?php if (in_array($_SESSION['user']['role'] ?? '', ['Gestionnaire', 'Administrateur'], true)): ?>
            <a class="bouton" href="<?= $base_url ?>ajout/plat">Ajouter plat</a>
        <?php endif; ?>
    </div>

    <form method="get" action="<?= $base_url ?>plats">

        <div class="champ">
            <label for="recherche">Rechercher un plat</label>
            <input type="text" id="recherche" name="recherche" placeholder="Nom du plat..." 
             value="<?= htmlspecialchars($recherche) ?>">
        </div>

        <div class="champ">
            <label for="categorie">Catégorie</label>

            <select name="categorie" id="categorie">
                <option value="0">Toutes les catégories</option>

                <?php foreach ($categories as $categorie): ?>
                    <option
                        value="<?= (int) $categorie['id'] ?>"
                        <?= $id_categorie === (int) $categorie['id'] ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($categorie['nom_categorie']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="champ">
            <label for="tri">Trier par</label>

            <select name="tri" id="tri">
                <option value="nom_asc" <?= $tri === 'nom_asc' ? 'selected' : '' ?>>
                    Nom (A à Z)
                </option>

                <option value="nom_desc" <?= $tri === 'nom_desc' ? 'selected' : '' ?>>
                    Nom (Z à A)
                </option>

                <option value="prix_asc" <?= $tri === 'prix_asc' ? 'selected' : '' ?>>
                    Prix croissant
                </option>

                <option value="prix_desc" <?= $tri === 'prix_desc' ? 'selected' : '' ?>>
                    Prix décroissant
                </option>
            </select>
        </div>

        <button type="submit">Appliquer</button>

        <a href="<?= $base_url ?>plats">Réinitialiser</a>
    </form>

    <?php if ($total === 0): ?>

        <p class="vide">Aucun plat ne correspond à votre recherche.</p>

    <?php else: ?>

        <p class="muted"><?= $total ?> plat(s) trouvé(s)</p>

        <table>
            <thead>
                <tr>
                    <th>Plat</th>
                    <th>Disponible</th>
                    <th>Catégorie</th>
                    <th class="nombre">Prix (Ar)</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($plats as $plat): ?>
                    <tr>
                        <td><?= htmlspecialchars($plat['nom_plat']) ?></td>
                        <td><?= htmlspecialchars($plat['quantite']) ?></td>
                        <td><?= htmlspecialchars($plat['nom_categorie']) ?></td>
                        <td class="nombre">
                            <?= number_format((float) $plat['prix'], 0, ',', ' ') ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php
        $this->render('partials/pagination', [
            'page' => $page,
            'nbPages' => $nbPages,
            'lien' => 'plats'
        ]);
        ?>

    <?php endif; ?>
</div>