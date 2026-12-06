<?php
require_once __DIR__ . '/../functions/init.php';
require_once __DIR__ . '/../includes/frontend/helpers.php';

$userModel = new User($conn);
$blogModel = new Blog($conn);

$authorId = (int)($_GET['id'] ?? 0);

// ---------- No id: writers directory ----------
if ($authorId <= 0) {
    $authors = array_values(array_filter(
        $userModel->getAllAuthors(),
        fn($a) => (int)$a['approved_count'] > 0
    ));
    usort($authors, fn($a, $b) => (int)$b['approved_count'] <=> (int)$a['approved_count']);

    $pageTitle = 'Writers';
    require_once __DIR__ . '/../includes/frontend/header.php';
    ?>
    <header class="page-hero">
        <div class="container">
            <nav class="crumbs" aria-label="Breadcrumb">
                <a href="<?= base_url('frontend/index.php') ?>">Home</a><i class="bi bi-chevron-right"></i><span>Writers</span>
            </nav>
            <h1>Our writers</h1>
            <p>The voices behind every story on BlogCMS.</p>
        </div>
    </header>
    <section class="section pt-4">
        <div class="container">
            <?php if (empty($authors)): ?>
                <div class="empty">
                    <img src="<?= asset('images/empty-state.svg') ?>" alt="">
                    <h2>No published writers yet</h2>
                    <a href="<?= base_url('auth/register.php') ?>" class="btn btn-ink">Become the first</a>
                </div>
            <?php else: ?>
                <div class="grid-authors">
                    <?php foreach ($authors as $a): ?>
                        <a class="author-card" href="<?= base_url('frontend/author.php?id=' . (int)$a['id']) ?>">
                            <span class="avatar-initials avatar-lg"><?= e(initials($a['name'])) ?></span>
                            <strong><?= e($a['name']) ?></strong>
                            <span class="meta"><?= (int)$a['approved_count'] ?> published <?= (int)$a['approved_count'] === 1 ? 'story' : 'stories' ?></span>
                            <span class="meta">Member since <?= e(post_date($a['created_at'], 'M Y')) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <?php
    require_once __DIR__ . '/../includes/frontend/footer.php';
    exit;
}

// ---------- Single author ----------
$author = $userModel->findById($authorId);
if (!$author || $author['role'] !== 'author') {
    header('Location: ' . base_url('frontend/author.php'));
    exit;
}

$perPage     = 9;
$totalPosts  = $blogModel->countApprovedByAuthor($authorId);
$totalPages  = max(1, (int)ceil($totalPosts / $perPage));
$currentPage = min(max(1, (int)($_GET['page'] ?? 1)), $totalPages);
$offset      = ($currentPage - 1) * $perPage;
$posts       = $blogModel->getApprovedByAuthor($authorId, $perPage, $offset);

$pageTitle = $author['name'];
$pageDescription = 'Stories by ' . $author['name'] . ' on BlogCMS.';
require_once __DIR__ . '/../includes/frontend/header.php';
?>

<header class="page-hero">
    <div class="container">
        <nav class="crumbs" aria-label="Breadcrumb">
            <a href="<?= base_url('frontend/index.php') ?>">Home</a><i class="bi bi-chevron-right"></i>
            <a href="<?= base_url('frontend/author.php') ?>">Writers</a><i class="bi bi-chevron-right"></i>
            <span><?= e($author['name']) ?></span>
        </nav>
        <div class="profile">
            <?php if (!empty($author['avatar'])): ?>
                <img src="<?= avatarUrl($author['avatar']) ?>" alt="" class="profile-avatar">
            <?php else: ?>
                <span class="avatar-initials avatar-xl"><?= e(initials($author['name'])) ?></span>
            <?php endif; ?>
            <div>
                <span class="eyebrow">Writer</span>
                <h1 class="mb-2"><?= e($author['name']) ?></h1>
                <div class="profile-stats">
                    <span><strong><?= $totalPosts ?></strong> published <?= $totalPosts === 1 ? 'story' : 'stories' ?></span>
                    <?php if (!empty($author['created_at'])): ?>
                        <span><i class="bi bi-calendar3"></i> Joined <?= e(post_date($author['created_at'], 'F Y')) ?></span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</header>

<section class="section pt-4">
    <div class="container">
        <div class="section-heading">
            <h2>Stories by <?= e($author['name']) ?></h2>
        </div>
        <?php if (empty($posts)): ?>
            <div class="empty">
                <img src="<?= asset('images/empty-state.svg') ?>" alt="">
                <h2>No published stories yet</h2>
            </div>
        <?php else: ?>
            <div class="grid-posts">
                <?php foreach ($posts as $post) {
                    $post['author_name'] = $post['author_name'] ?? $author['name'];
                    include __DIR__ . '/../includes/frontend/post-card.php';
                } ?>
            </div>
            <?php render_pagination($currentPage, $totalPages, ['id' => $authorId]); ?>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/frontend/footer.php'; ?>
