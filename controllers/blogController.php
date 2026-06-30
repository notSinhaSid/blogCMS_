<?php
require_once(__DIR__ . '/../config/Database.php');
require_once(__DIR__ . '/../models/Blog.php');

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

$dbObj = new Database();
$conn = $dbObj->getConnection();
$blogObj = new Blog($conn);

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $action = $_POST['action'] ?? '';

    switch($action){

        case 'approve_blog':
            $id = (int)($_POST['blog_id'] ?? 0);

            if(!$id){
                echo json_encode(['status' => 'error', 'message' => 'Invalid blog ID.']);
                exit;
            }

            $result = $blogObj->updateStatus($id, 'approved');
            if($result){
                echo json_encode(['status' => 'success', 'message' => 'Blog approved successfully.']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to approve blog.']);
            }
            break;

        case 'reject_blog':
            $id = (int)($_POST['blog_id'] ?? 0);

            if(!$id){
                echo json_encode(['status' => 'error', 'message' => 'Invalid blog ID.']);
                exit;
            }

            $result = $blogObj->updateStatus($id, 'rejected');
            if($result){
                echo json_encode(['status' => 'success', 'message' => 'Blog rejected.']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to reject blog.']);
            }
            break;

        case 'delete_blog':
            $id = (int)($_POST['blog_id'] ?? 0);

            if(!$id){
                echo json_encode(['status' => 'error', 'message' => 'Invalid blog ID.']);
                exit;
            }

            $result = $blogObj->delete($id);
            if($result){
                echo json_encode(['status' => 'success', 'message' => 'Blog deleted.']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to delete blog.']);
            }
            break;

        default:
            echo json_encode(['status' => 'error', 'message' => 'Unknown action.']);
            break;
    }

} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
