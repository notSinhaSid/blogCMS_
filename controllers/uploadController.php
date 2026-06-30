<?php
require_once __DIR__ . '/../functions/init.php';
require_once __DIR__ . '/../middleware/roleCheck.php';

checkRole(['author']);

header('Content-Type: application/json');

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Check file exists in request
if (empty($_FILES['file'])) {
    http_response_code(400);
    echo json_encode(['error' => 'No file received']);
    exit;
}

$file  = $_FILES['file'];
$error = $file['error'];

if ($error !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['error' => 'Upload error code: ' . $error]);
    exit;
}

// Validate MIME type
$allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
$mime         = mime_content_type($file['tmp_name']);

if (!in_array($mime, $allowedMimes)) {
    http_response_code(415);
    echo json_encode(['error' => 'Invalid file type. Only JPG, PNG, WEBP, GIF allowed.']);
    exit;
}

// Validate file size — max 3MB
$maxSize = 3 * 1024 * 1024;
if ($file['size'] > $maxSize) {
    http_response_code(413);
    echo json_encode(['error' => 'File too large. Maximum size is 3MB.']);
    exit;
}

// Build upload path
$uploadDir = __DIR__ . '/../assets/uploads/content/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Unique filename — preserve extension from MIME
$mimeExtMap = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
    'image/gif'  => 'gif',
];
$ext      = $mimeExtMap[$mime];
$filename = uniqid('content_', true) . '.' . $ext;
$destPath = $uploadDir . $filename;

if (!move_uploaded_file($file['tmp_name'], $destPath)) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to save file']);
    exit;
}

// Return location TinyMCE expects
echo json_encode([
    'location' => BASE_URL . '/assets/uploads/content/' . $filename
]);