<?php
require_once __DIR__ . '/../functions/init.php';
require_once __DIR__ . '/../middleware/roleCheck.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Blog.php';
require_once __DIR__ . '/../models/User.php';

checkRole(['admin']);

$dbObj  = new Database();
$conn   = $dbObj->getConnection();
$blogObj = new Blog($conn);
$userObj = new User($conn);

$totalBlogs    = $blogObj->getTotalCount();
$pendingCount  = $blogObj->countByStatus('pending');
$approvedCount = $blogObj->countByStatus('approved');
$totalAuthors  = $userObj->countByRole('author');

$pendingBlogs  = $blogObj->getAll('pending', 5, 0);

$pageTitle    = 'Dashboard';
$pageSubtitle = 'Admin overview, moderation queue, and content signals.';
require_once __DIR__ . '/../includes/admin/header.php';
?>
<div class="grid-stats mb-4">
    <div class="stat-card">
        <div class="d-flex justify-content-between align-items-start">
            <div><div class="stat-num"><?= $totalBlogs ?></div><div class="stat-label">Total Blogs</div></div>
            <div class="stat-emoji"><i class="bi bi-file-earmark-text-fill"></i></div>
        </div>
    </div>
    <div class="stat-card">
        <div class="d-flex justify-content-between align-items-start">
            <div><div class="stat-num"><?= $pendingCount ?></div><div class="stat-label">Pending Blogs</div></div>
            <div class="stat-emoji"><i class="bi bi-hourglass-split"></i></div>
        </div>
    </div>
    <div class="stat-card">
        <div class="d-flex justify-content-between align-items-start">
            <div><div class="stat-num"><?= $approvedCount ?></div><div class="stat-label">Approved Blogs</div></div>
            <div class="stat-emoji"><i class="bi bi-check2-circle"></i></div>
        </div>
    </div>
    <div class="stat-card">
        <div class="d-flex justify-content-between align-items-start">
            <div><div class="stat-num"><?= $totalAuthors ?></div><div class="stat-label">Authors</div></div>
            <div class="stat-emoji"><i class="bi bi-people-fill"></i></div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <section class="section-card h-100">
            <div class="section-head">
                <div>
                    <h2>Pending moderation queue</h2>
                    <div class="text-muted">Blogs waiting for approval before they go live.</div>
                </div>
                <a href="<?= base_url('admin/blogs/pending.php') ?>" class="btn btn-outline-soft btn-sm">View all</a>
            </div>
            <div class="table-responsive">
                <table class="table table-darkish align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($pendingBlogs)): ?>
                            <?php foreach($pendingBlogs as $blog): ?>
                                <tr>
                                    <td><?= e($blog['title']) ?></td>
                                    <td><?= e($blog['author_name']) ?></td>
                                    <td><?= e($blog['category_name'] ?? '—') ?></td>
                                    <td><span class="badge-pending"><i class="bi bi-hourglass-split"></i> Pending</span></td>
                                    <td class="text-end">
                                        <a href="<?= base_url('admin/blogs/pending.php') ?>" class="btn btn-sm btn-accent">Review</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <img src="<?= asset('images/empty-state.svg') ?>" alt="No pending blogs">
                                        <h5>All clear</h5>
                                        <p>No blogs are pending review right now.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <div class="col-xl-4">
        <section class="section-card h-100">
            <div class="section-head">
                <div>
                    <h2>Quick actions</h2>
                    <div class="text-muted">Shortcuts for common tasks.</div>
                </div>
            </div>
            <div class="d-grid gap-2">
                <a class="btn btn-outline-soft text-start" href="<?= base_url('admin/categories.php') ?>"><i class="bi bi-tags-fill me-2"></i> Manage categories</a>
                <a class="btn btn-outline-soft text-start" href="<?= base_url('admin/blogs/pending.php') ?>"><i class="bi bi-hourglass-split me-2"></i> Review pending blogs</a>
                <a class="btn btn-outline-soft text-start" href="<?= base_url('admin/blogs/approved.php') ?>"><i class="bi bi-check2-circle me-2"></i> Inspect approved list</a>
                <a class="btn btn-outline-soft text-start" href="<?= base_url('admin/authors.php') ?>"><i class="bi bi-people-fill me-2"></i> View authors</a>
            </div>
        </section>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/admin/footer.php'; ?>
