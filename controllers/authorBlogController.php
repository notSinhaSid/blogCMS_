<?php
require_once(__DIR__ . '/../config/Database.php');
require_once(__DIR__ . '/../models/Blog.php');

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

// Author-only endpoint — must be logged in as author
if(!isset($_SESSION['userId']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'author'){
    echo json_encode(['status' => 'error', 'message' => 'Unauthorised. Please log in as an author.']);
    exit;
}

$dbObj   = new Database();
$conn    = $dbObj->getConnection();
$blogObj = new Blog($conn);
$userId  = (int) $_SESSION['userId'];

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

$action = $_POST['action'] ?? '';

switch($action){

    // ── Create blog ───────────────────────────────────────────
    case 'create_blog':
        $title        = trim($_POST['title']       ?? '');
        $excerpt      = trim($_POST['excerpt']      ?? '');
        $content      = trim($_POST['content']      ?? '');
        $categoryId   = (int)($_POST['category_id'] ?? 0);
        $submitAction = $_POST['submit_action']     ?? 'submit';

        if(empty($title)){
            echo json_encode(['status' => 'error', 'message' => 'Blog title is required.']);
            exit;
        }

        if(empty($content)){
            echo json_encode(['status' => 'error', 'message' => 'Blog content cannot be empty.']);
            exit;
        }

        if(!$categoryId){
            echo json_encode(['status' => 'error', 'message' => 'Please select a category.']);
            exit;
        }

        $status    = ($submitAction === 'draft') ? 'draft' : 'pending';
        $thumbnail = '';

        // Handle thumbnail upload
        if(!empty($_FILES['thumbnail']['name'])){
            $uploadResult = uploadThumbnail($_FILES['thumbnail']);
            if($uploadResult['status'] === 'error'){
                echo json_encode($uploadResult);
                exit;
            }
            $thumbnail = $uploadResult['filename'];
        }

        $result = $blogObj->create($userId, $categoryId, $title, $excerpt, $content, $thumbnail, $status);

        if($result){
            $message = ($status === 'draft') ? 'Draft saved successfully.' : 'Blog submitted for review.';
            echo json_encode(['status' => 'success', 'message' => $message]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to save blog. Please try again.']);
        }
        break;

    // ── Update blog ───────────────────────────────────────────
    case 'update_blog':
        $blogId     = (int)($_POST['blog_id']     ?? 0);
        $title      = trim($_POST['title']        ?? '');
        $excerpt    = trim($_POST['excerpt']       ?? '');
        $content    = trim($_POST['content']       ?? '');
        $categoryId = (int)($_POST['category_id'] ?? 0);

        if(!$blogId){
            echo json_encode(['status' => 'error', 'message' => 'Invalid blog ID.']);
            exit;
        }

        if(empty($title)){
            echo json_encode(['status' => 'error', 'message' => 'Blog title is required.']);
            exit;
        }

        if(empty($content)){
            echo json_encode(['status' => 'error', 'message' => 'Blog content cannot be empty.']);
            exit;
        }

        if(!$categoryId){
            echo json_encode(['status' => 'error', 'message' => 'Please select a category.']);
            exit;
        }

        // Ownership check — author can only edit their own blog
        if(!$blogObj->belongsToAuthor($blogId, $userId)){
            echo json_encode(['status' => 'error', 'message' => 'You do not have permission to edit this blog.']);
            exit;
        }

        // Fetch existing blog for thumbnail fallback
        $existing  = $blogObj->findById($blogId);
        $thumbnail = $existing['thumbnail'] ?? '';

        // Handle new thumbnail upload if provided
        if(!empty($_FILES['thumbnail']['name'])){
            $uploadResult = uploadThumbnail($_FILES['thumbnail']);
            if($uploadResult['status'] === 'error'){
                echo json_encode($uploadResult);
                exit;
            }

            // Delete old thumbnail if it exists
            if(!empty($thumbnail)){
                $oldPath = __DIR__ . '/../assets/uploads/blogs/' . $thumbnail;
                if(file_exists($oldPath)){
                    unlink($oldPath);
                }
            }

            $thumbnail = $uploadResult['filename'];
        }

        // Reset to pending on edit — admin needs to re-review
        $result = $blogObj->update($blogId, $userId, $categoryId, $title, $excerpt, $content, $thumbnail, 'pending');

        if($result){
            echo json_encode(['status' => 'success', 'message' => 'Blog updated and resubmitted for review.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update blog. Please try again.']);
        }
        break;

    // ── Delete blog ───────────────────────────────────────────
    case 'delete_blog':
        $blogId = (int)($_POST['blog_id'] ?? 0);

        if(!$blogId){
            echo json_encode(['status' => 'error', 'message' => 'Invalid blog ID.']);
            exit;
        }

        // Ownership check
        if(!$blogObj->belongsToAuthor($blogId, $userId)){
            echo json_encode(['status' => 'error', 'message' => 'You do not have permission to delete this blog.']);
            exit;
        }

        // Delete thumbnail file if it exists
        $existing = $blogObj->findById($blogId);
        if(!empty($existing['thumbnail'])){
            $thumbPath = __DIR__ . '/../assets/uploads/blogs/' . $existing['thumbnail'];
            if(file_exists($thumbPath)){
                unlink($thumbPath);
            }
        }

        $result = $blogObj->deleteByAuthor($blogId, $userId);

        if($result){
            echo json_encode(['status' => 'success', 'message' => 'Blog deleted successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete blog.']);
        }
        break;

    default:
        echo json_encode(['status' => 'error', 'message' => 'Unknown action.']);
        break;
}

// ── Thumbnail upload helper ───────────────────────────────────
function uploadThumbnail(array $file): array {
    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    $maxSize      = 2 * 1024 * 1024; // 2MB
    $uploadDir    = __DIR__ . '/../assets/uploads/blogs/';

    if($file['error'] !== UPLOAD_ERR_OK){
        return ['status' => 'error', 'message' => 'File upload failed. Please try again.'];
    }

    if($file['size'] > $maxSize){
        return ['status' => 'error', 'message' => 'Thumbnail must be under 2MB.'];
    }

    $mimeType = mime_content_type($file['tmp_name']);
    if(!in_array($mimeType, $allowedTypes)){
        return ['status' => 'error', 'message' => 'Only JPG, PNG and WEBP images are allowed.'];
    }

    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename  = uniqid('thumb_', true) . '.' . strtolower($extension);
    $destination = $uploadDir . $filename;

    if(!move_uploaded_file($file['tmp_name'], $destination)){
        return ['status' => 'error', 'message' => 'Could not save the uploaded file.'];
    }

    return ['status' => 'success', 'filename' => $filename];
}
