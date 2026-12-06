<?php
$pageTitle = $pageTitle ?? 'BlogCMS';
$pageDescription = $pageDescription ?? 'BlogCMS — stories, ideas and insights from independent writers.';
$bodyClass = $bodyClass ?? '';
require_once __DIR__ . '/../../functions/init.php';
require_once __DIR__ . '/helpers.php';
$active = basename($_SERVER['PHP_SELF']);

if (!isset($navCategories)) {
    $navCategories = (new Category($conn))->getAll();
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> · BlogCMS</title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta property="og:site_name" content="BlogCMS">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <?php if (!empty($pageImage)): ?><meta property="og:image" content="<?= e($pageImage) ?>"><?php endif; ?>
    <meta name="theme-color" content="#C8412A">
    <link rel="icon" type="image/svg+xml" href="<?= asset('images/brand/favicon.svg') ?>">

    <script>
        // Apply saved / preferred colour theme before first paint
        (function () {
            try {
                var t = localStorage.getItem('blogcms-theme') ||
                    (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
                document.documentElement.setAttribute('data-theme', t);
                document.documentElement.setAttribute('data-bs-theme', t);
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;0,9..144,700;0,9..144,800;1,9..144,500&family=Inter:wght@400;500;600;700&family=Source+Serif+4:ital,opsz,wght@0,8..60,400;0,8..60,600;1,8..60,400&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= asset('css/blog.css') ?>" rel="stylesheet">
</head>

<body class="<?= e($bodyClass) ?>">
    <a class="skip-link" href="#main">Skip to content</a>

    <div class="topbar d-none d-md-block">
        <div class="container d-flex justify-content-between align-items-center">
            <span><i class="bi bi-calendar3 me-2"></i><?= date('l, F j, Y') ?></span>
            <span>Independent writing on technology, culture &amp; ideas</span>
        </div>
    </div>

    <header class="site-header" id="siteHeader">
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="brand" href="<?= base_url('frontend/index.php') ?>" aria-label="BlogCMS home">
                    <img src="<?= asset('images/brand/logo-mark.svg') ?>" alt="" width="38" height="38">
                    <span class="brand-word">Blog<span>CMS</span></span>
                </a>

                <div class="d-flex align-items-center gap-1 order-lg-last ms-auto ms-lg-3">
                    <a class="icon-btn" href="<?= base_url('frontend/search.php') ?>" aria-label="Search"><i class="bi bi-search"></i></a>
                    <button class="icon-btn" type="button" id="themeToggle" aria-label="Toggle dark mode">
                        <i class="bi bi-moon-stars theme-icon-light"></i>
                        <i class="bi bi-sun theme-icon-dark"></i>
                    </button>
                    <?php if (isset($_SESSION['userId'])): ?>
                        <a class="btn btn-ink btn-sm ms-2 d-none d-sm-inline-flex" href="<?= ($_SESSION['role'] ?? '') === 'admin' ? base_url('admin/dashboard.php') : base_url('author/dashboard.php') ?>">
                            <i class="bi bi-grid-1x2"></i> Dashboard
                        </a>
                    <?php else: ?>
                        <a class="btn btn-link-ink btn-sm ms-2 d-none d-sm-inline-flex" href="<?= base_url('auth/login.php') ?>">Sign in</a>
                        <a class="btn btn-ink btn-sm d-none d-sm-inline-flex" href="<?= base_url('auth/register.php') ?>">Start writing</a>
                    <?php endif; ?>
                    <button class="icon-btn d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#siteNav" aria-controls="siteNav" aria-expanded="false" aria-label="Toggle navigation">
                        <i class="bi bi-list"></i>
                    </button>
                </div>

                <div class="collapse navbar-collapse" id="siteNav">
                    <ul class="navbar-nav mx-lg-auto">
                        <li class="nav-item"><a class="nav-link <?= $active === 'index.php' ? 'active' : '' ?>" href="<?= base_url('frontend/index.php') ?>">Home</a></li>
                        <li class="nav-item"><a class="nav-link <?= $active === 'blogs.php' ? 'active' : '' ?>" href="<?= base_url('frontend/blogs.php') ?>">Latest</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle <?= $active === 'category.php' ? 'active' : '' ?>" href="<?= base_url('frontend/category.php') ?>" role="button" data-bs-toggle="dropdown" aria-expanded="false">Topics</a>
                            <ul class="dropdown-menu">
                                <?php foreach (array_slice($navCategories, 0, 8) as $c): ?>
                                    <li><a class="dropdown-item" href="<?= base_url('frontend/category.php?slug=' . urlencode($c['slug'])) ?>"><?= e($c['name']) ?></a></li>
                                <?php endforeach; ?>
                                <?php if (!empty($navCategories)): ?><li><hr class="dropdown-divider"></li><?php endif; ?>
                                <li><a class="dropdown-item fw-semibold" href="<?= base_url('frontend/category.php') ?>">All topics <i class="bi bi-arrow-right"></i></a></li>
                            </ul>
                        </li>
                        <li class="nav-item"><a class="nav-link <?= $active === 'author.php' ? 'active' : '' ?>" href="<?= base_url('frontend/author.php') ?>">Writers</a></li>
                        <?php if (!isset($_SESSION['userId'])): ?>
                            <li class="nav-item d-sm-none"><a class="nav-link" href="<?= base_url('auth/login.php') ?>">Sign in</a></li>
                            <li class="nav-item d-sm-none"><a class="nav-link" href="<?= base_url('auth/register.php') ?>">Start writing</a></li>
                        <?php else: ?>
                            <li class="nav-item d-sm-none"><a class="nav-link" href="<?= ($_SESSION['role'] ?? '') === 'admin' ? base_url('admin/dashboard.php') : base_url('author/dashboard.php') ?>">Dashboard</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
        <div class="read-progress" id="readProgress" aria-hidden="true"></div>
    </header>
    <main id="main">
