<?php
/**
 * @var \App\Model\Post[] $posts
 * @var string $base_url
 */
?>
<div class="card">
    <h1>Posts</h1>
    <p class="muted">Chargés depuis SQLite avec le modèle <code>App\Model\Post</code>.</p>
    <?php if (empty($posts)): ?>
        <p>Aucun post pour l'instant.</p>
    <?php else: ?>
        <ul class="posts">
            <?php foreach ($posts as $post): ?>
                <li>
                    <a href="<?= $base_url ?>posts/<?= (int) $post->id ?>"><strong><?= htmlspecialchars($post->title) ?></strong></a>
                    <div class="muted">#<?= (int) $post->id ?><?= $post->created_at ? ' · ' . htmlspecialchars($post->created_at) : '' ?></div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
