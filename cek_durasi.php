<?php

session_start();
include "config/koneksi.php";
header('Content-Type: application/json');

if (!isset($_SESSION['id'])) {
    echo json_encode(['error' => 'unauthorized']);
    exit;
}

$BATAS_MENIT = 1; // batas main sebelum game dikunci & diarahkan ke dashboard

$user_id = $_SESSION['id'];


$stmt = mysqli_prepare($conn, "UPDATE users SET durasi = COALESCE(durasi, 0) + 1 WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

// Ambil nilai durasi terbaru setelah diupdate
$stmt2 = mysqli_prepare($conn, "SELECT durasi FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt2, "i", $user_id);
mysqli_stmt_execute($stmt2);
$result = mysqli_stmt_get_result($stmt2);
$row = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt2);

$durasi = (int)($row['durasi'] ?? 0);

echo json_encode([
    'durasi'     => $durasi,
    'batas'      => $BATAS_MENIT,
    'peringatan' => $durasi >= $BATAS_MENIT
]);

