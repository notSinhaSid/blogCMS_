<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Use whatever domain the site is opened on (localhost:8000 locally, the live domain when hosted).
// Starts with "//" so the browser keeps the page's own http/https.
define('BASE_URL', '//' . ($_SERVER['HTTP_HOST'] ?? 'localhost:8000'));

spl_autoload_register(function ($className) {
    $directories = [
        __DIR__ . '/../models/',
        __DIR__ . '/../config/'
    ];
    foreach ($directories as $dir) {
        $file = $dir . $className . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

function asset(string $path = ''): string {
    return BASE_URL . '/assets/' . ltrim($path, '/');
}

function base_url(string $path = ''): string {
    return BASE_URL . '/' . ltrim($path, '/');
}

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Resolve author avatar with fallback to default SVG
 * Usage: <img src="<?= avatarUrl($author['avatar']) ?>" class="author-avatar-sm">
 */
function avatarUrl(?string $filename): string {
    if ($filename && file_exists(__DIR__ . '/../assets/uploads/avatars/' . $filename)) {
        return asset('uploads/avatars/' . $filename);
    }
    return asset('images/default-avatar.svg');
}

/**
 * Resolve blog thumbnail with fallback
 * Usage: <img src="<?= thumbnailUrl($post['thumbnail']) ?>" class="post-thumb">
 */
function thumbnailUrl(?string $filename): string {
    if ($filename && file_exists(__DIR__ . '/../assets/uploads/blogs/' . $filename)) {
        return asset('uploads/blogs/' . $filename);
    }
    return asset('images/empty-state.svg');
}

$database = new Database();
$conn = $database->getConnection();