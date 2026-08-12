<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}

$hasil = "";
$warna = "info";
$icon_pemeriksaan = "📋";

if(isset($_POST['cek'])){

    $umur = $_POST['umur'];
    $jam = $_POST['jam'];
    $aktivitas = $_POST['aktivitas'];

    // SIMPAN DATA KE SESSION AGAR BISA DIBACA DI HALAMAN PRESTASI SECARA INSTAN!
    $_SESSION['terakhir_cek_jam'] = $jam;

    if($jam <= 2){
        $hasil = "Bagus sekali hebat! Penggunaan gadgetmu masih dalam batas aman yang disarankan. Mata dan tubuhmu sehat bugar. Tetap seimbangkan dengan olahraga fisik ya!";
        $warna = "success";
        $icon_pemeriksaan = "🍀 SEHAT & AMAN";
    }
    elseif($jam <= 4){
        $hasil = "Waspada, penggunaan gadgetmu cukup lama dan hampir berlebih. Cobalah mulai membatasi jam bermain game/sosmed kamu dan lakukan rekreasi seru di luar rumah.";
        $warna = "warning";
        $icon_pemeriksaan = "⚠️ STATUS WASPADA";
    }
    else{
        $hasil = "Waduh gawat, penggunaan gadgetmu terlalu lama dan bisa merusak kesehatan mata! Sebaiknya segera matikan gawaimu, terapkan aturan istirahat mata, dan perbanyak mengobrol dengan orang tua.";
        $warna = "danger";
        $icon_pemeriksaan = "🚨 STATUS BAHAYA";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kalkulator Kesehatan Layar Gawai 📱</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;700;800&family=Fredoka:wght@600;700&display=swap');

body {
    background: linear-gradient(135deg, #f4efff 0%, #eef9ff 50%, #fff0f5 100%);
    font-family: 'Plus Jakarta Sans', sans-serif;
    min-height: 100vh;
    padding: 40px 0;
}

.kids-card-form {
    max-width: 740px;
    margin: auto;
    background: white;
    border-radius: 35px;
    padding: 40px;
    box-shadow: 0 20px 50px rgba(124, 92, 183, 0.06);
    border: 2px solid transparent;
}

.kids-card-form h2 {
    font-family: 'Fredoka', sans-serif;
    color: #211043;
    font-size: 38px;
    text-align: center;
    margin-bottom: 30px;
}

.form-label {
    font-weight: 700;
    color: #4b3d61;
    font-size: 15px;
    margin-bottom: 8px;
}

.form-control, .form-select {
    border: 2px solid #f0edf5;
    background: #faf9fc;
    border-radius: 16px;
    padding: 12px 20px;
    font-weight: 600;
    color: #211043;
    transition: all 0.3s;
}

.form-control:focus, .form-select:focus {
    background: white;
    border-color: #7c5cb7;
    box-shadow: 0 0 12px rgba(124, 92, 183, 0.15);
}

.btn-kids-action {
    background: linear-gradient(135deg, #9d7be6 0%, #7c5cb7 100%);
    color: white;
    font-family: 'Fredoka', sans-serif;
    border: none;
    border-radius: 100px;
    padding: 16px;
    font-size: 18px;
    font-weight: 600;
    box-shadow: 0 12px 25px rgba(124, 92, 183, 0.25);
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.btn-kids-action:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 30px rgba(124, 92, 183, 0.35);
    color: white;
}

/* CUSTOM AMBIENT ALERT BOX */
.alert-premium-kids {
    border-radius: 26px;
    padding: 30px;
    border: none;
    box-shadow: 0 15px 30px rgba(0,0,0,0.02);
}
.alert-premium-kids h5 { font-family: 'Fredoka', sans-serif; font-size: 20px; margin-bottom: 12px; }
.alert-premium-kids p { font-size: 15.5px; line-height: 1.6; font-weight: 500; }

.btn-secondary-kids {
    color: #8c819c;
    text-decoration: none;
    font-weight: 700;
    font-size: 15px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: color 0.3s;
}
.btn-secondary-kids:hover { color: #7c5cb7; }
</style>
</head>
<body>

<div class="container animate__animated animate__fadeInUp">
    <div class="kids-card-form">

        <h2>Cek Radar Gadgetmu</h2>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nama Detektif Cilik</label>
                <input type="text" class="form-control" value="<?php echo htmlspecialchars($_SESSION['nama']); ?>" readonly style="background-color: #f1ebfc; border-color: #e2d9f3;">
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Berapa Umurmu? (Tahun)</label>
                    <input type="number" name="umur" class="form-control" placeholder="Contoh: 10" required min="1" max="18">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Durasi Main Gadget Perhari? (Jam)</label>
                    <input type="number" name="jam" class="form-control" placeholder="Contoh: 2" required min="0" max="24">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Aktivitas Layar Terlama Yang Sering Kamu Lakukan?</label>
                <select name="aktivitas" class="form-select" required>
                    <option value="">-- Ketuk Untuk Memilih --</option>
                    <option value="Belajar"> Membaca & Belajar Edukasi</option>
                    <option value="Bermain Game"> Bermain Game Seru</option>
                    <option value="Media Sosial">Menjelajah Media Sosial</option>
                    <option value="Menonton Video"> Menonton Video / Streaming</option>
                </select>
            </div>

            <button type="submit" class="btn btn-kids-action w-100" name="cek">
                 Mulai Analisis Radar Layar!
            </button>
        </form>

        <?php if($hasil != ""){ ?>
        <div class="alert alert-<?php echo $warna; ?> alert-premium-kids mt-4 animate__animated animate__bounceIn">
            <h5><?php echo $icon_pemeriksaan; ?></h5>
            <p><?php echo $hasil; ?></p>
            <hr>
            <span class="fw-bold d-block mb-2">💡 Tips Panduan Sehatmu:</span>
            <ul class="mb-0" style="padding-left: 20px; font-size: 14.5px; line-height: 1.6;">
                <li>Batasi rekreasi layar maksimal hanya 2 jam sehari.</li>
                <li>Gunakan aturan istirahat mata 20-20-20 secara disiplin.</li>
                <li>Lakukan aktivitas fisik seru atau olahraga sore hari di luar.</li>
                <li>Yuk intip perolehan lencanamu sekarang di menu prestasi!</li>
            </ul>
            
            <div class="mt-3 text-end">
                <a href="prestasi.php" class="btn btn-sm btn-light fw-bold rounded-3 px-3 py-2" style="color: #7c5cb7;">🏅 Lihat Efek Koin Prestasiku →</a>
            </div>
        </div>
        <?php } ?>

        <div class="text-center mt-4">
            <a href="index.php" class="btn-secondary-kids">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Kembali ke Beranda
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