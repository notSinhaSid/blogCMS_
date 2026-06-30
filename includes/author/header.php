<?php
$pageTitle = $pageTitle ?? 'Author Area';
require_once __DIR__ . '/../../functions/init.php';
$active = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> · BlogCMS Author</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="<?= asset('css/author.css') ?>" rel="stylesheet">
</head>
<body>
<div id="authorSidebarOverlay" class="sidebar-overlay"></div>
<div class="author-shell">
    <aside class="author-sidebar" id="authorSidebar">
        <div class="brand mb-2">
            <div class="brand-mark">A</div>
            <div>
                <div class="brand-name">Author Studio</div>
                <small class="text-muted">Content workspace</small>
            </div>
        </div>

        <div class="admin-nav">
            <div class="nav-group-title">Content</div>
            <a class="<?= $active === 'dashboard.php' ? 'active' : '' ?>" href="<?= base_url('author/dashboard.php') ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a class="<?= basename($_SERVER['PHP_SELF']) === 'create.php' ? 'active' : '' ?>" href="<?= base_url('author/blogs/create.php') ?>"><i class="bi bi-plus-circle"></i> Create Blog</a>
            <a class="<?= basename($_SERVER['PHP_SELF']) === 'edit.php' ? 'active' : '' ?>" href="<?= base_url('author/blogs/edit.php') ?>"><i class="bi bi-pencil-square"></i> Edit Blog</a>
            <a class="<?= basename($_SERVER['PHP_SELF']) === 'myBlogs.php' ? 'active' : '' ?>" href="<?= base_url('author/blogs/myBlogs.php') ?>"><i class="bi bi-journal-text"></i> My Blogs</a>

            <div class="nav-group-title">System</div>
            <a href="<?= base_url('frontend/index.php') ?>"><i class="bi bi-box-arrow-up-right"></i> View Site</a>
            <a href="<?= base_url('auth/logout.php') ?>"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </aside>

    <div class="author-main">
        <div class="author-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-soft mobile-toggle" id="authorSidebarToggle" type="button"><i class="bi bi-list"></i></button>
                <div class="page-head">
                    <h1><?= e($pageTitle) ?></h1>
                    <p><?= e($pageSubtitle ?? 'Author dashboard and content editor.') ?></p>
                </div>
            </div>
            <span class="chip"><i class="bi bi-person-badge"></i> <?= e($_SESSION['userName'] ?? 'Author') ?></span>
        </div>
        <main class="author-content">
