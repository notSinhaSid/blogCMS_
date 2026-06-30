<?php
function checkRole(array $role){
    if(session_status() === PHP_SESSION_NONE){
        session_start();
    }

    if(!isset($_SESSION['userId']) || !isset($_SESSION['role'])){
        header('Location: /auth/login.php');
        exit;
    }

    if(!in_array($_SESSION['role'], $role)){
        http_response_code(403);
        exit('Access Denied!');
    }
}