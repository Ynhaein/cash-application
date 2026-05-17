<?php
session_start();

function requireLogin() {
    if(!isset($_SESSION['user_id'])){
        http_response_code(401);
        echo json_encode([
            "message" => "Unauthorized"
        ]);
        exit;
    }
}

function requireRole($allowedRoles = []) {
    if(!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowedRoles)){
        http_response_code(403);
        echo json_encode([
            "message" => "Forbidden"
        ]);
        exit;
    }
}
?>