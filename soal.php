<?php
session_start();
include "config/koneksi.php";

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['submit'])){

    $skor = 0;
    $soal = mysqli_query($conn,"SELECT * FROM soal");

    while($s = mysqli_fetch_assoc($soal)){
        $jawaban_user = $_POST['jawaban'][$s['id']] ?? '';
        if($jawaban_user == $s['jawaban']){
            $skor += 10;
        }
    }

    $user_id = $_SESSION['id'];
    mysqli_query($conn, "INSERT INTO hasil_kuis(user_id, skor) VALUES('$user_id','$skor')");

    $_SESSION['skor_terakhir'] = $skor;
    header("Location:hasil.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SmartKids Mega Quiz Arcade 🚀</title>

<!-- Bootstrap 5 & Animate.css -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Fredoka:wght@500;700&display=swap');

:root {
    --purple-arcade: #7c5cb7;
    --neon-pink: #ff65b3;
    --mint-glow: #3cd070;
    --glass-bg: rgba(255, 255, 255, 0.75);
}

body {
    background: linear-gradient(135deg, #f3f0ff 0%, #eef7ff 50%, #fff0f6 100%);
    font-family: 'Plus Jakarta Sans', sans-serif;
    min-height: 100vh;
    padding: 30px 0 80px 0;
    position: relative;
    overflow-x: hidden;
}

/* INTERACTIVE PROGRESS FLOATING PANEL */
.sticky-progress-container {
    position: sticky;
    top: 20px;
    z-index: 1000;
    max-width: 780px;
    margin: 0 auto 35px auto;
}

.progress-card {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(25px);
    -webkit-backdrop-filter: blur(25px);
    border: 2px solid white;
    border-radius: 24px;
    padding: 18px 28px;
    box-shadow: 0 15px 35px rgba(124, 92, 183, 0.08);
}

.progress-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-family: 'Fredoka', sans-serif;
    font-size: 15px;
    color: #4b3d61;
    margin-bottom: 8px;
}

.progress-bar-wrapper {
    background: #e5def2;
    height: 14px;
    border-radius: 100px;
    overflow: hidden;
    position: relative;
}

.progress-bar-fill {
    background: linear-gradient(90deg, var(--neon-pink) 0%, var(--purple-arcade) 100%);
    width: 0%;
    height: 100%;
    border-radius: 100px;
    transition: width 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 0 10px rgba(255, 101, 179, 0.4);
}

/* HEADER STYLE */
.arcade-header {
    text-align: center;
    margin-bottom: 40px;
}

.arcade-header h1 {
    font-family: 'Fredoka', sans-serif;
    font-size: 46px;
    font-weight: 700;
    color: #231245;
}

/* GAMIFIED QUESTION CARDS */
.quiz-wrapper {
    max-width: 780px;
    margin: auto;
}

.soal-card-arcade {
    background: white;
    border: 2px solid transparent;
    border-radius: 32px;
    padding: 35px;
    margin-bottom: 25px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.015);
    transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
}

/* Efek Redup Otomatis Jika Belum Aktif/Sudah Selesai */
.soal-card-arcade.completed {
    opacity: 0.65;
    transform: scale(0.98);
}

.soal-title-zone {
    font-family: 'Fredoka', sans-serif;
    font-size: 21px;
    color: #1e103c;
    margin-bottom: 25px;
    display: flex;
    gap: 15px;
    align-items: flex-start;
}

.quest-badge {
    background: #f1ebfc;
    color: var(--purple-arcade);
    padding: 4px 14px;
    border-radius: 14px;
    font-size: 15px;
    font-weight: 700;
}

/* PREMIUM CLICKABLE ARCADE OPTIONS */
.arcade-option {
    position: relative;
    display: flex;
    align-items: center;
    padding: 18px 24px;
    background: #faf9fd;
    border: 2px solid #eae5f2;
    border-radius: 20px;
    margin-bottom: 12px;
    cursor: pointer;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Sembunyikan Radio Button Bawaan Browser */
.arcade-option input[type="radio"] {
    position: absolute;
    opacity: 0;
    cursor: pointer;
}

/* Custom Visual Indicator (Bulatan Huruf A, B, C) */
.option-marker {
    width: 32px;
    height: 32px;
    border-radius: 12px;
    background: white;
    border: 2px solid #d4cbe3;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 14px;
    color: #72638c;
    margin-right: 16px;
    transition: all 0.2s;
    flex-shrink: 0;
}

.option-text {
    font-size: 15.5px;
    font-weight: 600;
    color: #493f5c;
}

/* Hover Effect */
.arcade-option:hover {
    background: #ffffff;
    border-color: #cbbce3;
    transform: translateX(4px);
}

/* State Terpilih Sempurna (Checked) */
.arcade-option:has(input[type="radio"]:checked) {
    background: linear-gradient(135deg, #ffffff 0%, #f6f0ff 100%);
    border-color: var(--purple-arcade);
    box-shadow: 0 10px 25px rgba(124, 92, 183, 0.1);
    transform: scale(1.01) translateX(6px);
}

.arcade-option:has(input[type="radio"]:checked) .option-marker {
    background: var(--purple-arcade);
    border-color: var(--purple-arcade);
    color: white;
    box-shadow: 0 0 10px rgba(124, 92, 183, 0.4);
}

/* Merubah Huruf Menjadi Tanda Centang Saat Dipilih */
.arcade-option:has(input[type="radio"]:checked) .option-marker::after {
    content: '✓';
}
.arcade-option:has(input[type="radio"]:checked) .option-marker span {
    display: none;
}

/* HERO TRANSMIT BUTTON */
.btn-arcade-submit {
    background: linear-gradient(135deg, #1e103c 0%, #341b66 100%);
    color: white;
    font-family: 'Fredoka', sans-serif;
    border: none;
    border-radius: 100px;
    padding: 18px 55px;
    font-size: 18px;
    font-weight: 600;
    box-shadow: 0 15px 35px rgba(30, 16, 60, 0.2);
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    display: inline-flex;
    align-items: center;
    gap: 12px;
    margin-top: 25px;
}

.btn-arcade-submit:hover {
    transform: translateY(-4px) scale(1.03);
    box-shadow: 0 20px 40px rgba(124, 92, 183, 0.3);
    color: white;
}
</style>
</head>

<body>

<div class="container animate__animated animate__fadeIn">

    <!-- HEADER TITLE -->
    <div class="arcade-header mt-4">
        <h1>Kuis Pintar SmartKids 🌟</h1>
    </div>

    <!-- LIVE INTERACTIVE FLOATING TRACKER -->
    <div class="sticky-progress-container">
        <div class="progress-card">
            <div class="progress-info">
                <span><span id="answered-count">0</span> dari <span id="total-count">0</span> Misi Terjawab</span>
                <span id="percent-label" class="fw-bold text-primary">0% Selesai</span>
            </div>
            <div class="progress-bar-wrapper">
                <div class="progress-bar-fill" id="progress-bar"></div>
            </div>
        </div>
    </div>

    <!-- QUIZ STREAM -->
    <div class="quiz-wrapper">
        <form method="POST" id="arcadeQuizForm">

        <?php
        $soal = mysqli_query($conn,"SELECT * FROM soal");
        $nomor = 1;

        while($row = mysqli_fetch_assoc($soal)){
            $soal_id = $row['id'];
        ?>

        <!-- KARTU SOAL -->
        <div class="soal-card-arcade" data-soal-group="<?php echo $soal_id; ?>">
            <div class="soal-title-zone">
                <span class="quest-badge">Misi <?php echo $nomor++; ?></span>
                <div><?php echo htmlspecialchars($row['pertanyaan']); ?></div>
            </div>

            <!-- Opsi A -->
            <label class="arcade-option">
                <input type="radio" name="jawaban[<?php echo $soal_id; ?>]" value="A" required>
                <div class="option-marker"><span>A</span></div>
                <div class="option-text"><?php echo htmlspecialchars($row['opsi_a']); ?></div>
            </label>

            <!-- Opsi B -->
            <label class="arcade-option">
                <input type="radio" name="jawaban[<?php echo $soal_id; ?>]" value="B">
                <div class="option-marker"><span>B</span></div>
                <div class="option-text"><?php echo htmlspecialchars($row['opsi_b']); ?></div>
            </label>

            <!-- Opsi C -->
            <label class="arcade-option">
                <input type="radio" name="jawaban[<?php echo $soal_id; ?>]" value="C">
                <div class="option-marker"><span>C</span></div>
                <div class="option-text"><?php echo htmlspecialchars($row['opsi_c']); ?></div>
            </label>
        </div>

        <?php } ?>

        <!-- SUBMIT ACTION -->
        <div class="text-center mb-5">
            <button type="submit" name="submit" class="btn btn-arcade-submit">
                🚀 Kirim & Lihat Hasil Nilai!
            </button>
        </div>

        </form>
    </div>
</div>

<!-- JAVASCRIPT ENGINE UNTUK LIVE INTERACTIVE PROGRESS -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    const form = document.getElementById("arcadeQuizForm");
    const cards = document.querySelectorAll(".soal-card-arcade");
    const progressBar = document.getElementById("progress-bar");
    const answeredCountEl = document.getElementById("answered-count");
    const totalCountEl = document.getElementById("total-count");
    const percentLabel = document.getElementById("percent-label");

    const totalQuestions = cards.length;
    totalCountEl.textContent = totalQuestions;

    function updateLiveProgress() {
        let answered = 0;
        
        cards.forEach(card => {
            const hasChecked = card.querySelector('input[type="radio"]:checked');
            if (hasChecked) {
                answered++;
                card.classList.add("completed"); // Beri efek redup cerdas jika bab ini selesai diklik
            } else {
                card.classList.remove("completed");
            }
        });

        answeredCountEl.textContent = answered;
        const percentage = Math.round((answered / totalQuestions) * 100) || 0;
        progressBar.style.width = percentage + "%";
        percentLabel.textContent = percentage + "% Selesai";
    }

    // Pasang Event Listener Real-Time di Setiap Input Radio
    form.addEventListener("change", updateLiveProgress);
    
    // Jalankan kalkulasi inisial awal saat halaman pertama dimuat
    updateLiveProgress();
});
</script>

<script>
// Heartbeat: tandai siswa masih aktif tiap 30 detik selama halaman ini terbuka.
fetch('update_aktivitas.php');
setInterval(function () {
    fetch('update_aktivitas.php');
}, 30000);
</script>

</body>
</html>