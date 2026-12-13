<?php
/**
 * @var array<string,string> $erreurs
 * @var array<string,string> $saisie
 * @var bool $succes
 * @var string $base_url
 */
?>
<div class="card etroite">
    <h1>Créer un compte client</h1>

    <?php if ($succes): ?>
        <p class="alerte succes">Votre compte a bien été créé.</p>
    <?php endif; ?>

    <?php if (isset($erreurs['general'])): ?>
        <p class="alerte erreur"><?= htmlspecialchars($erreurs['general']) ?></p>
    <?php endif; ?>

    <form method="post" action="<?= $base_url ?>clients" novalidate>
        <div class="champ">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" required
                   value="<?= htmlspecialchars($saisie['nom']) ?>">
            <?php if (isset($erreurs['nom'])): ?>
                <p class="erreur-champ"><?= htmlspecialchars($erreurs['nom']) ?></p>
            <?php endif; ?>
        </div>

        <div class="champ">
            <label for="prenom">Prenom</label>
            <input type="text" id="prenom" name="prenom" required
                   value="<?= htmlspecialchars($saisie['prenom']) ?>">
            <?php if (isset($erreurs['prenom'])): ?>
                <p class="erreur-champ"><?= htmlspecialchars($erreurs['prenom']) ?></p>
            <?php endif; ?>
        </div>

        <div class="champ">
            <label for="telephone">Telephone</label>
            <input type="tel" id="telephone" name="telephone" required
                value="<?= htmlspecialchars($saisie['telephone']) ?>">
            <?php if (isset($erreurs['telephone'])): ?>
                <p class="erreur-champ"><?= htmlspecialchars($erreurs['telephone']) ?></p>
            <?php endif; ?>
        </div>

        <button type="submit">S'inscrire</button>
        <a href="<?= $base_url ?>clients">Retour à la liste des clients</a>
    </form>
</div>
