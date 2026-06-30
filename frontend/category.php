<?php
require_once __DIR__ . '/../functions/init.php';

// --- Validate slug param ---
$slug = trim($_GET['slug'] ?? '');
if (empty($slug)) {
    header('Location: ' . BASE_URL . '/frontend/blogs.php');
    exit;
}

// --- Models ---
$categoryModel = new Category($conn);
$blogModel     = new Blog($conn);

// --- Fetch category by slug ---
$category = $categoryModel->findBySlug($slug);
if (!$category) {
    header('Location: ' . BASE_URL . '/frontend/blogs.php');
    exit;
}

// --- Pagination ---
$perPage     = 6;
$currentPage = max(1, (int)($_GET['page'] ?? 1));
$offset      = ($currentPage - 1) * $perPage;

// --- Posts in this category ---
$posts      = $blogModel->getByCategorySlug($slug, $perPage, $offset);
$totalPosts = $blogModel->countByCategorySlug($slug);
$totalPages = (int) ceil($totalPosts / $perPage);

$pageTitle = 'Category: ' . htmlspecialchars($category['name']);
require_once __DIR__ . '/../includes/frontend/header.php';
?>

<section class="section-pad">
    <div class="container">
        <div class="section-head mb-4">
            <h1 class="mb-1">Category: <?= e($category['name']) ?></h1>
            <div class="text-muted"><?= $totalPosts ?> post<?= $totalPosts !== 1 ? 's' : '' ?> in this category.</div>
        </div>

        <?php if (empty($posts)): ?>
            <p class="text-muted">No approved posts in this category yet.</p>
        <?php else: ?>
            <div class="post-grid">
                <?php foreach ($posts as $post): ?>
                    <article class="post-card">
                        <a href="<?= BASE_URL ?>/frontend/singleBlog.php?id=<?= $post['id'] ?>">
                            <img
                                src="<?= thumbnailUrl($post['thumbnail'] ?? '') ?>"
                                alt="<?= e($post['title']) ?>"
                                class="post-thumb mb-3"
                                onerror="this.src='<?= asset('images/placeholder.jpg') ?>'"
                            >
                        </a>
                        <div class="post-meta mb-1 text-muted small">
                            <?= e($post['author_name']) ?> &middot;
                            <?= date('M j, Y', strtotime($post['created_at'])) ?>
                        </div>
                        <h2 class="post-title mb-2">
                            <a href="<?= BASE_URL ?>/frontend/singleBlog.php?id=<?= $post['id'] ?>">
                                <?= e($post['title']) ?>
                            </a>
                        </h2>
                        <p class="post-excerpt"><?= e($post['excerpt']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php if ($totalPages > 1): ?>
                <nav class="pagination-wrap mt-5 d-flex justify-content-center gap-2">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        
                            href="?slug=<?= urlencode($slug) ?>&page=<?= $i ?>"
                            class="btn btn-sm <?= $i === $currentPage ? 'btn-primary' : 'btn-outline-secondary' ?>"
                        ><?= $i ?></a>
                    <?php endfor; ?>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/frontend/footer.php'; ?>