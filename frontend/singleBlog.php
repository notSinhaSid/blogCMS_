<?php
require_once __DIR__ . '/../functions/init.php';

// Validate ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: ' . base_url('frontend/blogs.php'));
    exit;
}

$blogObj = new Blog($conn);
$post    = $blogObj->findById($id);

// 404 if not found or not approved
if (!$post || $post['status'] !== 'approved') {
    header('Location: ' . base_url('404.php'));
    exit;
}

// Fetch author info
$userObj = new User($conn);
$author  = $userObj->findById($post['user_id']);

// Related posts — same category, exclude current
$related = [];
if (!empty($post['category_id'])) {
    $allInCategory = $blogObj->getAll('approved', 10, 0);
    foreach ($allInCategory as $p) {
        if ($p['id'] !== $post['id'] && $p['category_id'] === $post['category_id']) {
            $related[] = $p;
            if (count($related) >= 3) break;
        }
    }
}

// Estimate read time
$wordCount = str_word_count(strip_tags($post['content']));
$readTime  = max(1, (int)ceil($wordCount / 200));

$pageTitle = $post['title'];
require_once __DIR__ . '/../includes/frontend/header.php';
?>

<section class="section-pad">
    <div class="container">
        <div class="row g-4">

            <!-- Main article -->
            <div class="col-lg-8">
                <article class="surface p-4 p-lg-5">

                    <?php if (!empty($post['category_name'])): ?>
                        <a href="<?= base_url('frontend/category.php?slug=' . e($post['category_name'])) ?>"
                           class="badge-soft mb-3 d-inline-block text-decoration-none">
                            <?= e($post['category_name']) ?>
                        </a>
                    <?php endif; ?>

                    <h1 class="display-6 fw-bold"><?= e($post['title']) ?></h1>

                    <div class="blog-meta my-3">
                        <span>
                            <i class="bi bi-person"></i>
                            <?= e($author['name'] ?? 'Unknown Author') ?>
                        </span>
                        <span>
                            <i class="bi bi-calendar3"></i>
                            <?= date('M d, Y', strtotime($post['created_at'])) ?>
                        </span>
                        <span>
                            <i class="bi bi-clock"></i>
                            <?= $readTime ?> min read
                        </span>
                    </div>

                    <!-- Thumbnail or fallback header image -->
                    <div class="post-hero-wrap mb-4">
                        <?php if (!empty($post['thumbnail'])): ?>
                            <img src="<?= asset('uploads/blogs/' . e($post['thumbnail'])) ?>"
                                 alt="<?= e($post['title']) ?>"
                                 class="post-hero-img">
                        <?php else: ?>
                            <img src="<?= asset('images/single-blog-header.png') ?>"
                                 alt="Blog featured image"
                                 class="post-hero-img">
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($post['excerpt'])): ?>
                        <p class="post-excerpt fw-semibold"><?= e($post['excerpt']) ?></p>
                    <?php endif; ?>

                    <!-- TinyMCE content — no e() here, it's trusted HTML -->
                    <div class="blog-content mt-3">
                        <?= $post['content'] ?>
                    </div>

                </article>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="blog-sidebar">

                    <!-- Author card -->
                    <div class="sidebar-card mb-3">
                        <h3 class="h5">About the author</h3>
                        <div class="d-flex align-items-center gap-3 mt-3">
                            <img src="<?= avatarUrl($author['avatar'] ?? null) ?>"
                                 alt="<?= e($author['name'] ?? 'Author') ?>"
                                 class="author-avatar-sm">
                            <div>
                                <strong><?= e($author['name'] ?? 'Unknown Author') ?></strong>
                                <div class="text-muted small">
                                    <a href="<?= base_url('frontend/author.php?id=' . $post['user_id']) ?>"
                                       class="text-decoration-none">
                                        View all posts
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Related posts -->
                    <div class="sidebar-card">
                        <h3 class="h5">Related posts</h3>
                        <div class="card-grid mt-3">
                            <?php if (empty($related)): ?>
                                <div class="text-muted small">No related posts yet.</div>
                            <?php else: ?>
                                <?php foreach ($related as $r): ?>
                                    <a href="<?= base_url('frontend/singleBlog.php?id=' . $r['id']) ?>"
                                       class="p-3 surface soft-border d-block text-decoration-none">
                                        <strong><?= e($r['title']) ?></strong>
                                        <div class="text-muted small"><?= e($r['category_name'] ?? '') ?></div>
                                    </a>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/frontend/footer.php'; ?>