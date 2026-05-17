<?php
require_once "../auth/auth-user.php";
requireLogin();

header("Content-Type: application/json");
require_once "../config/connection.php";

$periode = date('Y-m');

$sql = "
SELECT 
    m.id_murid,
    COALESCE(SUM(t.jumlah), 0) as total_bayar
FROM murid m
LEFT JOIN transaksi t 
    ON m.id_murid = t.id_murid
    AND t.jenis = 'masuk'
    AND t.periode_bulan = ?
GROUP BY m.id_murid
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $periode);
$stmt->execute();
$result = $stmt->get_result();

$lunas = 0;
$sebagian = 0;
$belum = 0;

while ($row = $result->fetch_assoc()) {
    $total = (int)$row['total_bayar'];

    if ($total >= 20000) {
        $lunas++;
    } elseif ($total > 0) {
        $sebagian++;
    } else {
        $belum++;
    }
}

echo json_encode([
    "lunas" => $lunas,
    "sebagian" => $sebagian,
    "belum" => $belum
]);

$stmt->close();
$conn->close();
?>
