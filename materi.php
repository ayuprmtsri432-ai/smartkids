<?php
session_start();
include "config/koneksi.php";

// Ambil data seluruh materi dari database secara real-time
$query_materi = mysqli_query($conn, "SELECT * FROM materi ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Materi SmartKids - Premium Learning Space</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,500&display=swap');

:root {
    --bg-gradient: linear-gradient(135deg, #fbf7ff 0%, #f0f3ff 50%, #fff0f5 100%);
    --purple-primary: #7c5cb7;
    --text-main: #2d2738;
}

body {
    background: var(--bg-gradient);
    font-family: 'Plus Jakarta Sans', sans-serif;
    min-height: 100vh;
    color: var(--text-main);
    overflow-x: hidden;
    position: relative;
    padding-top: 40px;
}

/* FLUID ORBS BACKDROP */
body::before, body::after {
    content: '';
    position: absolute;
    width: 600px;
    height: 600px;
    border-radius: 50%;
    z-index: -1;
    filter: blur(140px);
    opacity: 0.35;
    pointer-events: none;
}
body::before { background: #ffd3e8; top: 0; right: -10%; }
body::after { background: #d6e4ff; bottom: 0; left: -10%; }

/* AMBIENT BUTTERFLIES */
.butterfly {
    position: absolute;
    font-size: 150px;
    opacity: .04;
    user-select: none;
    pointer-events: none;
    z-index: 0;
}
.b1 { top: 20px; right: 80px; transform: rotate(15deg); }
.b2 { bottom: 50px; left: 50px; transform: rotate(-25deg); }

/* HEADER PREMIUM */
.header-materi {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.65), rgba(255, 255, 255, 0.25));
    border: 1px solid rgba(255, 255, 255, 0.7);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-radius: 35px;
    padding: 50px;
    margin-bottom: 40px;
    box-shadow: 0 30px 60px rgba(0, 0, 0, 0.02);
}

.header-materi h1 {
    font-family: 'Playfair Display', serif;
    font-size: 52px;
    font-weight: 700;
    color: #251442;
    margin-bottom: 12px;
}

.header-materi p {
    color: #6a6175;
    font-size: 16.5px;
    max-width: 700px;
    line-height: 1.6;
}

/* FLOATING STICKY SIDEBAR */
.sidebar-sticky {
    position: sticky;
    top: 40px;
    background: rgba(255, 255, 255, 0.7);
    border: 1px solid rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-radius: 30px;
    padding: 30px 24px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.02);
}

.sidebar-sticky h4 {
    font-size: 16px;
    font-weight: 800;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    color: var(--purple-primary);
    margin-bottom: 25px;
    padding-left: 10px;
}

.sidebar-sticky a {
    display: flex;
    align-items: center;
    padding: 14px 18px;
    color: #554d60;
    text-decoration: none;
    font-weight: 600;
    font-size: 14.5px;
    border-radius: 18px;
    margin-bottom: 10px;
    transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    background: transparent;
}

.sidebar-sticky a:hover {
    background: white;
    color: var(--purple-primary);
    transform: translateX(5px);
    box-shadow: 0 10px 20px rgba(124, 92, 183, 0.06);
}

/* LUXURY CONTENT CARDS */
.section-card {
    background: white;
    border-radius: 35px;
    padding: 50px;
    margin-bottom: 35px;
    border: 2px solid transparent;
    border-bottom: 6px solid var(--purple-primary); /* Warna border bawah default dinamis */
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.015);
    transition: all 0.4s ease;
    scroll-margin-top: 40px;
}

.section-card:hover {
    box-shadow: 0 25px 50px rgba(124, 92, 183, 0.15);
}

/* BADGES */
.badge-topic {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    padding: 6px 16px;
    border-radius: 100px;
    display: inline-block;
    margin-bottom: 18px;
    background: rgba(124, 92, 183, 0.08);
    color: var(--purple-primary);
    border: 1px solid rgba(124, 92, 183, 0.12);
}

.section-card h2 {
    font-size: 32px;
    font-weight: 700;
    color: #1a1523;
    margin-bottom: 22px;
}

.section-card p {
    font-size: 15.5px;
    line-height: 1.8;
    color: #554d60;
    font-weight: 400;
    margin-bottom: 20px;
}

.section-card p:last-of-type {
    margin-bottom: 0;
}

/* BUTTONS */
.btn-back-lux {
    background: #1a1523;
    color: white;
    border: none;
    border-radius: 100px;
    padding: 15px 35px;
    font-size: 15px;
    font-weight: 600;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 15px 30px rgba(26, 21, 35, 0.15);
    text-decoration: none;
    margin-top: 15px;
}

.btn-back-lux:hover {
    background: var(--purple-primary);
    color: white;
    box-shadow: 0 15px 30px rgba(124, 92, 183, 0.3);
    transform: scale(1.02);
}

@media (max-width: 991px) {
    .sidebar-sticky {
        position: relative;
        top: 0;
        margin-bottom: 30px;
    }
}
</style>
</head>

<body>

<div class="butterfly b1">🦋</div>
<div class="butterfly b2">🦋</div>

<div class="container animate__animated animate__fadeIn">

    <div class="header-materi">
        <h1>Materi SmartKids</h1>
        <p class="mb-0">
            Eksplorasi wawasan komprehensif mengenai batasan ideal, dampak psikologis, serta kiat praktis memandu anak di tengah pesatnya lanskap digital secara menyenangkan.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-lg-3">
            <div class="sidebar-sticky">
                <h4>📚 Navigasi Bab</h4>
                <?php 
                // Loop pertama untuk membuat link navigasi berdasarkan data di database
                if(mysqli_num_rows($query_materi) > 0) {
                    while($nav = mysqli_fetch_assoc($query_materi)) {
                ?>
                    <a href="#materi_<?= $nav['id']; ?>">📖 <?= htmlspecialchars($nav['judul_materi']); ?></a>
                <?php 
                    }
                    // Reset pointer data mysql agar bisa di-loop kembali di bagian konten bawah
                    mysqli_data_seek($query_materi, 0); 
                } else {
                    echo "<p class='text-muted small ps-2'>Belum ada bab materi.</p>";
                }
                ?>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="content-stream">

                <?php 
                // Loop kedua untuk memunculkan isi konten materi lengkap
                if(mysqli_num_rows($query_materi) > 0) {
                    while($row = mysqli_fetch_assoc($query_materi)) {
                ?>
                    <div class="section-card" id="materi_<?= $row['id']; ?>">
                        <span class="badge-topic"><?= htmlspecialchars($row['kategori']); ?></span>
                        <h2><?= htmlspecialchars($row['judul_materi']); ?></h2>
                        
                        <p><?= nl2br(htmlspecialchars($row['isi_materi'])); ?></p>
                    </div>
                <?php 
                    }
                } else { 
                ?>
                    <div class="section-card text-center py-5">
                        <h3 class="text-muted">Materi Belum Tersedia</h3>
                        <p class="text-muted mb-0">Silakan isi data materi melalui dashboard admin terlebih dahulu.</p>
                    </div>
                <?php } ?>

                <div class="text-start mt-4 mb-5">
                    <a href="index.php" class="btn btn-back-lux">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                        Kembali ke Dashboard Utama
                    </a>
                </div>

            </div>
        </div>

</div>

<script>
// Heartbeat: tandai siswa masih aktif tiap 30 detik selama halaman ini terbuka.
// Tanpa ini, status "Online" di admin cuma tercatat kalau siswa lagi buka game.
fetch('update_aktivitas.php');
setInterval(function () {
    fetch('update_aktivitas.php');
}, 30000);
</script>

</body>
</html>