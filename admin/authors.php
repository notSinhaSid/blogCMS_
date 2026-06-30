<?php
require_once __DIR__ . '/../functions/init.php';
require_once __DIR__ . '/../middleware/roleCheck.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/User.php';

checkRole(['admin']);

$dbObj   = new Database();
$conn    = $dbObj->getConnection();
$userObj = new User($conn);

$authors     = $userObj->getAllAuthors();
$totalAuthors = count($authors);

$pageTitle    = 'Authors';
$pageSubtitle = 'Review contributors and their content output.';
require_once __DIR__ . '/../includes/admin/header.php';
?>
<div class="row g-4">
    <div class="col-12">
        <section class="section-card">
            <div class="section-head">
                <div>
                    <h2>Author directory</h2>
                    <div class="text-muted">All registered authors and their blog stats.</div>
                </div>
                <span class="chip"><i class="bi bi-people-fill"></i> <?= $totalAuthors ?> <?= $totalAuthors === 1 ? 'author' : 'authors' ?></span>
            </div>
            <?php if(!empty($authors)): ?>
                <div class="row g-3">
                    <?php foreach($authors as $author): ?>
                        <div class="col-md-4">
                            <div class="stat-card">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <strong><?= e($author['name']) ?></strong>
                                        <div class="text-muted"><?= e($author['email']) ?></div>
                                    </div>
                                    <span class="tag-soft"><?= $author['approved_count'] > 10 ? 'Top author' : ($author['total_count'] > 0 ? 'Active' : 'New') ?></span>
                                </div>
                                <div class="blog-meta mt-3">
                                    <span><?= (int)$author['total_count'] ?> posts</span>
                                    <span><?= (int)$author['approved_count'] ?> approved</span>
                                    <span><?= (int)$author['pending_count'] ?> pending</span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <img src="<?= asset('images/empty-state.svg') ?>" alt="No authors">
                    <h5>No authors registered yet</h5>
                    <p>Authors will appear here once they sign up.</p>
                </div>
            <?php endif; ?>
        </section>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/admin/footer.php'; ?>
