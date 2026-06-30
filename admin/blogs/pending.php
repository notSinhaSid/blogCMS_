<?php
require_once __DIR__ . '/../../functions/init.php';
require_once __DIR__ . '/../../middleware/roleCheck.php';
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Blog.php';

checkRole(['admin']);

$dbObj   = new Database();
$conn    = $dbObj->getConnection();
$blogObj = new Blog($conn);

$pendingBlogs = $blogObj->getAll('pending');
$pendingCount = count($pendingBlogs);

$pageTitle    = 'Pending Blogs';
$pageSubtitle = 'Review posts awaiting admin approval.';
require_once __DIR__ . '/../../includes/admin/header.php';
?>
<section class="section-card">
    <div class="section-head">
        <div>
            <h2>Pending queue</h2>
            <div class="text-muted">All items below are marked for moderation.</div>
        </div>
        <span class="chip"><i class="bi bi-hourglass-split"></i> <?= $pendingCount ?> pending</span>
    </div>
    <div class="table-responsive">
        <table class="table table-darkish align-middle mb-0">
            <thead>
                <tr>
                    <th>Post</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Submitted</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody id="pendingTableBody">
                <?php if(!empty($pendingBlogs)): ?>
                    <?php foreach($pendingBlogs as $blog): ?>
                        <tr id="blog-row-<?= $blog['id'] ?>">
                            <td><?= e($blog['title']) ?></td>
                            <td><?= e($blog['author_name']) ?></td>
                            <td><?= e($blog['category_name'] ?? '—') ?></td>
                            <td><?= date('d M Y', strtotime($blog['created_at'])) ?></td>
                            <td><span class="badge-pending"><i class="bi bi-hourglass-split"></i> Pending</span></td>
                            <td class="text-end">
                                <button
                                    class="btn btn-sm btn-accent btn-approve"
                                    data-id="<?= $blog['id'] ?>">
                                    Approve
                                </button>
                                <button
                                    class="btn btn-sm btn-outline-soft btn-reject"
                                    data-id="<?= $blog['id'] ?>">
                                    Reject
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <img src="<?= asset('images/empty-state.svg') ?>" alt="No pending blogs">
                                <h5>Queue is empty</h5>
                                <p>No blogs are pending review right now.</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<div id="pendingMessage" class="mt-3"></div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="<?= asset('js/admin/admin.blog.js') ?>"></script>
<?php require_once __DIR__ . '/../../includes/admin/footer.php'; ?>
