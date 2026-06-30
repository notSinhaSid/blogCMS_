<?php
require_once(__DIR__ . '/../config/Database.php');
require_once(__DIR__ . '/../models/User.php');
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}

$dbObj = new Database();
$conn = $dbObj->getConnection();
$userObj = new User($conn);

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $action = $_POST['action'];

    switch($action){
        case 'register':
            $name = $_POST['name']??'';
            $email = $_POST['email']??'';
            $password = $_POST['password']??'';
            $confirmPassword = $_POST['confirmPassword']??'';

            if(empty($name) || empty($email) || empty($password) || empty($confirmPassword)){
                echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
                exit;
            }

            if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
                echo json_encode(['status' => 'error', 'message' => 'Invalid email format.']);
                exit;
            }
            if($password !== $confirmPassword){
                echo json_encode(['status' => 'error', 'message' => 'Passwords do not match.']);
                exit;
            }

            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            $result = $userObj->create($name, $email, $hashedPassword);
            if($result){
                echo json_encode(['status' => 'success', 'message' => 'User registered successfully.']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to register user.']);
            }
            break;

        case 'login':
            $email = $_POST['email']??'';
            $password = $_POST['password']??'';
            
            
            if(empty($email) || empty($password)){
                echo json_encode([
                    'status' => 'error', 
                    'message' => 'Email and password are required.'
                ]);
                exit;
            }

            $checkUser = $userObj->findByEmail($email);
            if(!$checkUser || !password_verify($password, $checkUser['password'])){
                echo json_encode([
                    'status' =>  'error',
                    'message' => 'Invalid email or password.',
                ]);
                exit();
            }

            $_SESSION['userId'] = $checkUser['id'];
            $_SESSION['userName'] = $checkUser['name'];
            $_SESSION['userEmail'] = $checkUser['email'];
            $_SESSION['role'] = $checkUser['role'];
           echo json_encode([
            'status' => 'success',
            'message' => 'Login successful.',
            'role' => $checkUser['role'],
           ]);
            break;

        case 'admin-login':
            $email = $_POST['email']??'';
            $password = $_POST['password']??'';

            if(empty($email) || empty($password)){
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Email and password are required.'
                ]);
                exit;
            }

            $checkUser = $userObj->findByEmail($email);
            if(!$checkUser || !password_verify($password, $checkUser['password'])){
                echo json_encode([
                    'status' =>  'error',
                    'message' => 'Invalid email or password.',
                ]);
                exit();
            }

            if($checkUser['role'] !== 'admin'){
                echo json_encode([
                    'status' =>  'error',
                    'message' => 'Access denied. Only administrators can log in here.',
                ]);
                exit();
            }

            $_SESSION['userId'] = $checkUser['id'];
            $_SESSION['userName'] = $checkUser['name'];
            $_SESSION['userEmail'] = $checkUser['email'];
            $_SESSION['role'] = $checkUser['role'];
           echo json_encode([
            'status' => 'success',
            'message' => 'Admin login successful.',
            'role' => $checkUser['role'],
           ]);
            break;
    }
}