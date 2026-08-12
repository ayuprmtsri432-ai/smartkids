<?php
session_start();
include "config/koneksi.php";

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin'){
    exit('Akses Ditolak');
}

// 1. PROSES SIMPAN MATERI
if(isset($_POST['simpan_materi'])){
    $judul = mysqli_real_escape_string($conn, $_POST['judul_materi']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi_materi']);
    
    mysqli_query($conn, "INSERT INTO materi (judul_materi, kategori, isi_materi) VALUES ('$judul', '$kategori', '$isi')");
    header("Location: admin_materi.php");
}

// 2. PROSES HAPUS MATERI
if(isset($_GET['hapus_materi'])){
    $id = $_GET['hapus_materi'];
    mysqli_query($conn, "DELETE FROM materi WHERE id='$id'");
    header("Location: admin_materi.php");
}

// 3. PROSES SIMPAN SOAL KUIS
if(isset($_POST['simpan_soal'])){
    $pertanyaan = mysqli_real_escape_string($conn, $_POST['pertanyaan']);
    $a = mysqli_real_escape_string($conn, $_POST['a']);
    $b = mysqli_real_escape_string($conn, $_POST['b']);
    $c = mysqli_real_escape_string($conn, $_POST['c']);
    $d = mysqli_real_escape_string($conn, $_POST['d']);
    $kunci = mysqli_real_escape_string($conn, $_POST['kunci']);
    
    mysqli_query($conn, "INSERT INTO soal (pertanyaan, a, b, c, d, kunci) VALUES ('$pertanyaan', '$a', '$b', '$c', '$d', '$kunci')");
    header("Location: admin_soal.php");
}

// 4. PROSES HAPUS SOAL KUIS
if(isset($_GET['hapus_soal'])){
    $id = $_GET['hapus_soal'];
    mysqli_query($conn, "DELETE FROM soal WHERE id='$id'");
    header("Location: admin_soal.php");
}
?>