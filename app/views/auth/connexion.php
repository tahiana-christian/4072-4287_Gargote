<?php
/**
 * Page de connexion : VUE UNIQUEMENT (aucun traitement n'existe encore).
 *
 * @var string|null $erreur  Message à afficher si la connexion échoue (fourni plus tard par le contrôleur)
 * @var string|null $login   Login saisi, pour le réafficher après une erreur
 * @var string $base_url
 */
?>
<div class="card etroite">
    <h1>Connexion</h1>

    <?php if (!empty($erreur)): ?>
        <p class="alerte erreur"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <form method="post" action="<?= $base_url ?>connexion">
        <div class="champ">
            <label for="login">Login</label>
            <input type="text" id="login" name="login" required autocomplete="username"
                   value="<?= htmlspecialchars($login ?? '') ?>">
        </div>

        <div class="champ">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required autocomplete="current-password">
        </div>

        <button type="submit">Se connecter</button>
    </form>

    <p class="muted">Pas encore de compte ? <a href="<?= $base_url ?>inscription">Créer un compte</a></p>
</div>