<?php
require_once "../auth/auth-user.php";
requireLogin();
requireRole(['walikelas']);

header("Content-Type: application/json");
require_once "../config/connection.php";

$result = $conn->query(
    "SELECT id_murid, nama, kelas, status FROM murid ORDER BY id_murid ASC"
);

$students = [];

while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}

echo json_encode($students);
?>