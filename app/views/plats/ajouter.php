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
    <h1>Ajouter un plat</h1>

    <?php if ($succes): ?>
        <p class="alerte succes">Votre plat a bien été ajouté.</p>
    <?php endif; ?>

    <?php if (isset($erreurs['general'])): ?>
        <p class="alerte erreur">
            <?= htmlspecialchars($erreurs['general']) ?>
        </p>
    <?php endif; ?>

    <form method="post" action="<?= $base_url ?>plats" novalidate>

        <div class="champ">
            <label for="nom_plat">Nom du plat</label>

            <input type="text" id="nom_plat" name="nom_plat" required 
                value="<?= htmlspecialchars($saisie['nom_plat']) ?>">

            <?php if (isset($erreurs['nom_plat'])): ?>
                <p class="erreur-champ">
                    <?= htmlspecialchars($erreurs['nom_plat']) ?>
                </p>
            <?php endif; ?>
        </div>

        <div class="champ">
            <label for="prix">Prix (Ar)</label>

            <input type="number" id="prix" name="prix" required
                value="<?= htmlspecialchars($saisie['prix']) ?>">

            <?php if (isset($erreurs['prix'])): ?>
                <p class="erreur-champ">
                    <?= htmlspecialchars($erreurs['prix']) ?>
                </p>
            <?php endif; ?>
        </div>

        <div class="champ">
            <label for="id_categorie">Catégorie</label>

            <select name="id_categorie" id="id_categorie" required>

                <?php foreach ($categories as $categorie): ?>
                    <option
                        value="<?= (int) $categorie['id'] ?>"
                        <?= $saisie['id_categorie'] === (string) $categorie['id'] ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($categorie['nom_categorie']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <?php if (isset($erreurs['id_categorie'])): ?>
                <p class="erreur-champ">
                    <?= htmlspecialchars($erreurs['id_categorie']) ?>
                </p>
            <?php endif; ?>
        </div>

        <button type="submit">Ajouter le plat</button>
        <a href="<?= $base_url ?>plats">Retour à la liste des plats</a>
    </form>
</div>