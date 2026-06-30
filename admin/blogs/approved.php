<?php
require_once __DIR__ . '/../../functions/init.php';
require_once __DIR__ . '/../../middleware/roleCheck.php';
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Blog.php';

checkRole(['admin']);

$dbObj   = new Database();
$conn    = $dbObj->getConnection();
$blogObj = new Blog($conn);

$approvedBlogs = $blogObj->getAll('approved');
$approvedCount = count($approvedBlogs);

$pageTitle    = 'Approved Blogs';
$pageSubtitle = 'Published-ready content inventory.';
require_once __DIR__ . '/../../includes/admin/header.php';
?>
<section class="section-card">
    <div class="section-head">
        <div>
            <h2>Approved articles</h2>
            <div class="text-muted">Posts cleared for public visibility.</div>
        </div>
        <span class="chip"><i class="bi bi-check2-circle"></i> <?= $approvedCount ?> approved</span>
    </div>
    <div class="table-responsive">
        <table class="table table-darkish align-middle mb-0">
            <thead>
                <tr>
                    <th>Post</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Approved</th>
                    <th>Visibility</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody id="approvedTableBody">
                <?php if(!empty($approvedBlogs)): ?>
                    <?php foreach($approvedBlogs as $blog): ?>
                        <tr id="blog-row-<?= $blog['id'] ?>">
                            <td><?= e($blog['title']) ?></td>
                            <td><?= e($blog['author_name']) ?></td>
                            <td><?= e($blog['category_name'] ?? '—') ?></td>
                            <td><?= date('d M Y', strtotime($blog['created_at'])) ?></td>
                            <td><span class="badge-approved"><i class="bi bi-eye"></i> Visible</span></td>
                            <td class="text-end">
                                <button
                                    class="btn btn-sm btn-outline-soft btn-delete"
                                    data-id="<?= $blog['id'] ?>">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <img src="<?= asset('images/empty-state.svg') ?>" alt="No approved blogs">
                                <h5>Nothing approved yet</h5>
                                <p>Approved blogs will show up here.</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<div id="approvedMessage" class="mt-3"></div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="<?= asset('js/admin/admin.blog.js') ?>"></script>
<?php require_once __DIR__ . '/../../includes/admin/footer.php'; ?>
