<?php
session_start();

if(!isset($_SESSION['skor_terakhir'])){
    header("Location: kuis.php");
    exit;
}

$skor_mentah = $_SESSION['skor_terakhir'];
unset($_SESSION['skor_terakhir']);

// LOGIKA MATEMATIKA: Mengubah skor kelipatan 10 (dari 14 soal = maks 140) menjadi skala maksimal 100
$jumlah_soal = 14; 
$total_skor_maksimal = $jumlah_soal * 10;
$skor = round(($skor_mentah / $total_skor_maksimal) * 100);

if($skor >= 80){
    $pesan = "Luar Biasa! Kamu adalah Detektif Digital yang Hebat.";
    $emoji = "🏆";
    $theme_class = "rank-gold";
}
elseif($skor >= 60){
    $pesan = "Bagus Sekali! Pertahankan prestasimu dan tetap semangat.";
    $emoji = "🎉";
    $theme_class = "rank-silver";
}
else{
    $pesan = "Jangan menyerah, yuk baca lagi materinya agar makin pintar!";
    $emoji = "🌱";
    $theme_class = "rank-bronze";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Misi Selesai! - SmartKids Arcade 🎮</title>

<!-- Bootstrap 5 & Animate.css -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;700;800&family=Fredoka:wght@600;700&display=swap');

:root {
    --purple-arcade: #7c5cb7;
    --neon-pink: #ff65b3;
    --gold-glow: #ffd700;
}

body {
    background: linear-gradient(135deg, #f4efff 0%, #eef9ff 50%, #fff0f5 100%);
    font-family: 'Plus Jakarta Sans', sans-serif;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    position: relative;
}

/* CANVAS UNTUK CONFETTI HUJAN PERMEN VIA JS */
#confetti-canvas {
    position: absolute;
    top: 0; left: 0; width: 100%; height: 100%;
    pointer-events: none;
    z-index: 1;
}

/* KARTU KEMENANGAN GAME OVERLAY */
.victory-card {
    width: 520px;
    max-width: 92%;
    background: rgba(255, 255, 255, 0.85);
    border: 3px solid white;
    backdrop-filter: blur(25px);
    -webkit-backdrop-filter: blur(25px);
    border-radius: 45px;
    padding: 50px 40px;
    text-align: center;
    box-shadow: 0 30px 70px rgba(124, 92, 183, 0.12);
    position: relative;
    z-index: 10;
}

/* LOGO MASKOT EMOTICON DAN ANIMASI MEMBAL (BOUNCY) */
.badge-mastery {
    font-size: 85px;
    line-height: 1;
    margin-bottom: 10px;
    display: inline-block;
    animation: pulseBounce 2s infinite ease-in-out;
}

@keyframes pulseBounce {
    0%, 100% { transform: translateY(0) scale(1); }
    50% { transform: translateY(-12px) scale(1.08); }
}

.victory-title {
    font-family: 'Fredoka', sans-serif;
    font-size: 38px;
    color: #211043;
    margin-bottom: 25px;
    letter-spacing: -0.5px;
}

/* SCORE RADIAL CONTAINER */
.arcade-score-box {
    position: relative;
    width: 200px;
    height: 200px;
    margin: 0 auto 30px auto;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: inset 0 4px 10px rgba(0,0,0,0.03), 0 15px 35px rgba(124, 92, 183, 0.1);
}

/* Jalur lingkaran loading skor */
.circle-svg {
    position: absolute;
    top: 0; left: 0;
    transform: rotate(-90deg);
}

.circle-svg circle {
    fill: none;
    stroke-width: 12;
    stroke-linecap: round;
}

.circle-bg { stroke: #eee8f7; }

.circle-fill {
    stroke: url(#gradientColor);
    stroke-dasharray: 565;
    stroke-dashoffset: 565; /* Dimanipulasi halus dengan JS di bawah */
    transition: stroke-dashoffset 1.8s cubic-bezier(0.4, 0, 0.2, 1);
}

.score-center-text {
    text-align: center;
    z-index: 5;
}

.score-big-num {
    font-family: 'Fredoka', sans-serif;
    font-size: 62px;
    font-weight: 700;
    color: #1c0b3a;
    line-height: 1;
}

.score-caption {
    font-size: 13px;
    font-weight: 800;
    color: #9082a6;
    letter-spacing: 2px;
    margin-top: 2px;
}

.motivational-speech {
    font-size: 16.5px;
    font-weight: 600;
    color: #55496c;
    line-height: 1.6;
    max-width: 380px;
    margin: 0 auto 30px auto;
}

/* BUTTON PULANG KE DASHBOARD */
.btn-arcade-home {
    background: linear-gradient(135deg, #1e103c 0%, #341b66 100%);
    color: white;
    font-family: 'Fredoka', sans-serif;
    border: none;
    border-radius: 100px;
    padding: 16px 45px;
    font-size: 16px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 15px 35px rgba(30, 16, 60, 0.2);
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.btn-arcade-home:hover {
    transform: translateY(-4px) scale(1.03);
    box-shadow: 0 20px 40px rgba(124, 92, 183, 0.3);
    color: white;
}
</style>
</head>
<body>

<!-- Efek Hujan Partikel Confetti -->
<canvas id="confetti-canvas"></canvas>

<div class="victory-card animate__animated animate__zoomIn">

    <!-- Icon Selebrasi -->
    <div class="badge-mastery">
        <?php echo $emoji; ?>
    </div>

    <h1 class="victory-title">Misi Selesai! </h1>

    <!-- Lingkaran Skor Animasi Real-Time -->
    <div class="arcade-score-box">
        <svg class="circle-svg" width="200" height="200">
            <defs>
                <linearGradient id="gradientColor" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#ff65b3" />
                    <stop offset="100%" stop-color="#7c5cb7" />
                </linearGradient>
            </defs>
            <circle class="circle-bg" cx="100" cy="100" r="90"></circle>
            <circle class="circle-fill" id="progress-circle" cx="100" cy="100" r="90"></circle>
        </svg>
        
        <div class="score-center-text">
            <div class="score-big-num" id="score-counter">0</div>
            <div class="score-caption">NILAI</div>
        </div>
    </div>

    <!-- Pesan Motivasi Personal -->
    <p class="motivational-speech">
        <?php echo $pesan; ?>
    </p>

    <!-- Tombol Dashboard -->
    <a href="index.php" class="btn-arcade-home">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
        Kembali Berpetualang
    </a>

</div>

<!-- JAVASCRIPT ANIMATION ENGINE -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    // 1. LOGIKA ANIMASI PENGISIAN LINGKARAN & COUNTER ANGKA (LIVE TICKING)
    const targetScore = <?php echo $skor; ?>;
    const scoreElement = document.getElementById("score-counter");
    const circleFill = document.getElementById("progress-circle");
    
    // Keliling lingkaran r=90 adalah 2 * PI * 90 = ~565
    const maxStrokeOffset = 565;
    const calculatedOffset = maxStrokeOffset - ((targetScore / 100) * maxStrokeOffset);
    
    // Jalankan pengisian bar lingkaran
    setTimeout(() => {
        circleFill.style.strokeDashoffset = calculatedOffset;
    }, 300);

    // Jalankan efek angka berhitung cepat (Ticking Counter Effect)
    let currentCount = 0;
    if (targetScore > 0) {
        let duration = 1500; // 1.5 detik selebrasi angka berputar
        let stepTime = Math.abs(Math.floor(duration / targetScore));
        let counterInterval = setInterval(() => {
            currentCount++;
            scoreElement.textContent = currentCount;
            if (currentCount >= targetScore) {
                clearInterval(counterInterval);
            }
        }, stepTime);
    } else {
        scoreElement.textContent = "0";
    }

    // 2. SISTEM HUJAN CONFETTI WARNA-WARNI UNTUK KEBAHAGIAAN ANAK
    const canvas = document.getElementById("confetti-canvas");
    const ctx = canvas.getContext("2d");
    let pieces = [];
    const numberOfPieces = targetScore >= 60 ? 120 : 30; // Confetti lebih banyak jika nilai memuaskan

    function resizeCanvas() {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
    }

    function createConfettiPiece() {
        return {
            x: Math.random() * canvas.width,
            y: Math.random() * canvas.height - canvas.height,
            rotation: Math.random() * 360,
            rotationSpeed: Math.random() * 10 - 5,
            color: ["#ff65b3", "#7c5cb7", "#ffd700", "#3cd070", "#4ba3ff"][Math.floor(Math.random() * 5)],
            width: Math.random() * 8 + 6,
            height: Math.random() * 15 + 10,
            speed: Math.random() * 4 + 2
        };
    }

    function initConfetti() {
        for (let i = 0; i < numberOfPieces; i++) {
            pieces.push(createConfettiPiece());
        }
    }

    function updateAndDrawConfetti() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        
        pieces.forEach((p) => {
            p.y += p.speed;
            p.rotation += p.rotationSpeed;
            
            if (p.y > canvas.height) {
                p.y = -20;
                p.x = Math.random() * canvas.width;
            }

            ctx.save();
            ctx.translate(p.x + p.width / 2, p.y + p.height / 2);
            ctx.rotate((p.rotation * Math.PI) / 180);
            ctx.fillStyle = p.color;
            ctx.fillRect(-p.width / 2, -p.height / 2, p.width, p.height);
            ctx.restore();
        });

        requestAnimationFrame(updateAndDrawConfetti);
    }

    window.addEventListener('resize', resizeCanvas);
    resizeCanvas();
    initConfetti();
    updateAndDrawConfetti();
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