<?php
require_once __DIR__ . '/../functions/init.php';

$blogObj     = new Blog($conn);
$categoryObj = new Category($conn);

// Pagination
$perPage     = 6;
$currentPage = max(1, (int)($_GET['page'] ?? 1));
$offset      = ($currentPage - 1) * $perPage;

$totalPosts  = $blogObj->getTotalCount('approved');
$totalPages  = (int)ceil($totalPosts / $perPage);

$posts       = $blogObj->getAll('approved', $perPage, $offset);
$categories  = $categoryObj->getAll();

$pageTitle = 'Blogs';
require_once __DIR__ . '/../includes/frontend/header.php';
?>

<div class="blogs-banner-wrap">
    <img src="<?= asset('images/blogs-banner.jpg') ?>" alt="All Blogs" class="blogs-banner-img">
    <div class="blogs-banner-overlay">
        <div class="container">
            <h1 class="blogs-banner-title">All Blogs</h1>
            <p class="blogs-banner-sub">Curated stories, ideas and insights from our authors.</p>
        </div>
    </div>
</div>

<section class="section-pad">
    <div class="container">
        <div class="row g-4">

            <!-- Posts -->
            <div class="col-lg-8">
                <?php if (empty($posts)): ?>
                    <div class="text-muted text-center py-5">No approved posts yet.</div>
                <?php else: ?>
                    <div class="post-grid">
                        <?php foreach ($posts as $post): ?>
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

                                <div class="post-excerpt"><?= e($post['excerpt']) ?></div>

                                <div class="post-meta mt-3 text-muted small">
                                    <?= date('M d, Y', strtotime($post['created_at'])) ?>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <!-- Pagination -->
                    <?php if ($totalPages > 1): ?>
                        <nav class="mt-4">
                            <ul class="pagination justify-content-center">
                                <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?page=<?= $currentPage - 1 ?>">Previous</a>
                                </li>
                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <li class="page-item <?= $i === $currentPage ? 'active' : '' ?>">
                                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                    </li>
                                <?php endfor; ?>
                                <li class="page-item <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?page=<?= $currentPage + 1 ?>">Next</a>
                                </li>
                            </ul>
                        </nav>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="blog-sidebar">
                    <div class="sidebar-card mb-3">
                        <h3 class="h5">Search</h3>
                        <form action="<?= base_url('frontend/search.php') ?>" method="GET" class="mt-3">
                            <div class="input-group">
                                <input type="search" name="q" class="form-control input-dark" placeholder="Search blogs">
                                <button class="btn btn-accent" type="submit">Go</button>
                            </div>
                        </form>
                    </div>

                    <div class="sidebar-card">
                        <h3 class="h5">Categories</h3>
                        <div class="d-grid gap-2 mt-3">
                            <?php if (empty($categories)): ?>
                                <span class="text-muted small">No categories yet.</span>
                            <?php else: ?>
                                <?php foreach ($categories as $cat): ?>
                                    <a href="<?= base_url('frontend/category.php?slug=' . e($cat['slug'])) ?>"
                                       class="chip">
                                        <?= e($cat['name']) ?>
                                        <span class="text-muted small ms-1">(<?= $cat['post_count'] ?>)</span>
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