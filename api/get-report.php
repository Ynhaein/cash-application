<?php
require_once "../auth/auth-user.php";
requireLogin();

header("Content-Type: application/json");
require_once "../config/connection.php";

$periode = $_GET['periode'] ?? null;

if (!$periode) {
    http_response_code(422);
    echo json_encode(["message" => "Periode is required"]);
    exit;
}

$sql = "
SELECT 
    t.tanggal,
    t.jenis,
    t.keterangan,
    t.jumlah,
    COALESCE(s.nama, '-') AS nama
FROM transaksi t
LEFT JOIN murid s ON t.id_murid = s.id_murid
WHERE t.periode_bulan = ?
ORDER BY t.tanggal ASC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $periode);
$stmt->execute();

$result = $stmt->get_result();

$data = [];
$totalMasuk = 0;
$totalKeluar = 0;

while ($row = $result->fetch_assoc()) {

    if ($row['jenis'] === 'masuk') {
        $totalMasuk += $row['jumlah'];
    } elseif ($row['jenis'] === 'keluar') {
        $totalKeluar += $row['jumlah'];
    }

    $data[] = $row;
}

$saldo = $totalMasuk - $totalKeluar;

echo json_encode([
    "periode" => $periode,
    "total_masuk" => $totalMasuk,
    "total_keluar" => $totalKeluar,
    "saldo" => $saldo,
    "total_transaksi" => count($data),
    "data" => $data
]);

$stmt->close();
$conn->close();
?>
