<?php
/**
 * @var array<string,string> $erreurs
 * @var array<string,string> $saisie
 * @var bool $succes
 * @var string $base_url
 */
?>
<div class="card etroite">
    <h1>Créer un compte utilisateur</h1>

    <?php if ($succes): ?>
        <p class="alerte succes">Votre compte a bien été créé.</p>
    <?php endif; ?>

    <?php if (isset($erreurs['general'])): ?>
        <p class="alerte erreur"><?= htmlspecialchars($erreurs['general']) ?></p>
    <?php endif; ?>

    <form method="post" action="<?= $base_url ?>inscription" novalidate>
        <div class="champ">
            <label for="login">Login</label>
            <input type="text" id="login" name="login" required
                   value="<?= htmlspecialchars($saisie['login']) ?>">
            <?php if (isset($erreurs['login'])): ?>
                <p class="erreur-champ"><?= htmlspecialchars($erreurs['login']) ?></p>
            <?php endif; ?>
        </div>

        <div class="champ">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" required
                   value="<?= htmlspecialchars($saisie['email']) ?>">
            <?php if (isset($erreurs['email'])): ?>
                <p class="erreur-champ"><?= htmlspecialchars($erreurs['email']) ?></p>
            <?php endif; ?>
        </div>

        <div class="champ">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required minlength="8">
            <p class="muted">8 caractères minimum.</p>
            <?php if (isset($erreurs['password'])): ?>
                <p class="erreur-champ"><?= htmlspecialchars($erreurs['password']) ?></p>
            <?php endif; ?>
        </div>

        <div class="champ">
            <label for="password_confirmation">Confirmer le mot de passe</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
            <?php if (isset($erreurs['password_confirmation'])): ?>
                <p class="erreur-champ"><?= htmlspecialchars($erreurs['password_confirmation']) ?></p>
            <?php endif; ?>
        </div>

        <button type="submit">S'inscrire</button>
    </form>
</div>