<?php
require_once __DIR__ . '/../functions/init.php';

$query   = trim($_GET['q'] ?? '');
$results = [];

if (!empty($query)) {
    $blogModel = new Blog($conn);
    $results   = $blogModel->searchBlogs($query);
}

$pageTitle = 'Search';
require_once __DIR__ . '/../includes/frontend/header.php';
?>

<section class="section-pad">
    <div class="container">

        <div class="surface p-4 p-lg-5 mb-4">
            <h1 class="mb-2">Search Blogs</h1>
            <p class="text-muted mb-0">Search by title, author, or category.</p>
            <form action="" method="GET" class="mt-3" novalidate>
                <div class="input-group">
                    <span class="input-group-text input-dark border-end-0">
                        <i class="bi bi-search" style="color:var(--muted)"></i>
                    </span>
                    <input
                        type="search"
                        name="q"
                        value="<?= e($query) ?>"
                        class="form-control input-dark border-start-0 border-end-0"
                        placeholder="Search by title, author, or category..."
                        autofocus>
                    <button type="submit" class="btn btn-accent">Search</button>
                </div>
            </form>
        </div>

        <?php if (!empty($query)): ?>
            <?php if (!empty($results)): ?>
                <p class="text-muted mb-3" style="font-size:.875rem;">
                    <?= count($results) ?> result<?= count($results) !== 1 ? 's' : '' ?> for
                    <strong style="color:var(--text)">"<?= e($query) ?>"</strong>
                </p>
                <div class="post-grid">
                    <?php foreach ($results as $post): ?>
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
            <?php else: ?>
                <div class="empty-state">
                    <img src="<?= asset('images/empty-state.svg') ?>" alt="No results found">
                    <h5>No results found</h5>
                    <p>We couldn't find anything matching "<strong><?= e($query) ?></strong>". Try different keywords.</p>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="empty-state">
                <img src="<?= asset('images/empty-state.svg') ?>" alt="Search for blogs">
                <h5>Start searching</h5>
                <p>Enter a keyword above to find blogs by title, author, or category.</p>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php require_once __DIR__ . '/../includes/frontend/footer.php'; ?>