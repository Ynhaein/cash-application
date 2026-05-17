<?php 
require_once "../auth/auth-user.php";
requireLogin();
requireRole(['bendahara']);

header("Content-Type: application/json");
require_once "../config/connection.php";

$data = json_decode(file_get_contents("php://input"), true);

$studentId   = $data['studentId']  ?? null;
$monthInflow = $data['monthInflow'] ?? null;  
$numberInflow = $data['numberInflow'] ?? null;
$cashDetail  = $data['cashDetail'] ?? null;

// 🔥 tanggal otomatis
$dateInflow = date("Y-m-d");

if (!$studentId || !$monthInflow || !$numberInflow || !$cashDetail) {
    http_response_code(422);
    echo json_encode(["message" => "Data Not Completed"]);
    exit;
}

$TARGET = 20000;

// 🔥 cek total bulan ini
$checkStmt = $conn->prepare(
    "SELECT COALESCE(SUM(jumlah), 0) as total 
     FROM transaksi 
     WHERE id_murid = ? 
     AND periode_bulan = ? 
     AND jenis = 'masuk'"
);

$checkStmt->bind_param("is", $studentId, $monthInflow);
$checkStmt->execute();
$result = $checkStmt->get_result();
$row = $result->fetch_assoc();
$totalSekarang = (int)$row['total'];
$checkStmt->close();

// 🔥 VALIDASI: SUDAH LUNAS
if ($totalSekarang >= $TARGET) {
    http_response_code(400);
    echo json_encode(["message" => "Bulan ini sudah lunas"]);
    exit;
}

// 🔥 VALIDASI: HARUS 20000 (opsional tapi disarankan)
if ($numberInflow != $TARGET) {
    http_response_code(400);
    echo json_encode(["message" => "Pembayaran harus Rp.20000"]);
    exit;
}

// 🔥 INSERT
$stmt = $conn->prepare(
    "INSERT INTO transaksi (id_murid, tanggal, periode_bulan, jenis, jumlah, keterangan)
     VALUES (?, ?, ?, 'masuk', ?, ?)"
);

$stmt->bind_param("issis", $studentId, $dateInflow, $monthInflow, $numberInflow, $cashDetail);
$stmt->execute();
$stmt->close();

// 🔥 UPDATE STATUS
$updateStmt = $conn->prepare(
    "UPDATE murid SET status = 'aktif' WHERE id_murid = ?"
);
$updateStmt->bind_param("i", $studentId);
$updateStmt->execute();
$updateStmt->close();

echo json_encode(["message" => "Cash inflow Successfully Added"]);
$conn->close();
?>