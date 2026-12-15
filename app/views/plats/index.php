<?php
/**
 * @var array<int,mixed> $categories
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

    <div class="champ">
        <label for="recherche">Rechercher un plat</label>
        <input type="text" id="recherche" placeholder="Nom du plat">
    </div>

    <div class="champ">
        <label for="categorie">Catégorie</label>

        <select id="categorie">
            <option value="0">Toutes les catégories</option>

            <?php foreach ($categories as $categorie): ?>
                <option value="<?= (int) $categorie['id'] ?>">
                    <?= htmlspecialchars($categorie['nom_categorie']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="champ">
        <label for="tri">Trier par</label>

        <select id="tri">
            <option value="nom_asc">Nom (A à Z)</option>
            <option value="nom_desc">Nom (Z à A)</option>
            <option value="prix_asc">Prix croissant</option>
            <option value="prix_desc">Prix décroissant</option>
        </select>
    </div>

    <p id="nombre-plats" class="muted"></p>

    <table>
        <thead>
            <tr>
                <th>Plat</th>
                <th>Disponible</th>
                <th>Catégorie</th>
                <th class="nombre">Prix (Ar)</th>
            </tr>
        </thead>

        <tbody id="liste-plats"
               data-url="<?= $base_url ?>api/plats">

        </tbody>
    </table>

    <p id="message-plats" class="vide" hidden></p>
</div>

<script
    src="<?= $base_url ?>assets/js/plats.js" defer
    nonce="<?= htmlspecialchars($csp_nonce, ENT_QUOTES, 'UTF-8') ?>">
</script>