<?php
require_once "../auth/auth-user.php";
requireLogin();
requireRole(['bendahara']);


header("Content-Type: application/json");
require_once "../config/connection.php";

$data = json_decode(file_get_contents("php://input"), true);

$dateOut    = $data['dateOut'] ?? null;
$numberOut  = $data['numberOut'] ?? null;
$detailOut  = $data['cashOutReceiptDetails'] ?? null;

if (!$dateOut || !$numberOut || !$detailOut) {
    http_response_code(422);
    echo json_encode(["message" => "Data Not Completed"]);
    exit;
}

// Get current cash balance
$saldoQuery = "
SELECT
    SUM(CASE WHEN jenis = 'masuk' THEN jumlah ELSE 0 END) -
    SUM(CASE WHEN jenis = 'keluar' THEN jumlah ELSE 0 END)
AS saldo
FROM transaksi
";

$saldoResult = $conn->query($saldoQuery);
$saldoData = $saldoResult->fetch_assoc();
$saldo = $saldoData['saldo'] ?? 0;

// Validation: cash out > saldo
if ($numberOut > $saldo) {
    http_response_code(400);
    echo json_encode([
        "message" => "Cash out exceeds available balance",
        "saldo" => $saldo
    ]);
    exit;
}

$stmt = $conn->prepare(
    "INSERT INTO transaksi (id_murid, tanggal, periode_bulan, jenis, jumlah, keterangan)
     VALUES (NULL, ?, ?, 'keluar', ?, ?)"
);

$periode = date('Y-m', strtotime($dateOut));

$stmt->bind_param("ssis", $dateOut, $periode, $numberOut, $detailOut);

if ($stmt->execute()) {
    echo json_encode(["message" => "Cash out successfully added"]);
} else {
    http_response_code(500);
    echo json_encode(["message" => "Failed to add cash out"]);
}

$stmt->close();
$conn->close();
?>