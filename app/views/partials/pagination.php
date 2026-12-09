<?php
/**
 * Liens de pagination, partagés par toutes les listes.
 *
 * @var int    $page     Page actuelle
 * @var int    $nbPages  Nombre total de pages
 * @var string $lien     Adresse de la liste, ex : "clients" ou "plats"
 * @var string $base_url
 */
$url = $base_url . $lien . '?page=';
?>
<!-- ===== DÉBUT : AFFICHAGE PAGINATION ===== -->
<nav class="pagination" aria-label="Pagination">
    <?php if ($page > 1): ?>
        <a href="<?= $url . ($page - 1) ?>">« Précédente</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $nbPages; $i++): ?>
        <?php if ($i === $page): ?>
            <span class="page-actuelle" aria-current="page"><?= $i ?></span>
        <?php else: ?>
            <a href="<?= $url . $i ?>"><?= $i ?></a>
        <?php endif; ?>
    <?php endfor; ?>

    <?php if ($page < $nbPages): ?>
        <a href="<?= $url . ($page + 1) ?>">Suivante »</a>
    <?php endif; ?>
</nav>
<p class="muted">Page <?= $page ?> sur <?= $nbPages ?></p>
<!-- ===== FIN : AFFICHAGE PAGINATION ===== -->