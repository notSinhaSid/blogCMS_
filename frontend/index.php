<?php
require_once __DIR__ . '/../functions/init.php';
require_once __DIR__ . '/../includes/frontend/helpers.php';

$blogObj     = new Blog($conn);
$categoryObj = new Category($conn);
$userObj     = new User($conn);

$posts         = $blogObj->getAll('approved', 11, 0);
$navCategories = $categoryObj->getAll();
$totalPosts    = $blogObj->countByStatus('approved');

$lead      = $posts[0] ?? null;
$secondary = array_slice($posts, 1, 4);
$latest    = array_slice($posts, 5);

$authors = array_values(array_filter(
    $userObj->getAllAuthors(),
    fn($a) => (int)$a['approved_count'] > 0
));
$authors = array_slice($authors, 0, 4);

$topics = $navCategories;
usort($topics, fn($a, $b) => (int)$b['post_count'] <=> (int)$a['post_count']);

$pageTitle = 'Home';
require_once __DIR__ . '/../includes/frontend/header.php';
?>

<?php if (!$lead): ?>
    <section class="section">
        <div class="container">
            <div class="empty">
                <img src="<?= asset('images/empty-state.svg') ?>" alt="">
                <h2>No stories yet</h2>
                <p>Once our editors approve the first article, it will appear here.</p>
                <a href="<?= base_url('auth/register.php') ?>" class="btn btn-ink">Be the first to write</a>
            </div>
        </div>
    </section>
<?php else: ?>

<!-- ===== Lead story + top stories ===== -->
<section class="section pt-4 pt-lg-5">
    <div class="container">
        <div class="row g-4 g-xl-5">
            <div class="col-lg-8">
                <?php $leadThumb = post_thumb($lead) ?? asset('images/hero-banner.png'); ?>
                <article class="lead-story">
                    <a href="<?= post_url($lead) ?>" class="lead-story-media">
                        <img src="<?= $leadThumb ?>" alt="<?= e($lead['title']) ?>">
                    </a>
                    <div class="lead-story-body">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="pill pill-accent"><i class="bi bi-star-fill"></i> Featured</span>
                            <?php if (!empty($lead['category_name'])): ?>
                                <span class="kicker mb-0"><?= e($lead['category_name']) ?></span>
                            <?php endif; ?>
                        </div>
                        <h1 class="lead-story-title"><a href="<?= post_url($lead) ?>"><?= e($lead['title']) ?></a></h1>
                        <?php if (!empty($lead['excerpt'])): ?>
                            <p class="lead-story-excerpt"><?= e($lead['excerpt']) ?></p>
                        <?php endif; ?>
                        <div class="byline">
                            <span class="avatar-initials"><?= e(initials($lead['author_name'] ?? '')) ?></span>
                            <div>
                                <a href="<?= base_url('frontend/author.php?id=' . (int)$lead['user_id']) ?>" class="byline-name"><?= e($lead['author_name'] ?? 'Unknown') ?></a>
                                <div class="meta">
                                    <span><?= e(post_date($lead['created_at'])) ?></span>
                                    <span class="meta-dot"></span>
                                    <span><?= read_time($lead['content'] ?? '') ?> min read</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </article>
            </div>

            <aside class="col-lg-4">
                <div class="rule-title"><span>Top stories</span></div>
                <ol class="numbered-list">
                    <?php foreach ($secondary as $i => $p): ?>
                        <li>
                            <span class="numbered-index"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                            <div>
                                <?php if (!empty($p['category_name'])): ?><span class="kicker"><?= e($p['category_name']) ?></span><?php endif; ?>
                                <h3 class="numbered-title"><a href="<?= post_url($p) ?>"><?= e($p['title']) ?></a></h3>
                                <div class="meta">
                                    <span><?= e($p['author_name'] ?? '') ?></span>
                                    <span class="meta-dot"></span>
                                    <span><?= read_time($p['content'] ?? '') ?> min</span>
                                </div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                    <?php if (empty($secondary)): ?>
                        <li class="text-body-secondary">More stories coming soon.</li>
                    <?php endif; ?>
                </ol>
                <a href="<?= base_url('frontend/blogs.php') ?>" class="link-arrow mt-2">Browse all <?= $totalPosts ?> stories <i class="bi bi-arrow-right"></i></a>
            </aside>
        </div>
    </div>
</section>

<!-- ===== Topics strip ===== -->
<?php if (!empty($topics)): ?>
<section class="topics-strip">
    <div class="container d-flex align-items-center gap-3">
        <span class="topics-label">Topics</span>
        <div class="chip-row">
            <?php foreach ($topics as $c): ?>
                <a class="chip" href="<?= base_url('frontend/category.php?slug=' . urlencode($c['slug'])) ?>">
                    <?= e($c['name']) ?> <span><?= (int)$c['post_count'] ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ===== Latest ===== -->
<?php if (!empty($latest)): ?>
<section class="section">
    <div class="container">
        <div class="section-heading">
            <div>
                <span class="eyebrow">Fresh off the press</span>
                <h2>Latest stories</h2>
            </div>
            <a href="<?= base_url('frontend/blogs.php') ?>" class="link-arrow">View all <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="grid-posts">
            <?php foreach ($latest as $post) { include __DIR__ . '/../includes/frontend/post-card.php'; } ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php endif; ?>

<!-- ===== Writers ===== -->
<?php if (!empty($authors)): ?>
<section class="section section-tint">
    <div class="container">
        <div class="section-heading">
            <div>
                <span class="eyebrow">The people behind the words</span>
                <h2>Meet our writers</h2>
            </div>
            <a href="<?= base_url('frontend/author.php') ?>" class="link-arrow">All writers <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="grid-authors">
            <?php foreach ($authors as $a): ?>
                <a class="author-card" href="<?= base_url('frontend/author.php?id=' . (int)$a['id']) ?>">
                    <span class="avatar-initials avatar-lg"><?= e(initials($a['name'])) ?></span>
                    <strong><?= e($a['name']) ?></strong>
                    <span class="meta"><?= (int)$a['approved_count'] ?> published <?= (int)$a['approved_count'] === 1 ? 'story' : 'stories' ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ===== CTA ===== -->
<section class="section">
    <div class="container">
        <div class="cta">
            <div>
                <span class="eyebrow eyebrow-light">Have something to say?</span>
                <h2>Share your ideas with readers everywhere.</h2>
                <p>Create a free author account, draft with our rich editor and publish once an editor approves your story.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= base_url('auth/register.php') ?>" class="btn btn-light btn-lg">Start writing</a>
                <a href="<?= base_url('frontend/blogs.php') ?>" class="btn btn-outline-light btn-lg">Read stories</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/frontend/footer.php'; ?>
