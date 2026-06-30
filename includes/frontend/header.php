<?php
$pageTitle = $pageTitle ?? 'BlogCMS';
require_once __DIR__ . '/../../functions/init.php';
$active = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> · BlogCMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="<?= asset('css/site.css') ?>" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg site-nav">
        <div class="container py-2">
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?= base_url('frontend/index.php') ?>">
                <span class="brand-mark">B</span> BlogCMS
            </a>
            <button class="navbar-toggler btn btn-outline-soft" type="button" data-bs-toggle="collapse" data-bs-target="#siteNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="siteNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <li class="nav-item"><a class="nav-link <?= $active === 'index.php' ? 'active' : '' ?>" href="<?= base_url('frontend/index.php') ?>">Home</a></li>
                    <li class="nav-item"><a class="nav-link <?= $active === 'blogs.php' ? 'active' : '' ?>" href="<?= base_url('frontend/blogs.php') ?>">Blogs</a></li>
                    <li class="nav-item"><a class="nav-link <?= $active === 'category.php' ? 'active' : '' ?>" href="<?= base_url('frontend/category.php') ?>">Categories</a></li>
                    <li class="nav-item"><a class="nav-link <?= $active === 'author.php' ? 'active' : '' ?>" href="<?= base_url('frontend/author.php') ?>">Authors</a></li>
                    <li class="nav-item"><a class="nav-link <?= $active === 'search.php' ? 'active' : '' ?>" href="<?= base_url('frontend/search.php') ?>">Search</a></li>
                    <?php if (isset($_SESSION['userId'])): ?>
                        <li class="nav-item ms-lg-2">
                            <a class="badge-soft" href="<?= $_SESSION['role'] === 'admin' ? base_url('admin/dashboard.php') : base_url('author/dashboard.php') ?>">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item ms-lg-2"><a class="btn btn-outline-soft btn-sm" href="<?= base_url('auth/login.php') ?>">Login</a></li>
                        <li class="nav-item ms-lg-2"><a class="btn btn-accent btn-sm" href="<?= base_url('auth/register.php') ?>">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <main>