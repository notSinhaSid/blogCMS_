<?php
require_once(__DIR__ . '/../config/Database.php');
require_once(__DIR__ . '/../models/Category.php');

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

$dbObj = new Database();
$conn = $dbObj->getConnection();
$categoryObj = new Category($conn);

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $action = $_POST['action'] ?? '';

    switch($action){

        case 'add_category':
            $name = trim($_POST['category_name'] ?? '');
            $slug = trim($_POST['slug'] ?? '');

            if(empty($name)){
                echo json_encode(['status' => 'error', 'message' => 'Category name is required.']);
                exit;
            }

            if(empty($slug)){
                $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name));
                $slug = trim($slug, '-');
            }

            if($categoryObj->slugExists($slug)){
                echo json_encode(['status' => 'error', 'message' => 'A category with this slug already exists.']);
                exit;
            }

            $result = $categoryObj->create($name, $slug);
            if($result){
                echo json_encode(['status' => 'success', 'message' => 'Category added successfully.']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to add category.']);
            }
            break;

        case 'update_category':
            $id   = (int)($_POST['category_id'] ?? 0);
            $name = trim($_POST['category_name'] ?? '');
            $slug = trim($_POST['slug'] ?? '');

            if(!$id || empty($name)){
                echo json_encode(['status' => 'error', 'message' => 'Invalid category data.']);
                exit;
            }

            if(empty($slug)){
                $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name));
                $slug = trim($slug, '-');
            }

            if($categoryObj->slugExists($slug, $id)){
                echo json_encode(['status' => 'error', 'message' => 'A category with this slug already exists.']);
                exit;
            }

            $result = $categoryObj->update($id, $name, $slug);
            if($result){
                echo json_encode(['status' => 'success', 'message' => 'Category updated successfully.']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to update category.']);
            }
            break;

        case 'delete_category':
            $id = (int)($_POST['category_id'] ?? 0);

            if(!$id){
                echo json_encode(['status' => 'error', 'message' => 'Invalid category ID.']);
                exit;
            }

            $result = $categoryObj->delete($id);
            if($result){
                echo json_encode(['status' => 'success', 'message' => 'Category deleted.']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to delete category.']);
            }
            break;

        default:
            echo json_encode(['status' => 'error', 'message' => 'Unknown action.']);
            break;
    }

} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
