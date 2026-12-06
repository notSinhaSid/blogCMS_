<?php
require_once __DIR__ . '/../functions/init.php';
require_once __DIR__ . '/../includes/frontend/helpers.php';

$categoryModel = new Category($conn);
$blogModel     = new Blog($conn);
$navCategories = $categoryModel->getAll();

$slug = trim($_GET['slug'] ?? '');

// ---------- No slug: show all topics ----------
if ($slug === '') {
    $pageTitle = 'All topics';
    require_once __DIR__ . '/../includes/frontend/header.php';
    ?>
    <header class="page-hero">
        <div class="container">
            <nav class="crumbs" aria-label="Breadcrumb">
                <a href="<?= base_url('frontend/index.php') ?>">Home</a><i class="bi bi-chevron-right"></i><span>Topics</span>
            </nav>
            <h1>Explore topics</h1>
            <p>Find stories on the subjects you care about.</p>
        </div>
    </header>
    <section class="section pt-4">
        <div class="container">
            <?php if (empty($navCategories)): ?>
                <div class="empty">
                    <img src="<?= asset('images/empty-state.svg') ?>" alt="">
                    <h2>No topics yet</h2>
                </div>
            <?php else: ?>
                <div class="grid-topics">
                    <?php foreach ($navCategories as $i => $c): ?>
                        <a class="topic-card topic-tone-<?= $i % 6 ?>" href="<?= base_url('frontend/category.php?slug=' . urlencode($c['slug'])) ?>">
                            <span class="topic-card-initial"><?= e(mb_strtoupper(mb_substr($c['name'], 0, 1))) ?></span>
                            <strong><?= e($c['name']) ?></strong>
                            <span class="meta"><?= (int)$c['post_count'] ?> <?= (int)$c['post_count'] === 1 ? 'story' : 'stories' ?></span>
                            <i class="bi bi-arrow-up-right topic-card-arrow"></i>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <?php
    require_once __DIR__ . '/../includes/frontend/footer.php';
    exit;
}

// ---------- Single topic ----------
$category = $categoryModel->findBySlug($slug);
if (!$category) {
    header('Location: ' . base_url('frontend/category.php'));
    exit;
}

$perPage     = 9;
$totalPosts  = $blogModel->countByCategorySlug($slug);
$totalPages  = max(1, (int)ceil($totalPosts / $perPage));
$currentPage = min(max(1, (int)($_GET['page'] ?? 1)), $totalPages);
$offset      = ($currentPage - 1) * $perPage;
$posts       = $blogModel->getByCategorySlug($slug, $perPage, $offset);

$pageTitle = $category['name'];
$pageDescription = 'Stories about ' . $category['name'] . ' on BlogCMS.';
require_once __DIR__ . '/../includes/frontend/header.php';
?>

<header class="page-hero">
    <div class="container">
        <nav class="crumbs" aria-label="Breadcrumb">
            <a href="<?= base_url('frontend/index.php') ?>">Home</a><i class="bi bi-chevron-right"></i>
            <a href="<?= base_url('frontend/category.php') ?>">Topics</a><i class="bi bi-chevron-right"></i>
            <span><?= e($category['name']) ?></span>
        </nav>
        <span class="eyebrow">Topic</span>
        <h1><?= e($category['name']) ?></h1>
        <p><?= $totalPosts ?> <?= $totalPosts === 1 ? 'story' : 'stories' ?> published in this topic.</p>
        <div class="chip-row mt-3">
            <?php foreach ($navCategories as $c): ?>
                <a class="chip <?= $c['slug'] === $slug ? 'is-active' : '' ?>" href="<?= base_url('frontend/category.php?slug=' . urlencode($c['slug'])) ?>"><?= e($c['name']) ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</header>

<section class="section pt-4">
    <div class="container">
        <?php if (empty($posts)): ?>
            <div class="empty">
                <img src="<?= asset('images/empty-state.svg') ?>" alt="">
                <h2>Nothing here yet</h2>
                <p>No stories have been published in <?= e($category['name']) ?> so far.</p>
                <a href="<?= base_url('frontend/blogs.php') ?>" class="btn btn-ink">Browse all stories</a>
            </div>
        <?php else: ?>
            <div class="grid-posts">
                <?php foreach ($posts as $post) { include __DIR__ . '/../includes/frontend/post-card.php'; } ?>
            </div>
            <?php render_pagination($currentPage, $totalPages, ['slug' => $slug]); ?>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/frontend/footer.php'; ?>
