<?php
require_once "../auth/auth-user.php";
requireLogin();

header("Content-Type: application/json");
require_once "../config/connection.php";

$periode = date('Y-m');

$sql = "
SELECT COUNT(*) AS total FROM (
    SELECT id_murid
    FROM transaksi
    WHERE jenis = 'masuk'
      AND periode_bulan = ?
    GROUP BY id_murid
    HAVING SUM(jumlah) >= 20000
) AS aktif_murid
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $periode);
$stmt->execute();
$result = $stmt->get_result();

$data = $result->fetch_assoc();
echo json_encode($data);

$stmt->close();
$conn->close();
?>