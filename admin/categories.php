<?php
require_once __DIR__ . '/../functions/init.php';
require_once __DIR__ . '/../middleware/roleCheck.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Category.php';

checkRole(['admin']);

$dbObj       = new Database();
$conn        = $dbObj->getConnection();
$categoryObj = new Category($conn);

$categories  = $categoryObj->getAll();
$totalCount  = count($categories);

$pageTitle    = 'Categories';
$pageSubtitle = 'Create, edit, and organize blog taxonomy.';
require_once __DIR__ . '/../includes/admin/header.php';
?>
<div class="row g-4">
    <div class="col-lg-4">
        <section class="section-card">
            <div class="section-head">
                <div>
                    <h2>Add category</h2>
                    <div class="text-muted">Create a new content category.</div>
                </div>
            </div>
            <form id="categoryForm" action="../controllers/categoryController.php" method="POST" class="card-grid">
                <input type="hidden" name="action" value="add_category">
                <div>
                    <label class="form-label">Category name</label>
                    <input type="text" id="category_name" name="category_name" class="form-control input-dark" placeholder="e.g. Web Development">
                </div>
                <div>
                    <label class="form-label">Slug</label>
                    <input type="text" id="slug" name="slug" class="form-control input-dark" placeholder="e.g. web-development">
                    <div class="text-muted small mt-2">Auto-generated from name — you can override.</div>
                </div>
                <div id="categoryMessage"></div>
                <div class="d-flex gap-2">
                    <button class="btn btn-accent" type="submit">Save category</button>
                    <button class="btn btn-outline-soft" type="button" id="clearBtn">Clear</button>
                </div>
            </form>
        </section>
    </div>

    <div class="col-lg-8">
        <section class="section-card">
            <div class="section-head">
                <div>
                    <h2>Category list</h2>
                    <div class="text-muted">All active categories in the system.</div>
                </div>
                <span class="chip"><i class="bi bi-tags-fill"></i> <?= $totalCount ?> <?= $totalCount === 1 ? 'category' : 'categories' ?></span>
            </div>
            <div class="table-responsive" id="categoryTableWrap">
                <table class="table table-darkish align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Posts</th>
                            <th>Created</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($categories)): ?>
                            <?php foreach($categories as $cat): ?>
                                <tr id="cat-row-<?= $cat['id'] ?>">
                                    <td><?= e($cat['name']) ?></td>
                                    <td><code class="text-muted"><?= e($cat['slug']) ?></code></td>
                                    <td><?= (int)$cat['post_count'] ?></td>
                                    <td><?= date('d M Y', strtotime($cat['created_at'])) ?></td>
                                    <td class="text-end">
                                        <button
                                            class="btn btn-sm btn-outline-soft btn-edit-category"
                                            data-id="<?= $cat['id'] ?>"
                                            data-name="<?= e($cat['name']) ?>"
                                            data-slug="<?= e($cat['slug']) ?>">
                                            Edit
                                        </button>
                                        <button
                                            class="btn btn-sm btn-outline-soft btn-delete-category"
                                            data-id="<?= $cat['id'] ?>"
                                            data-name="<?= e($cat['name']) ?>">
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <img src="<?= asset('images/empty-state.svg') ?>" alt="No categories">
                                        <h5>No categories yet</h5>
                                        <p>Add your first category using the form on the left.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>

<!-- Edit Category Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content surface">
            <div class="modal-header border-0">
                <h5 class="modal-title">Edit Category</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editCategoryForm">
                    <input type="hidden" name="action" value="update_category">
                    <input type="hidden" name="category_id" id="edit_category_id">
                    <div class="mb-3">
                        <label class="form-label">Category name</label>
                        <input type="text" id="edit_category_name" name="category_name" class="form-control input-dark">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Slug</label>
                        <input type="text" id="edit_slug" name="slug" class="form-control input-dark">
                    </div>
                    <div id="editCategoryMessage"></div>
                    <button type="submit" class="btn btn-accent w-100 mt-2">Update category</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="<?= asset('js/admin/admin.category.js') ?>"></script>
<?php require_once __DIR__ . '/../includes/admin/footer.php'; ?>
