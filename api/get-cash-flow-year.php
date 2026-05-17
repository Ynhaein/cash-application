<?php
require_once "../auth/auth-user.php";
requireLogin();

header("Content-Type: application/json");
require_once "../config/connection.php";

$sql = "
SELECT 
    DATE_FORMAT(tanggal, '%Y-%m') as bulan,
    SUM(CASE WHEN jenis = 'masuk' THEN jumlah ELSE 0 END) as total_masuk,
    SUM(CASE WHEN jenis = 'keluar' THEN jumlah ELSE 0 END) as total_keluar
FROM transaksi
WHERE tanggal >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
GROUP BY bulan
ORDER BY bulan ASC
";

$result = $conn->query($sql);

$dataMap = [];

// Simpan hasil query ke map
while ($row = $result->fetch_assoc()) {
    $dataMap[$row['bulan']] = [
        "masuk" => (int)$row['total_masuk'],
        "keluar" => (int)$row['total_keluar']
    ];
}

// Buat 12 bulan terakhir lengkap (biar gak bolong)
$labels = [];
$masukData = [];
$keluarData = [];

for ($i = 11; $i >= 0; $i--) {
    $month = date("Y-m", strtotime("-$i month"));
    $labels[] = date("M Y", strtotime($month));

    if (isset($dataMap[$month])) {
        $masukData[] = $dataMap[$month]['masuk'];
        $keluarData[] = $dataMap[$month]['keluar'];
    } else {
        $masukData[] = 0;
        $keluarData[] = 0;
    }
}

echo json_encode([
    "labels" => $labels,
    "masuk" => $masukData,
    "keluar" => $keluarData
]);

$conn->close();
?>
