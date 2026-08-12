<?php
session_start();
include "config/koneksi.php";

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['id'];

// 1. AMBIL SKOR KUIS TERTINGGI DARI DATABASE
$query_kuis = mysqli_query($conn, "SELECT MAX(skor) as skor_tertinggi FROM hasil_kuis WHERE user_id = '$user_id'");
$data_kuis = mysqli_fetch_assoc($query_kuis);

// Jika belum pernah ikut kuis, beri nilai 0 secara otomatis
$skorKuis = !empty($data_kuis['skor_tertinggi']) ? $data_kuis['skor_tertinggi'] : 0;

// 2. AMBIL DATA DURASI GADGET DARI SESSION (Hasil Cek Terakhir)
// Jika anak belum pernah melakukan cek gawai, kita beri nilai default aman
$durasi_gadget = isset($_SESSION['terakhir_cek_jam']) ? $_SESSION['terakhir_cek_jam'] : 2; 

// Menentukan Skor Game/Bonus dari kedisiplinan gawai anak
// Semakin sedikit bermain gadget, semakin besar bonus poin game-nya!
if($durasi_gadget <= 2){
    $skorGame = 100;
    $statusGadget = "Sehat 😊";
    $statusColor = "#3cd070";
} elseif($durasi_gadget <= 4){
    $skorGame = 60;
    $statusGadget = "Cukup 📢";
    $statusColor = "#ffaa00";
} else {
    $skorGame = 20;
    $statusGadget = "Berlebih ⚠️";
    $statusColor = "#ff4a4a";
}

// Menghitung Total Akumulasi Poin
$total = $skorKuis + $skorGame;

// Menentukan Level Karakter Anak
if($total >= 180){
    $level = "🌟 SmartKids Master Grand";
    $badge_icon = "👑";
    $level_desc = "Kamu adalah pelopor anak hebat era digital!";
} elseif($total >= 130){
    $level = "🥇 Smart Learner Pro";
    $badge_icon = "💎";
    $level_desc = "Sedikit lagi untuk menjadi Master Sejati!";
} elseif($total >= 80){
    $level = "🥈 Active Learner";
    $badge_icon = "⭐";
    $level_desc = "Pertahankan ritme belajarmu yang keren!";
} else {
    $level = "🥉 Beginner Cyber Scout";
    $badge_icon = "🌱";
    $level_desc = "Yuk, selesaikan kuis dan kurangi gadget untuk naik level!";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Prestasi Hebatku - SmartKids 🏆</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;700;800&family=Fredoka:wght@600;700&display=swap');

body {
    background: linear-gradient(135deg, #f5f0ff 0%, #eef7ff 50%, #fff0f6 100%);
    font-family: 'Plus Jakarta Sans', sans-serif;
    min-height: 100vh;
    padding: 40px 0;
}

.card-main-arcade {
    max-width: 880px;
    margin: auto;
    background: rgba(255, 255, 255, 0.9);
    border: 3px solid white;
    backdrop-filter: blur(25px);
    border-radius: 40px;
    padding: 45px;
    box-shadow: 0 30px 60px rgba(124, 92, 183, 0.08);
}

.arcade-title {
    font-family: 'Fredoka', sans-serif;
    font-size: 42px;
    color: #210f43;
    text-align: center;
    margin-bottom: 5px;
}

/* BOX SKOR GAYA BADGE MINI GAME */
.box-arcade {
    background: white;
    border-radius: 28px;
    padding: 25px;
    text-align: center;
    border: 2px solid #f1ecf7;
    box-shadow: 0 10px 25px rgba(0,0,0,0.01);
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.box-arcade:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 30px rgba(124, 92, 183, 0.08);
    border-color: #dcd1ee;
}

.box-arcade h3 { font-size: 36px; margin-bottom: 5px; }
.box-arcade h5 { font-size: 14px; font-weight: 700; color: #837599; text-transform: uppercase; letter-spacing: 0.5px; }

.nilai-arcade {
    font-family: 'Fredoka', sans-serif;
    font-size: 44px;
    font-weight: 700;
    color: #7c5cb7;
    margin-top: 5px;
}

/* BIG LEVEL BADGE RANK */
.badge-box-lux {
    background: linear-gradient(135deg, #fff9e6 0%, #fff2cc 100%);
    border: 2px solid #ffe699;
    border-radius: 32px;
    padding: 35px;
    text-align: center;
    margin-top: 35px;
    position: relative;
    overflow: hidden;
}

.badge-box-lux h3 { font-family: 'Fredoka', sans-serif; color: #b57a00; font-size: 18px; margin-bottom: 8px; }
.badge-box-lux h2 { font-family: 'Fredoka', sans-serif; color: #805600; font-size: 34px; font-weight: 700; }

/* LOWER BADGES GRID */
.mini-badge-card {
    background: white;
    padding: 20px 15px;
    border-radius: 22px;
    border: 2px solid #f6f3fa;
    box-shadow: 0 8px 20px rgba(0,0,0,0.01);
}
.mini-badge-card h4 { font-size: 28px; margin-bottom: 5px; }
.mini-badge-card p { font-size: 14px; font-weight: 700; color: #4b3d61; margin: 0; }

.btn-arcade-back {
    background: #1e103c;
    color: white;
    font-family: 'Fredoka', sans-serif;
    border-radius: 100px;
    padding: 14px 40px;
    font-size: 16px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 12px 25px rgba(30,16,60,0.15);
    transition: all 0.3s;
}

.btn-arcade-back:hover {
    background: #7c5cb7;
    color: white;
    transform: translateY(-2px);
}
</style>
</head>
<body>

<div class="container animate__animated animate__fadeIn">
    <div class="card-main-arcade">
        
        <div class="text-center mb-2"><span style="font-size: 50px;">🏆</span></div>
        <h2 class="arcade-title">Ruang Prestasi Hebatku</h2>
        <p class="text-center text-muted mb-4">Hai detektif pintar, <b><?php echo htmlspecialchars($_SESSION['nama']); ?></b>! Lihat semua poin hasil petualanganmu di sini.</p>

        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="box-arcade">
                    <h3>📚</h3>
                    <h5>Skor Uji Kuis</h5>
                    <div class="nilai-arcade"><?php echo $skorKuis; ?></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="box-arcade">
                    <h3>🎮</h3>
                    <h5>Bonus Disiplin</h5>
                    <div class="nilai-arcade">+<?php echo $skorGame; ?></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="box-arcade">
                    <h3>⭐</h3>
                    <h5>Total Poin</h5>
                    <div class="nilai-arcade" style="color: #ff65b3;"><?php echo $total; ?></div>
                </div>
            </div>
        </div>

        <div class="badge-box-lux">
            <h3>RANKING KARAKTERMU</h3>
            <h2><?php echo $badge_icon . " " . $level; ?></h2>
            <p class="text-muted mb-3"><i>"<?php echo $level_desc; ?>"</i></p>
            <div class="d-inline-block px-4 py-2 rounded-4 text-white font-weight-bold" style="background-color: <?php echo $statusColor; ?>; font-size: 15px; font-weight:700;">
                Kondisi Layar Gawai: <?php echo $statusGadget; ?> (<?php echo $durasi_gadget; ?> Jam/Hari)
            </div>
        </div>

        <h5 class="text-center mt-5 mb-3 font-weight-bold text-uppercase" style="font-size: 13px; letter-spacing: 1.5px; color: #9082a6;">Koleksi Lencana Tercapai</h5>
        <div class="row g-3 text-center">
            <div class="col-6 col-md-3">
                <div class="mini-badge-card" style="<?php echo $skorKuis > 0 ? 'border-color:#bbf7d0; background:#f0fdf4;' : 'opacity:0.4;'; ?>">
                    <h4>🧠</h4>
                    <p>Pakar Kuis</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="mini-badge-card" style="<?php echo $skorGame >= 60 ? 'border-color:#bbf7d0; background:#f0fdf4;' : 'opacity:0.4;'; ?>">
                    <h4>🎮</h4>
                    <p>Game Master</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="mini-badge-card" style="<?php echo $durasi_gadget <= 2 ? 'border-color:#bbf7d0; background:#f0fdf4;' : 'opacity:0.4;'; ?>">
                    <h4>📱</h4>
                    <p>Mata Sehat</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="mini-badge-card" style="<?php echo $total >= 100 ? 'border-color:#bbf7d0; background:#f0fdf4;' : 'opacity:0.4;'; ?>">
                    <h4>📖</h4>
                    <p>Bintang Pelajar</p>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="index.php" class="btn-arcade-back">
                🏠 Kembali ke Beranda Utama
            </a>
        </div>

    </div>
</div>

<script>
// Heartbeat: tandai siswa masih aktif tiap 30 detik selama halaman ini terbuka.
fetch('update_aktivitas.php');
setInterval(function () {
    fetch('update_aktivitas.php');
}, 30000);
</script>

</body>
</html>