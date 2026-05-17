<?php
require_once "../auth/auth-user.php";
requireLogin();

header("Content-Type: application/json");
require_once "../config/connection.php";

// Get Periode 
$periode = $_GET['periode'] ?? null;

// validasi
if (!$periode) {
    http_response_code(422);
    echo json_encode([
        "message" => "Periode is required"
    ]);
    exit;
}

// Monthly mandatory fee
$KAS_WAJIB = 20000;

$sql = "
SELECT
    m.id_murid,
    m.nama,
    m.kelas,
    COALESCE(SUM(t.jumlah), 0) AS total_bayar
FROM murid m
LEFT JOIN transaksi t
    ON m.id_murid = t.id_murid
    AND t.jenis = 'masuk'
    AND t.periode_bulan = ?
GROUP BY m.id_murid
ORDER BY m.nama ASC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $periode);
$stmt->execute();

$result = $stmt->get_result();
$data = [];

while ($row = $result->fetch_assoc()) {
    $totalBayar = (int) $row['total_bayar'];
    $kekurangan = max(0, $KAS_WAJIB - $totalBayar);

    $data[] = [
        "id_murid"     => $row['id_murid'],
        "nama"         => $row['nama'],
        "kelas"        => $row['kelas'],
        "total_bayar"  => $totalBayar,
        "kekurangan"   => $kekurangan
    ];
}

echo json_encode([
    "periode" => $periode,
    "kas_wajib" => $KAS_WAJIB,
    "data" => $data
]);

$stmt->close();
$conn->close();
?>  