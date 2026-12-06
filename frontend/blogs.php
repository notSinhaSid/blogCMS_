<?php
require_once __DIR__ . '/../functions/init.php';
require_once __DIR__ . '/../includes/frontend/helpers.php';

$blogObj     = new Blog($conn);
$categoryObj = new Category($conn);

$perPage     = 9;
$totalPosts  = $blogObj->countByStatus('approved');
$totalPages  = max(1, (int)ceil($totalPosts / $perPage));
$currentPage = min(max(1, (int)($_GET['page'] ?? 1)), $totalPages);
$offset      = ($currentPage - 1) * $perPage;

$posts         = $blogObj->getAll('approved', $perPage, $offset);
$navCategories = $categoryObj->getAll();

$pageTitle = 'Latest stories';
require_once __DIR__ . '/../includes/frontend/header.php';
?>

<header class="page-hero">
    <div class="container">
        <nav class="crumbs" aria-label="Breadcrumb">
            <a href="<?= base_url('frontend/index.php') ?>">Home</a><i class="bi bi-chevron-right"></i><span>Latest</span>
        </nav>
        <h1>Latest stories</h1>
        <p>Curated stories, ideas and insights from our community of writers — <?= $totalPosts ?> published so far.</p>
    </div>
</header>

<section class="section pt-4">
    <div class="container">
        <div class="row g-4 g-xl-5">
            <div class="col-lg-8">
                <?php if (empty($posts)): ?>
                    <div class="empty">
                        <img src="<?= asset('images/empty-state.svg') ?>" alt="">
                        <h2>No stories yet</h2>
                        <p>Check back soon — new articles are on their way.</p>
                    </div>
                <?php else: ?>
                    <div class="grid-posts grid-posts--2">
                        <?php foreach ($posts as $post) { include __DIR__ . '/../includes/frontend/post-card.php'; } ?>
                    </div>
                    <?php render_pagination($currentPage, $totalPages); ?>
                <?php endif; ?>
            </div>

            <aside class="col-lg-4">
                <div class="sidebar">
                    <div class="widget">
                        <h3 class="widget-title">Search</h3>
                        <form action="<?= base_url('frontend/search.php') ?>" method="GET" class="search-field">
                            <i class="bi bi-search"></i>
                            <input type="search" name="q" placeholder="Search stories…" aria-label="Search stories">
                        </form>
                    </div>
                    <div class="widget">
                        <h3 class="widget-title">Topics</h3>
                        <?php if (empty($navCategories)): ?>
                            <p class="text-body-secondary small mb-0">No topics yet.</p>
                        <?php else: ?>
                            <ul class="topic-list">
                                <?php foreach ($navCategories as $cat): ?>
                                    <li>
                                        <a href="<?= base_url('frontend/category.php?slug=' . urlencode($cat['slug'])) ?>">
                                            <span><?= e($cat['name']) ?></span>
                                            <span class="count"><?= (int)$cat['post_count'] ?></span>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                    <div class="widget widget-accent">
                        <i class="bi bi-pen widget-icon"></i>
                        <h3 class="widget-title">Write for BlogCMS</h3>
                        <p>Got a story to tell? Join our writers and reach new readers.</p>
                        <a href="<?= base_url('auth/register.php') ?>" class="btn btn-ink btn-sm">Become an author</a>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/frontend/footer.php'; ?>
