<?php
/**
 * @var array<string,mixed> $utilisateur
 */
?>

<div class="card">
    <h1>Mon profil</h1>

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
</div>