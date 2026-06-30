<?php
require_once __DIR__ . '/../functions/init.php';

// --- Validate id param ---
$authorId = (int)($_GET['id'] ?? 0);
if ($authorId <= 0) {
    header('Location: ' . BASE_URL . '/frontend/blogs.php');
    exit;
}

// --- Models ---
$userModel = new User($conn);
$blogModel = new Blog($conn);

// --- Fetch author ---
$author = $userModel->findById($authorId);
if (!$author || $author['role'] !== 'author') {
    header('Location: ' . BASE_URL . '/frontend/blogs.php');
    exit;
}

// --- Pagination ---
$perPage     = 6;
$currentPage = max(1, (int)($_GET['page'] ?? 1));
$offset      = ($currentPage - 1) * $perPage;

// --- Posts by this author ---
$posts      = $blogModel->getApprovedByAuthor($authorId, $perPage, $offset);
$totalPosts = $blogModel->countApprovedByAuthor($authorId);
$totalPages = (int) ceil($totalPosts / $perPage);

$pageTitle = 'Author: ' . htmlspecialchars($author['name']);
require_once __DIR__ . '/../includes/frontend/header.php';
?>

<section class="section-pad">
    <div class="container">

        <div class="surface p-4 p-lg-5">
            <div class="row g-4 align-items-center">
                <div class="col-lg-3 text-center text-lg-start">
                    <img src="<?= avatarUrl(null) ?>" alt="Author avatar" class="author-profile-avatar">
                </div>
                <div class="col-lg-9">
                    <span class="badge-soft mb-3">Author profile</span>
                    <h1 class="mb-2"><?= e($author['name']) ?></h1>
                    <p class="post-excerpt mb-3">Contributor on BlogCMS.</p>
                    <div class="blog-meta">
                        <span><?= $totalPosts ?> approved post<?= $totalPosts !== 1 ? 's' : '' ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="section-head my-4">
            <h2 class="mb-1">Posts by <?= e($author['name']) ?></h2>
            <div class="text-muted">Latest articles from this contributor.</div>
        </div>

        <?php if (empty($posts)): ?>
            <p class="text-muted">No approved posts from this author yet.</p>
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
                            <?= e($post['category_name']) ?> &middot;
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
                        
                            href="?id=<?= $authorId ?>&page=<?= $i ?>"
                            class="btn btn-sm <?= $i === $currentPage ? 'btn-primary' : 'btn-outline-secondary' ?>"
                        ><?= $i ?></a>
                    <?php endfor; ?>
                </nav>
            <?php endif; ?>
        <?php endif; ?>

    </div>
</section>

<?php require_once __DIR__ . '/../includes/frontend/footer.php'; ?>