<?php
require_once "../auth/auth-user.php";
requireLogin();

header("Content-Type: application/json");
require_once "../config/connection.php";

$sql = "
SELECT id_murid, nama, kelas, status
FROM murid
WHERE status = 'non-aktif'
ORDER BY id_murid ASC
";

$result = $conn->query($sql);

$students = [];

while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}

echo json_encode($students);

$conn->close();
?>
