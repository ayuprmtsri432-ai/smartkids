<?php
session_start();
include "config/koneksi.php";

// Tandai user sudah tidak aktif SAAT ini juga, supaya admin langsung
// melihat status "Offline" begitu siswa logout, bukan menunggu sampai
// jendela waktu online (5 menit) habis dengan sendirinya.
if (isset($_SESSION['id'])) {
    $stmt = mysqli_prepare($conn, "UPDATE users SET last_activity = (NOW() - INTERVAL 1 HOUR) WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $_SESSION['id']);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

session_destroy();

header("Location: login.php");
exit;