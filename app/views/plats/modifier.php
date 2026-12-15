<?php
/**
 * @var array<string,string> $erreurs
 * @var array<string,string> $saisie
 * @var bool $succes
 * @var array<int,mixed> $categories
 * @var string $base_url
 */
?>

<div class="card etroite">
    <h1>Modifier <?= htmlspecialchars($saisie['nom_plat']) ?></h1>


    <form method="post" action="<?= $base_url ?>plats" novalidate>

        <div class="champ">
            <label for="stock">Stock</label>

            <input type="number" id="stock" name="stock" 
                value="<?= htmlspecialchars($saisie['quantite']) ?>">

        </div>

        <div class="champ">
            <label for="prix">Prix (Ar)</label>

            <input type="number" id="prix" name="prix" 
                value="<?= htmlspecialchars($saisie['prix']) ?>">

        </div>

        <div class="champ">
            <label for="id_categorie">Catégorie</label>

            <select name="id_categorie" id="id_categorie">

                <?php foreach ($categories as $categorie): ?>
                    <option
                        value="<?= (int) $categorie['id'] ?>"
                        <?= $saisie['id_categorie'] === (string) $categorie['id'] ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($categorie['nom_categorie']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

        </div>

        <button type="submit">Modifier le plat</button>
        <a href="<?= $base_url ?>plats">Retour à la liste des plats</a>
    </form>
</div>