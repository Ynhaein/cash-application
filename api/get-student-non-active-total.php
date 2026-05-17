<?php
require_once "../auth/auth-user.php";
requireLogin();

header("Content-Type: application/json");
require_once "../config/connection.php";

$periode = date('Y-m');

$totalMuridResult = $conn->query("SELECT COUNT(*) AS total FROM murid");
$totalMurid = $totalMuridResult->fetch_assoc()['total'];

$sqlAktif = "
SELECT COUNT(*) AS total FROM (
    SELECT id_murid
    FROM transaksi
    WHERE jenis = 'masuk'
      AND periode_bulan = ?
    GROUP BY id_murid
    HAVING SUM(jumlah) >= 20000
) AS aktif_murid
";

$stmt = $conn->prepare($sqlAktif);
$stmt->bind_param("s", $periode);
$stmt->execute();
$aktifResult = $stmt->get_result();
$aktif = $aktifResult->fetch_assoc()['total'];

$nonAktif = $totalMurid - $aktif;

echo json_encode([
    "total" => $nonAktif
]);

$stmt->close();
$conn->close();
?>
