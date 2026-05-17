<?php
require_once "../auth/auth-user.php";
requireLogin();

header("Content-Type: application/json");
require_once "../config/connection.php";

$sql = "
SELECT
    SUM(CASE WHEN jenis = 'masuk' THEN jumlah ELSE 0 END) AS total_masuk,
    SUM(CASE WHEN jenis = 'keluar' THEN jumlah ELSE 0 END) AS total_keluar
FROM transaksi
";

$result = $conn->query($sql);
$data = $result->fetch_assoc();

$totalCash = ($data['total_masuk'] ?? 0) - ($data['total_keluar'] ?? 0);

echo json_encode([
    "total_cash" => $totalCash,
    "total_masuk" => $data['total_masuk'] ?? 0,
    "total_keluar" => $data['total_keluar'] ?? 0
]);

$conn->close();
?>