<?php
require_once __DIR__ . '/../functions/init.php';

$blogObj = new Blog($conn);
$categoryObj = new Category($conn);

$featuredPosts = $blogObj->getAll('approved', 6, 0);
$categories = $categoryObj->getAll();

$totalPosts = $blogObj->getTotalCount('approved');
$totalCategories = count($categories);

$pageTitle = 'Home';
require_once __DIR__ . '/../includes/frontend/header.php';
?>

<section class="hero">
    <div class="container">
        <div class="hero-panel p-4 p-lg-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-7 hero-copy">
                    <span class="badge-soft mb-3">Multi-author blog system</span>
                    <h1>Publish better content with a clean, consistent editorial frontend.</h1>
                    <p class="mt-3">This public interface is built around blog discovery, category browsing, and single-post reading.</p>
                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <a href="<?= base_url('frontend/blogs.php') ?>" class="btn btn-accent btn-lg">Browse blogs</a>
                        <a href="<?= base_url('frontend/search.php') ?>" class="btn btn-outline-soft btn-lg">Search posts</a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="surface p-3">
                        <img src="<?= asset('images/hero-banner.png') ?>" alt="Blogger at work" class="hero-img mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-muted small">Featured reading</div>
                                <?php if (!empty($featuredPosts)): ?>
                                    <strong><?= e($featuredPosts[0]['title']) ?></strong>
                                <?php else: ?>
                                    <strong>No posts yet</strong>
                                <?php endif; ?>
                            </div>
                            <span class="chip">Latest</span>
                        </div>
                        <div class="hero-stats mt-3">
                            <div class="stat-card">
                                <div class="stat-num"><?= $totalPosts ?></div>
                                <div class="stat-label">Posts</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-num"><?= $totalCategories ?></div>
                                <div class="stat-label">Categories</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="section-head d-flex justify-content-between align-items-end mb-3">
            <div>
                <h2 class="mb-1">Featured posts</h2>
                <div class="text-muted">Latest approved content on the homepage.</div>
            </div>
            <a href="<?= base_url('frontend/blogs.php') ?>" class="btn btn-outline-soft btn-sm">See all</a>
        </div>

        <?php if (empty($featuredPosts)): ?>
            <div class="text-muted text-center py-5">No approved posts yet.</div>
        <?php else: ?>
            <div class="post-grid">
                <?php foreach ($featuredPosts as $post): ?>
                    <article class="post-card">
                        <?php if (!empty($post['thumbnail'])): ?>
                            <img src="<?= asset('uploads/blogs/' . e($post['thumbnail'])) ?>"
                                 alt="<?= e($post['title']) ?>"
                                 class="post-thumb mb-3">
                        <?php else: ?>
                            <div class="placeholder-thumb mb-3">
                                <?= e(strtoupper(substr($post['title'], 0, 2))) ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($post['category_name'])): ?>
                            <span class="tag-soft mb-2"><?= e($post['category_name']) ?></span>
                        <?php endif; ?>

                        <a href="<?= base_url('frontend/singleBlog.php?id=' . $post['id']) ?>"
                           class="post-title mb-2 d-block text-decoration-none">
                            <?= e($post['title']) ?>
                        </a>

                        <div class="post-excerpt">
                            <?= e($post['excerpt']) ?>
                        </div>

                        <div class="post-meta mt-3 text-muted small">
                            <?= date('M d, Y', strtotime($post['created_at'])) ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="section-pad pt-0">
    <div class="container">
        <div class="section-head d-flex justify-content-between align-items-end mb-3">
            <div>
                <h2 class="mb-1">Browse by category</h2>
                <div class="text-muted">Explore posts by topic.</div>
            </div>
        </div>

        <?php if (empty($categories)): ?>
            <div class="text-muted text-center py-5">No categories yet.</div>
        <?php else: ?>
            <div class="category-grid">
                <?php foreach ($categories as $cat): ?>
                    <a href="<?= base_url('frontend/category.php?slug=' . e($cat['slug'])) ?>"
                       class="post-card text-decoration-none">
                        <strong><?= e($cat['name']) ?></strong>
                        <div class="post-excerpt mt-2">
                            <?= $cat['post_count'] ?> <?= $cat['post_count'] === 1 ? 'post' : 'posts' ?>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/frontend/footer.php'; ?>