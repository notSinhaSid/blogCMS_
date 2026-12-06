<?php
require_once __DIR__ . '/../functions/init.php';
require_once __DIR__ . '/../includes/frontend/helpers.php';

$query   = trim($_GET['q'] ?? '');
$results = [];
if ($query !== '') {
    $results = (new Blog($conn))->searchBlogs($query);
}
$navCategories = (new Category($conn))->getAll();

$pageTitle = $query !== '' ? 'Search: ' . $query : 'Search';
require_once __DIR__ . '/../includes/frontend/header.php';
?>

<header class="page-hero page-hero--center">
    <div class="container">
        <span class="eyebrow">Search</span>
        <h1>What would you like to read?</h1>
        <form action="" method="GET" class="search-hero" role="search">
            <i class="bi bi-search"></i>
            <input type="search" name="q" value="<?= e($query) ?>" placeholder="Search by title, author or topic…" aria-label="Search" autofocus>
            <button type="submit" class="btn btn-ink">Search</button>
        </form>
        <?php if (!empty($navCategories)): ?>
            <div class="chip-row justify-content-center mt-3">
                <span class="topics-label">Popular:</span>
                <?php foreach (array_slice($navCategories, 0, 6) as $c): ?>
                    <a class="chip" href="?q=<?= urlencode($c['name']) ?>"><?= e($c['name']) ?></a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</header>

<section class="section pt-4">
    <div class="container">
        <?php if ($query === ''): ?>
            <div class="empty">
                <img src="<?= asset('images/empty-state.svg') ?>" alt="">
                <h2>Start searching</h2>
                <p>Type a keyword above to find stories by title, excerpt, author or topic.</p>
            </div>
        <?php elseif (empty($results)): ?>
            <div class="empty">
                <img src="<?= asset('images/empty-state.svg') ?>" alt="">
                <h2>No results found</h2>
                <p>We couldn't find anything matching “<strong><?= e($query) ?></strong>”. Try different keywords.</p>
                <a href="<?= base_url('frontend/blogs.php') ?>" class="btn btn-ink">Browse latest stories</a>
            </div>
        <?php else: ?>
            <p class="result-count"><?= count($results) ?> result<?= count($results) !== 1 ? 's' : '' ?> for <strong>“<?= e($query) ?>”</strong></p>
            <div class="grid-posts">
                <?php foreach ($results as $post) { include __DIR__ . '/../includes/frontend/post-card.php'; } ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/frontend/footer.php'; ?>
