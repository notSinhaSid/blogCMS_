<?php
require_once __DIR__ . '/../../functions/init.php';
require_once __DIR__ . '/../../middleware/roleCheck.php';
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Blog.php';

checkRole(['author']);

$dbObj   = new Database();
$conn    = $dbObj->getConnection();
$blogObj = new Blog($conn);
$userId  = (int) $_SESSION['userId'];

$myBlogs = $blogObj->getByAuthor($userId);

$pageTitle    = 'My Blogs';
$pageSubtitle = 'Track all your posts in one place.';
require_once __DIR__ . '/../../includes/author/header.php';
?>
<section class="author-card">
    <div class="section-head">
        <div>
            <h2>My content</h2>
            <div class="text-muted">Review your draft, pending, and approved posts.</div>
        </div>
        <a class="btn btn-accent btn-sm" href="<?= base_url('author/blogs/create.php') ?>">New blog</a>
    </div>
    <div class="table-responsive">
        <table class="table table-darkish align-middle mb-0">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody id="myBlogsTableBody">
                <?php if(!empty($myBlogs)): ?>
                    <?php foreach($myBlogs as $blog): ?>
                        <tr id="blog-row-<?= $blog['id'] ?>">
                            <td><?= e($blog['title']) ?></td>
                            <td><?= e($blog['category_name'] ?? '—') ?></td>
                            <td>
                                <?php if($blog['status'] === 'approved'): ?>
                                    <span class="badge-approved"><i class="bi bi-check2-circle"></i> Approved</span>
                                <?php elseif($blog['status'] === 'rejected'): ?>
                                    <span class="badge-rejected"><i class="bi bi-x-circle"></i> Rejected</span>
                                <?php elseif($blog['status'] === 'draft'): ?>
                                    <span class="chip"><i class="bi bi-pencil-square"></i> Draft</span>
                                <?php else: ?>
                                    <span class="badge-pending"><i class="bi bi-hourglass-split"></i> Pending</span>
                                <?php endif; ?>
                            </td>
                            <td><?= date('d M Y', strtotime($blog['created_at'])) ?></td>
                            <td class="text-end">
                                <a href="<?= base_url('author/blogs/edit.php') ?>?id=<?= $blog['id'] ?>"
                                   class="btn btn-sm btn-outline-soft">
                                    Edit
                                </a>
                                <button
                                    class="btn btn-sm btn-outline-soft btn-delete-blog"
                                    data-id="<?= $blog['id'] ?>">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <img src="<?= asset('images/empty-state.svg') ?>" alt="No blogs yet">
                                <h5>No blogs yet</h5>
                                <p>Create your first post to get started.</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<div id="myBlogsMessage" class="mt-3"></div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="<?= asset('js/author/author.blog.js') ?>"></script>
<?php require_once __DIR__ . '/../../includes/author/footer.php'; ?>
