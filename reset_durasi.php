<?php
/**
 * reset_durasi.php
 * ------------------------------------------------------------
 * Dipanggil sekali setiap kali halaman game.php dibuka (sesi main baru
 * dimulai), supaya durasi main mulai dihitung dari 0 lagi.
 * Tanpa ini, sekali seorang siswa kena peringatan "Perlu Istirahat",
 * statusnya akan tetap begitu selamanya di kunjungan berikutnya,
 * karena durasi tidak pernah balik ke 0.
 * ------------------------------------------------------------
 */
session_start();
include "config/koneksi.php";
header('Content-Type: application/json');

if (!isset($_SESSION['id'])) {
    echo json_encode(['error' => 'unauthorized']);
    exit;
}

$stmt = mysqli_prepare($conn, "UPDATE users SET durasi = 0 WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $_SESSION['id']);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

echo json_encode(['status' => 'ok']);