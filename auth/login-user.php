<?php
session_start();
header("Content-Type: application/json");
require_once "../config/connection.php";

$data = json_decode(file_get_contents("php://input"), true);

$username = $data['username'] ?? '';
$password = $data['password'] ?? '';

if(!$username || !$password){
    http_response_code(400);
    echo json_encode(["message" => "Username dan password wajib diisi"]);
    exit;
}

$stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if(!$user || !password_verify($password, $user['password'])){
    http_response_code(401);
    echo json_encode(["message" => "Username atau password salah"]);
    exit;
}

$_SESSION['user_id'] = $user['id_user'];
$_SESSION['username'] = $user['username'];
$_SESSION['role'] = $user['role'];

echo json_encode([
    "message" => "Login berhasil",
    "role" => $user['role']
]);
?> 