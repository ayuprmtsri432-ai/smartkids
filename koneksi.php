<?php
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "smartkids_db"
);

if (!$conn) {
    die("Koneksi gagal");
}
?>