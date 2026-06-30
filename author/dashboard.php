<?php
require_once __DIR__ . '/../functions/init.php';
require_once __DIR__ . '/../middleware/roleCheck.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Blog.php';

checkRole(['author']);

$dbObj   = new Database();
$conn    = $dbObj->getConnection();
$blogObj = new Blog($conn);
$userId  = (int) $_SESSION['userId'];

$totalBlogs    = count($blogObj->getByAuthor($userId));
$pendingCount  = $blogObj->countByAuthorAndStatus($userId, 'pending');
$approvedCount = $blogObj->countByAuthorAndStatus($userId, 'approved');
$recentBlogs   = $blogObj->getByAuthor($userId);
$recentBlogs   = array_slice($recentBlogs, 0, 5);

$pageTitle    = 'Author Dashboard';
$pageSubtitle = 'Create, track, and refine your blog submissions.';
require_once __DIR__ . '/../includes/author/header.php';
?>
<div class="author-grid mb-4">
    <div class="stat-card">
        <div class="stat-num"><?= $totalBlogs ?></div>
        <div class="stat-label">Total posts</div>
    </div>
    <div class="stat-card">
        <div class="stat-num"><?= $pendingCount ?></div>
        <div class="stat-label">Pending review</div>
    </div>
    <div class="stat-card">
        <div class="stat-num"><?= $approvedCount ?></div>
        <div class="stat-label">Approved</div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <section class="author-card">
            <div class="section-head">
                <div>
                    <h2>Recent posts</h2>
                    <div class="text-muted">Your latest blog submissions.</div>
                </div>
                <a href="<?= base_url('author/blogs/create.php') ?>" class="btn btn-accent btn-sm">New post</a>
            </div>
            <div class="card-grid">
                <?php if(!empty($recentBlogs)): ?>
                    <?php foreach($recentBlogs as $blog): ?>
                        <div class="d-flex justify-content-between align-items-center p-3 surface soft-border">
                            <div>
                                <strong><?= e($blog['title']) ?></strong>
                                <div class="blog-meta">
                                    <span>Category: <?= e($blog['category_name'] ?? '—') ?></span>
                                    <span>Updated <?= date('d M Y', strtotime($blog['created_at'])) ?></span>
                                </div>
                            </div>
                            <?php if($blog['status'] === 'approved'): ?>
                                <span class="badge-approved"><i class="bi bi-check2-circle"></i> Approved</span>
                            <?php elseif($blog['status'] === 'rejected'): ?>
                                <span class="badge-rejected"><i class="bi bi-x-circle"></i> Rejected</span>
                            <?php else: ?>
                                <span class="badge-pending"><i class="bi bi-hourglass-split"></i> Pending</span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <img src="<?= asset('images/empty-state.svg') ?>" alt="No posts yet">
                        <h5>No posts yet</h5>
                        <p>Create your first blog post to get started.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <div class="col-lg-4">
        <section class="author-card h-100">
            <div class="section-head">
                <div>
                    <h2>Quick actions</h2>
                    <div class="text-muted">Shortcuts for common tasks.</div>
                </div>
            </div>
            <div class="d-grid gap-2">
                <a class="btn btn-outline-soft text-start" href="<?= base_url('author/blogs/create.php') ?>"><i class="bi bi-plus-circle me-2"></i> Create a new blog</a>
                <a class="btn btn-outline-soft text-start" href="<?= base_url('author/blogs/myBlogs.php') ?>"><i class="bi bi-journal-text me-2"></i> Open my blogs</a>
                <a class="btn btn-outline-soft text-start" href="<?= base_url('frontend/index.php') ?>"><i class="bi bi-box-arrow-up-right me-2"></i> Preview public site</a>
            </div>
        </section>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/author/footer.php'; ?>
