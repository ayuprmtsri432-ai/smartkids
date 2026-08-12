<?php
session_start();
include "config/koneksi.php";

if(!isset($_SESSION['id'])){
    exit("Unauthorized");
}

$user = $_SESSION['id'];
$skor = isset($_POST['skor']) ? (int)$_POST['skor'] : 0;

if($skor >= 300){ $level = "SmartKids Master"; }
elseif($skor >= 200){ $level = "Smart Explorer"; }
elseif($skor >= 100){ $level = "Smart Learner"; }
else{ $level = "Beginner"; }

// Simpan ke database
mysqli_query($conn,"INSERT INTO hasil_game(user_id, skor, level) VALUES('$user','$skor','$level')");

// Log Aktivitas Admin
$nama_user = $_SESSION['nama'];
mysqli_query($conn, "INSERT INTO log_aktivitas(nama_user, aktivitas) VALUES('$nama_user', 'Menyelesaikan game dengan skor: $skor ($level)')");

echo "OK";
?>