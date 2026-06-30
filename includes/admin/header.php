<?php
$pageTitle = $pageTitle ?? 'Admin Panel';
require_once __DIR__ . '/../../functions/init.php';
$active = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> · BlogCMS Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="<?= asset('css/admin.css') ?>" rel="stylesheet">
</head>
<body>
<div id="sidebarOverlay" class="sidebar-overlay"></div>
<div class="admin-wrapper">
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <div class="brand-mark">B</div>
            <div>
                <div class="brand-name">BlogCMS</div>
                <small class="text-muted">Admin Workspace</small>
            </div>
        </div>

        <div class="admin-nav">
            <div class="nav-group-title">Overview</div>
            <a class="<?= in_array($active, ['dashboard.php']) ? 'active' : '' ?>" href="<?= base_url('admin/dashboard.php') ?>"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
            <a class="<?= in_array($active, ['categories.php']) ? 'active' : '' ?>" href="<?= base_url('admin/categories.php') ?>"><i class="bi bi-tags-fill"></i> Categories</a>
            <a class="<?= in_array($active, ['pending.php']) ? 'active' : '' ?>" href="<?= base_url('admin/blogs/pending.php') ?>"><i class="bi bi-hourglass-split"></i> Pending Blogs</a>
            <a class="<?= in_array($active, ['approved.php']) ? 'active' : '' ?>" href="<?= base_url('admin/blogs/approved.php') ?>"><i class="bi bi-check2-circle"></i> Approved Blogs</a>
            <a class="<?= in_array($active, ['authors.php']) ? 'active' : '' ?>" href="<?= base_url('admin/authors.php') ?>"><i class="bi bi-people-fill"></i> Authors</a>

            <div class="nav-group-title">System</div>
            <a href="<?= base_url('frontend/index.php') ?>"><i class="bi bi-box-arrow-up-right"></i> View Site</a>
            <a href="<?= base_url('auth/logout.php') ?>"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </aside>

    <div class="main-area">
        <div class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-soft mobile-toggle" id="sidebarToggle" type="button">
                    <i class="bi bi-list"></i>
                </button>
                <div class="page-head">
                    <h1><?= e($pageTitle) ?></h1>
                    <p><?= e($pageSubtitle ?? 'Dark, consistent, responsive admin workspace.') ?></p>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="chip"><i class="bi bi-shield-lock"></i> <?= e($_SESSION['userName'] ?? 'Admin') ?></span>
                <a class="btn btn-outline-soft btn-sm" href="<?= base_url('auth/logout.php') ?>">Logout</a>
            </div>
        </div>
        <main class="content-wrap">
