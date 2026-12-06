<?php
require_once __DIR__ . '/../functions/init.php';
require_once __DIR__ . '/../includes/frontend/helpers.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: ' . base_url('frontend/blogs.php'));
    exit;
}

$blogObj     = new Blog($conn);
$categoryObj = new Category($conn);
$post        = $blogObj->findById($id);

if (!$post || $post['status'] !== 'approved') {
    header('Location: ' . base_url('404.php'));
    exit;
}

$author   = (new User($conn))->findById((int)$post['user_id']);
$category = !empty($post['category_id']) ? $categoryObj->findById((int)$post['category_id']) : null;

// Related posts — same category, excluding this one
$related = [];
if ($category) {
    foreach ($blogObj->getByCategorySlug($category['slug'], 4, 0) as $p) {
        if ((int)$p['id'] !== (int)$post['id']) $related[] = $p;
    }
    $related = array_slice($related, 0, 3);
}
// Top up with latest posts if the category is thin
if (count($related) < 3) {
    $seen = array_merge([(int)$post['id']], array_map(fn($r) => (int)$r['id'], $related));
    foreach ($blogObj->getAll('approved', 8, 0) as $p) {
        if (count($related) >= 3) break;
        if (!in_array((int)$p['id'], $seen, true)) $related[] = $p;
    }
}

$readTime   = read_time($post['content']);
$heroImage  = post_thumb($post);
$authorName = $author['name'] ?? ($post['author_name'] ?? 'Unknown author');
$shareUrl   = urlencode(post_url($post));
$shareText  = urlencode($post['title']);

$pageTitle       = $post['title'];
$pageDescription = $post['excerpt'] ?: null;
$pageImage       = $heroImage;
$bodyClass       = 'is-article';
require_once __DIR__ . '/../includes/frontend/header.php';
?>

<article class="article">
    <header class="article-header">
        <div class="container container-narrow text-center">
            <nav class="crumbs justify-content-center" aria-label="Breadcrumb">
                <a href="<?= base_url('frontend/index.php') ?>">Home</a><i class="bi bi-chevron-right"></i>
                <?php if ($category): ?>
                    <a href="<?= base_url('frontend/category.php?slug=' . urlencode($category['slug'])) ?>"><?= e($category['name']) ?></a>
                <?php else: ?>
                    <a href="<?= base_url('frontend/blogs.php') ?>">Stories</a>
                <?php endif; ?>
            </nav>
            <?php if ($category): ?>
                <a class="kicker kicker-lg" href="<?= base_url('frontend/category.php?slug=' . urlencode($category['slug'])) ?>"><?= e($category['name']) ?></a>
            <?php endif; ?>
            <h1 class="article-title"><?= e($post['title']) ?></h1>
            <?php if (!empty($post['excerpt'])): ?>
                <p class="article-dek"><?= e($post['excerpt']) ?></p>
            <?php endif; ?>
            <div class="byline justify-content-center">
                <span class="avatar-initials"><?= e(initials($authorName)) ?></span>
                <div class="text-start">
                    <a href="<?= base_url('frontend/author.php?id=' . (int)$post['user_id']) ?>" class="byline-name"><?= e($authorName) ?></a>
                    <div class="meta">
                        <time datetime="<?= e(post_date($post['created_at'], 'Y-m-d')) ?>"><?= e(post_date($post['created_at'], 'F j, Y')) ?></time>
                        <span class="meta-dot"></span>
                        <span><?= $readTime ?> min read</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="container container-wide">
        <figure class="article-figure">
            <img src="<?= $heroImage ?? asset('images/single-blog-header.png') ?>" alt="<?= e($post['title']) ?>">
        </figure>
    </div>

    <div class="container container-narrow">
        <div class="article-layout">
            <aside class="share-rail" aria-label="Share this story">
                <span class="share-label">Share</span>
                <a class="share-btn" target="_blank" rel="noopener" href="https://twitter.com/intent/tweet?url=<?= $shareUrl ?>&text=<?= $shareText ?>" aria-label="Share on X"><i class="bi bi-twitter-x"></i></a>
                <a class="share-btn" target="_blank" rel="noopener" href="https://www.linkedin.com/sharing/share-offsite/?url=<?= $shareUrl ?>" aria-label="Share on LinkedIn"><i class="bi bi-linkedin"></i></a>
                <a class="share-btn" target="_blank" rel="noopener" href="https://www.facebook.com/sharer/sharer.php?u=<?= $shareUrl ?>" aria-label="Share on Facebook"><i class="bi bi-facebook"></i></a>
                <button class="share-btn" type="button" data-copy-link aria-label="Copy link"><i class="bi bi-link-45deg"></i></button>
            </aside>

            <div class="prose">
                <?= $post['content'] /* Rich HTML from the editor */ ?>
            </div>
        </div>

        <div class="article-footer">
            <?php if ($category): ?>
                <div class="chip-row">
                    <span class="topics-label">Filed under</span>
                    <a class="chip" href="<?= base_url('frontend/category.php?slug=' . urlencode($category['slug'])) ?>"><?= e($category['name']) ?></a>
                </div>
            <?php endif; ?>

            <div class="author-box">
                <?php if (!empty($author['avatar'])): ?>
                    <img src="<?= avatarUrl($author['avatar']) ?>" alt="" class="profile-avatar profile-avatar--sm">
                <?php else: ?>
                    <span class="avatar-initials avatar-lg"><?= e(initials($authorName)) ?></span>
                <?php endif; ?>
                <div>
                    <span class="eyebrow">Written by</span>
                    <h3><?= e($authorName) ?></h3>
                    <p>Contributor at BlogCMS. Read more stories from this writer on their profile.</p>
                    <a class="link-arrow" href="<?= base_url('frontend/author.php?id=' . (int)$post['user_id']) ?>">View profile <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</article>

<?php if (!empty($related)): ?>
<section class="section section-tint">
    <div class="container">
        <div class="section-heading">
            <div>
                <span class="eyebrow">Keep reading</span>
                <h2>More stories you might like</h2>
            </div>
        </div>
        <div class="grid-posts">
            <?php foreach ($related as $post) { include __DIR__ . '/../includes/frontend/post-card.php'; } ?>
        </div>
    </div>
</section>
<?php endif; ?>

<div class="toast-copy" id="copyToast" role="status" aria-live="polite">Link copied to clipboard</div>

<?php require_once __DIR__ . '/../includes/frontend/footer.php'; ?>
