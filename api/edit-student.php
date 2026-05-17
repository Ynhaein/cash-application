<?php 
require_once "../auth/auth-user.php";
requireLogin();
requireRole(['bendahara']);


header('Content-Type: application/json');
header('Access-Control-Allow-Methods: PUT');
require_once "../config/connection.php";

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["message" => "Database connection failed"]);
    exit;
}

// Get ID from URL
$path = explode('/', $_SERVER['REQUEST_URI']);
$id = end($path);

if (!$id || !is_numeric($id)) {
    http_response_code(400);
    echo json_encode(["message" => "Invalid student ID"]);
    exit;
}

// Get JSON body
$data = json_decode(file_get_contents("php://input"), true);

$name   = $data['name']   ?? null;
$kelas  = $data['class']  ?? null;
$status = $data['status'] ?? null;

// Validation
if (!$name || !$kelas || !$status) {
    http_response_code(422);
    echo json_encode(["message" => "Name, class and status are required"]);
    exit;
}

// Validate enum manually (important biar gak bisa inject)
$allowedStatus = ['aktif', 'non-aktif'];
if (!in_array($status, $allowedStatus)) {
    http_response_code(422);
    echo json_encode(["message" => "Invalid status value"]);
    exit;
}

// Duplicate check (exclude current ID)
$check = $conn->prepare(
    "SELECT id_murid FROM murid 
     WHERE nama = ? AND kelas = ? AND id_murid != ?"
);
$check->bind_param("ssi", $name, $kelas, $id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    http_response_code(409);
    echo json_encode([
        "message" => "Student with same name already exists in this class"
    ]);
    exit;
}

// UPDATE (DITAMBAHKAN STATUS)
$stmt = $conn->prepare(
    "UPDATE murid 
     SET nama = ?, kelas = ?, status = ? 
     WHERE id_murid = ?"
);

$stmt->bind_param("sssi", $name, $kelas, $status, $id);

if ($stmt->execute()) {
    echo json_encode(["message" => "Student updated successfully"]);
} else {
    http_response_code(500);
    echo json_encode(["message" => "Failed to update student"]);
}

$stmt->close();
$conn->close();
?>
