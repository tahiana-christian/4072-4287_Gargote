<?php
/**
 * @var \App\Model\Post $post
 * @var string $base_url
 */
?>
<div class="card">
    <p class="muted"><a href="<?= $base_url ?>posts">← Tous les posts</a></p>
    <h1><?= htmlspecialchars($post->title) ?></h1>
    <p><?= htmlspecialchars((string) $post->content) ?></p>
    <?php if ($post->created_at): ?>
        <p class="muted">Créé le <?= htmlspecialchars($post->created_at) ?></p>
    <?php endif; ?>
</div>
