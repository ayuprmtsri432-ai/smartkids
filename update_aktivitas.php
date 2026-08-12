<?php
/**
 * update_aktivitas.php
 * ------------------------------------------------------------
 * Endpoint AJAX "heartbeat". Dipanggil berkala (lihat game.php) selama
 * siswa aktif membuka halaman, supaya last_activity selalu ter-update.
 * Tanpa ini, last_activity cuma keisi sekali saat login, sehingga status
 * "Online" di admin jadi tidak akurat (siswa yang sudah tidak aktif
 * tetap terlihat online sampai 5 menit sejak LOGIN, bukan sejak
 * aktivitas terakhirnya).
 * ------------------------------------------------------------
 */
session_start();
include "config/koneksi.php";
header('Content-Type: application/json');

if (!isset($_SESSION['id'])) {
    echo json_encode(['error' => 'unauthorized']);
    exit;
}

$uid = $_SESSION['id'];
$stmt = mysqli_prepare($conn, "UPDATE users SET last_activity = NOW() WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $uid);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

echo json_encode(['status' => 'ok']);