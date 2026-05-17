<?php
require_once "../auth/auth-user.php";
requireLogin();
requireRole(['bendahara']);


header("Content-Type: application/json");
require_once "../config/connection.php";

// Get Data From Fetch
$data = json_decode(file_get_contents("php://input"), true);

$studentName  = $data['name'] ?? '';
$studentClass = $data['class'] ?? '';


// Check If Input Empty 
if ($studentName === '' || $studentClass === '') {
    http_response_code(400);
    echo json_encode(["message" => "Data Not Completed"]);
    exit;
}

// Check if this class has students with the same name
$check = $conn->prepare(
    "SELECT id_murid FROM murid WHERE nama = ? AND kelas = ?"
);
$check->bind_param("ss", $studentName, $studentClass);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    http_response_code(409); 
    echo json_encode([
        "message" => "A student with the same name already exists in this class"
    ]);
    exit; 
}

// Query insert
$stmt = $conn->prepare(
    "INSERT INTO murid (nama , kelas) VALUES (?, ?)"
);
$stmt->bind_param("ss", $studentName, $studentClass);

if ($stmt->execute()) {
    echo json_encode(["message" => "Success To Add Student"]);
} else {
    http_response_code(500);
    echo json_encode(["message" => "Failed To Save Data"]);
}
?>