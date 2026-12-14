<?php
/**
 * @var int $commandesDuJour
 * @var int $enAttente
 * @var float|null $chiffreAffaires  null si la période est invalide
 * @var array<int,array{jour:string,montant:float}> $jours
 * @var array<string,string> $saisie
 * @var array<string,string> $erreurs
 * @var string $base_url
 */

$ariary = fn (float $montant): string => number_format($montant, 0, ',', ' ') . ' Ar';
$dateFr = fn (string $jour): string => date('d/m/Y', strtotime($jour));
?>
<div class="card">
    <div class="titre-ligne">
        <h1>Tableau de bord</h1>
        <a class="bouton" href="<?= $base_url ?>commandes/nouvelle">Nouvelle commande</a>
    </div>
    <p class="muted">Source : toutes les commandes enregistrées. Dates en temps universel (UTC), comme dans la liste des commandes.</p>

    <!-- ===== DÉBUT : INDICATEURS ===== -->
    <div class="indicateurs">
        <div class="indicateur">
            <p class="libelle">Commandes du jour</p>
            <p class="valeur"><?= $commandesDuJour ?></p>
            <p class="muted">Le <?= date('d/m/Y') ?>, sans les commandes annulées</p>
        </div>

        <div class="indicateur">
            <p class="libelle">Chiffre d'affaires</p>
            <?php if ($chiffreAffaires === null): ?>
                <p class="valeur">—</p>
                <p class="muted">Corrigez la période ci-dessous</p>
            <?php else: ?>
                <p class="valeur"><?= $ariary($chiffreAffaires) ?></p>
                <p class="muted">Du <?= $dateFr($saisie['debut']) ?> au <?= $dateFr($saisie['fin']) ?>, commandes validées et livrées</p>
            <?php endif; ?>
        </div>

        <div class="indicateur">
            <p class="libelle">Commandes en attente</p>
            <p class="valeur"><?= $enAttente ?></p>
            <p class="muted">En brouillon ou validées, pas encore livrées · <a href="<?= $base_url ?>commandes">Voir les commandes</a></p>
        </div>
    </div>
    <!-- ===== FIN : INDICATEURS ===== -->

    <h2>Choix de la période</h2>
    <form class="form-periode" method="get" action="<?= $base_url ?>tableau-de-bord" novalidate>
        <div class="champ">
            <label for="debut">Du</label>
            <input type="date" id="debut" name="debut" value="<?= htmlspecialchars($saisie['debut']) ?>">
            <?php if (isset($erreurs['debut'])): ?>
                <p class="erreur-champ"><?= htmlspecialchars($erreurs['debut']) ?></p>
            <?php endif; ?>
        </div>

        <div class="champ">
            <label for="fin">Au</label>
            <input type="date" id="fin" name="fin" value="<?= htmlspecialchars($saisie['fin']) ?>">
            <?php if (isset($erreurs['fin'])): ?>
                <p class="erreur-champ"><?= htmlspecialchars($erreurs['fin']) ?></p>
            <?php endif; ?>
        </div>

        <button type="submit">Afficher</button>
        <a href="<?= $base_url ?>tableau-de-bord">7 derniers jours</a>
    </form>

    <?php if ($jours !== []): ?>
        <!-- ===== DÉBUT : GRAPHIQUE EN BARRES (un bâton par jour) ===== -->
        <h2>Évolution du chiffre d'affaires par jour</h2>
        <?php
        $hauteurMax = 170;   // hauteur en pixels du bâton le plus haut
        $ligneDeBase = 190;  // position verticale de l'axe du bas
        $largeurJour = 640 / count($jours);
        $montantMax = max(array_column($jours, 'montant'));
        $unLibelleSur = (int) ceil(count($jours) / 10); // au plus 10 dates écrites sous l'axe
        ?>

        <?php if ($montantMax === 0.0): ?>
            <p class="vide">Aucune vente validée ou livrée sur cette période. Choisissez une autre période.</p>
        <?php else: ?>
            <svg class="graphique" viewBox="0 0 640 215" role="img" aria-labelledby="titre-graphique">
                <title id="titre-graphique">Chiffre d'affaires par jour, du <?= $dateFr($saisie['debut']) ?> au <?= $dateFr($saisie['fin']) ?></title>
                <line class="axe" x1="0" y1="<?= $ligneDeBase ?>" x2="640" y2="<?= $ligneDeBase ?>"></line>

                <?php foreach ($jours as $i => $jour): ?>
                    <?php
                    $hauteur = $jour['montant'] / $montantMax * $hauteurMax;
                    $milieu = ($i + 0.5) * $largeurJour;
                    ?>
                    <rect x="<?= $milieu - $largeurJour * 0.35 ?>" y="<?= $ligneDeBase - $hauteur ?>"
                          width="<?= $largeurJour * 0.7 ?>" height="<?= $hauteur ?>">
                        <title><?= $dateFr($jour['jour']) ?> : <?= $ariary($jour['montant']) ?></title>
                    </rect>

                    <?php if ($i % $unLibelleSur === 0): ?>
                        <text x="<?= $milieu ?>" y="208"><?= date('d/m', strtotime($jour['jour'])) ?></text>
                    <?php endif; ?>
                <?php endforeach; ?>
            </svg>
            <p class="muted">Jour le plus fort : <?= $ariary($montantMax) ?>. Survolez un bâton pour voir son montant, ou ouvrez le détail ci-dessous.</p>

            <details>
                <summary>Voir les chiffres jour par jour</summary>
                <table>
                    <thead><tr><th>Jour</th><th class="nombre">Chiffre d'affaires</th></tr></thead>
                    <tbody>
                        <?php foreach ($jours as $jour): ?>
                            <tr>
                                <td><?= $dateFr($jour['jour']) ?></td>
                                <td class="nombre"><?= $ariary($jour['montant']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </details>
        <?php endif; ?>
        <!-- ===== FIN : GRAPHIQUE ===== -->
    <?php endif; ?>
</div>
