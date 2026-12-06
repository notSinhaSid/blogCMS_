<?php
http_response_code(404);
require_once __DIR__ . '/functions/init.php';
$pageTitle = 'Page not found';
require_once __DIR__ . '/includes/frontend/header.php';
?>

<section class="section">
    <div class="container">
        <div class="error-page">
            <div class="error-code">4<span>0</span>4</div>
            <h1>This page has gone off the record.</h1>
            <p>The story you're looking for doesn't exist, has been unpublished or may have moved.</p>
            <form action="<?= base_url('frontend/search.php') ?>" method="GET" class="search-hero mx-auto my-4" role="search">
                <i class="bi bi-search"></i>
                <input type="search" name="q" placeholder="Search for a story…" aria-label="Search">
                <button type="submit" class="btn btn-ink">Search</button>
            </form>
            <div class="d-flex flex-wrap gap-2 justify-content-center">
                <a href="<?= base_url('frontend/index.php') ?>" class="btn btn-ink"><i class="bi bi-house"></i> Back to home</a>
                <a href="<?= base_url('frontend/blogs.php') ?>" class="btn btn-outline-ink">Latest stories</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/frontend/footer.php'; ?>
