<?php
require_once "../auth/auth-user.php";
requireLogin();
requireRole(['bendahara']);


header('Content-Type: application/json');
header('Access-Control-Allow-Methods: DELETE');
require_once "../config/connection.php";

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode([
        "message" => "Database connection failed"
    ]);
    exit;
}

// Get ID dari URL
$path = explode('/', $_SERVER['REQUEST_URI']);
$id = end($path);

if (!$id || !is_numeric($id)) {
    http_response_code(400);
    echo json_encode([
        "message" => "Invalid student ID"
    ]);
    exit;
}

// Delete data
$stmt = $conn->prepare(
    "DELETE FROM murid WHERE id_murid = ?"
);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode([
        "message" => "Student deleted successfully"
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "message" => "Failed to delete student"
    ]);
}

$stmt->close();
$conn->close();
?>
