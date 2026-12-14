<?php
/**
 * Profil de la personne connectée : ses informations, puis un seul formulaire
 * (login, e-mail, et nouveau mot de passe si le mot de passe actuel est saisi).
 * Le rôle est seulement affiché, jamais modifiable.
 *
 * @var array<string,mixed> $utilisateur  Données de la session
 * @var array<string,string> $erreurs
 * @var array<string,string> $saisie      Login et e-mail à afficher dans le formulaire
 * @var string|null $message              Message de succès
 * @var string $base_url
 * @var string $csp_nonce
 */
?>

<div class="card moyenne">
    <h1>Mon profil</h1>

    <?php if ($message !== null): ?>
        <p class="alerte succes"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <?php if (isset($erreurs['general'])): ?>
        <p class="alerte erreur"><?= htmlspecialchars($erreurs['general']) ?></p>
    <?php endif; ?>

    <div class="profil-informations">
        <p>
            <strong>Login :</strong>
            <?= htmlspecialchars($utilisateur['login']) ?>
        </p>

        <p>
            <strong>Email :</strong>
            <?= htmlspecialchars($utilisateur['email']) ?>
        </p>

        <p>
            <strong>Rôle :</strong>
            <?= htmlspecialchars($utilisateur['role']) ?>
        </p>
    </div>

    <h2>Modifier mes informations</h2>

    <form method="post" action="<?= $base_url ?>profil" novalidate>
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
            <label for="password_actuel">Mot de passe actuel</label>
            <input type="password" id="password_actuel" name="password_actuel" autocomplete="current-password">
            <p class="muted">Obligatoire pour changer d'e-mail ou de mot de passe.</p>
            <?php if (isset($erreurs['password_actuel'])): ?>
                <p class="erreur-champ"><?= htmlspecialchars($erreurs['password_actuel']) ?></p>
            <?php endif; ?>
        </div>

        <!-- Affiché seulement quand le mot de passe actuel est saisi (voir le script en bas) -->
        <div class="bloc-mot-de-passe" id="bloc-mot-de-passe">
            <h2>Changer mon mot de passe</h2>
            <p class="muted">Laissez ces champs vides pour garder votre mot de passe.</p>

            <div class="champ">
                <label for="nouveau_password">Nouveau mot de passe</label>
                <input type="password" id="nouveau_password" name="nouveau_password" minlength="8" autocomplete="new-password">
                <p class="muted">8 caractères minimum.</p>
                <?php if (isset($erreurs['nouveau_password'])): ?>
                    <p class="erreur-champ"><?= htmlspecialchars($erreurs['nouveau_password']) ?></p>
                <?php endif; ?>
            </div>

            <div class="champ">
                <label for="confirmation_password">Confirmer le nouveau mot de passe</label>
                <input type="password" id="confirmation_password" name="confirmation_password" autocomplete="new-password">
                <?php if (isset($erreurs['confirmation_password'])): ?>
                    <p class="erreur-champ"><?= htmlspecialchars($erreurs['confirmation_password']) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <button type="submit">Enregistrer</button>
    </form>
</div>

<script nonce="<?= $csp_nonce ?>">
    // Le bloc « Changer mon mot de passe » n'apparaît que si le mot de passe actuel est rempli.
    // Il reste aussi visible s'il contient une erreur, pour que la personne la voie.
    const champActuel = document.getElementById('password_actuel');
    const blocMotDePasse = document.getElementById('bloc-mot-de-passe');
    const blocAvecErreur = blocMotDePasse.querySelector('.erreur-champ') !== null;

    function afficherBlocMotDePasse() {
        blocMotDePasse.hidden = champActuel.value === '' && !blocAvecErreur;
    }

    champActuel.addEventListener('input', afficherBlocMotDePasse);
    afficherBlocMotDePasse();
</script>
