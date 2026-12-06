<?php
/**
 * Reusable post card. Expects $post (array). Optional $cardVariant: 'default' | 'compact'.
 */
$cardVariant = $cardVariant ?? 'default';
$thumb = post_thumb($post);
$url   = post_url($post);
?>
<article class="card-post <?= $cardVariant === 'compact' ? 'card-post--compact' : '' ?>">
    <a href="<?= $url ?>" class="card-post-media" tabindex="-1" aria-hidden="true">
        <?php if ($thumb): ?>
            <img src="<?= $thumb ?>" alt="" loading="lazy">
        <?php else: ?>
            <span class="card-post-fallback"><?= e(initials($post['title'] ?? '')) ?></span>
        <?php endif; ?>
    </a>
    <div class="card-post-body">
        <?php if (!empty($post['category_name'])): ?>
            <span class="kicker"><?= e($post['category_name']) ?></span>
        <?php endif; ?>
        <h3 class="card-post-title"><a href="<?= $url ?>"><?= e($post['title']) ?></a></h3>
        <?php if ($cardVariant !== 'compact' && !empty($post['excerpt'])): ?>
            <p class="card-post-excerpt"><?= e($post['excerpt']) ?></p>
        <?php endif; ?>
        <div class="meta">
            <?php if (!empty($post['author_name'])): ?>
                <a class="meta-author" href="<?= base_url('frontend/author.php?id=' . (int)$post['user_id']) ?>"><?= e($post['author_name']) ?></a>
                <span class="meta-dot"></span>
            <?php endif; ?>
            <time datetime="<?= e(post_date($post['created_at'] ?? null, 'Y-m-d')) ?>"><?= e(post_date($post['created_at'] ?? null)) ?></time>
            <span class="meta-dot"></span>
            <span><?= read_time($post['content'] ?? '') ?> min read</span>
        </div>
    </div>
</article>
