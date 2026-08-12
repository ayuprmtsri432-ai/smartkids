<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SmartKids - Next-Gen Educational Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,500&display=swap');

:root {
    --bg-gradient: linear-gradient(135deg, #fbf7ff 0%, #f0f3ff 50%, #fff0f5 100%);
    --purple-primary: #7c5cb7;
    --purple-light: #ece6ff;
    --text-main: #2d2738;
}

body {
    background: var(--bg-gradient);
    font-family: 'Plus Jakarta Sans', sans-serif;
    min-height: 100vh;
    color: var(--text-main);
    overflow-x: hidden;
    position: relative;
}

/* DEKORASI BACKGROUND CAIR (FLUID ORBS) */
body::before, body::after {
    content: '';
    position: absolute;
    width: 500px;
    height: 500px;
    border-radius: 50%;
    z-index: -1;
    filter: blur(120px);
    opacity: 0.4;
    pointer-events: none;
}
body::before {
    background: #ffd3e8;
    top: -10%;
    right: -5%;
}
body::after {
    background: #d6e4ff;
    bottom: -10%;
    left: -5%;
}

/* NAVBAR DASHBOARD MODERN */
.navbar-modern {
    background: rgba(255, 255, 255, 0.4);
    backdrop-filter: blur(30px);
    -webkit-backdrop-filter: blur(30px);
    border-bottom: 1px solid rgba(255, 255, 255, 0.6);
    padding: 22px 0;
    sticky: top;
    z-index: 100;
}

.brand-wrapper {
    display: flex;
    align-items: center;
    gap: 12px;
}

.brand-logo {
    background: linear-gradient(135deg, #a384ff, #7c5cb7);
    color: white;
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 16px;
    font-size: 22px;
    box-shadow: 0 8px 20px rgba(124, 92, 183, 0.25);
}

.brand-name {
    font-size: 24px;
    font-weight: 800;
    background: linear-gradient(135deg, #51338a, #7c5cb7);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    letter-spacing: -0.5px;
}

/* HERO GRID ASIMETRIS */
.hero-glass {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.65), rgba(255, 255, 255, 0.25));
    border: 1px solid rgba(255, 255, 255, 0.7);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-radius: 40px;
    padding: 60px;
    margin-top: 40px;
    box-shadow: 0 40px 80px rgba(0, 0, 0, 0.03);
    position: relative;
    overflow: hidden;
}

.hero-tag {
    background: rgba(124, 92, 183, 0.08);
    color: var(--purple-primary);
    padding: 8px 20px;
    border-radius: 100px;
    font-size: 13px;
    font-weight: 700;
    display: inline-block;
    margin-bottom: 25px;
    border: 1px solid rgba(124, 92, 183, 0.15);
    letter-spacing: 0.5px;
}

.hero-glass h1 {
    font-family: 'Playfair Display', serif;
    font-size: 56px;
    font-weight: 700;
    line-height: 1.15;
    color: #251442;
}

.hero-glass h1 span {
    font-style: italic;
    font-weight: 500;
    color: var(--purple-primary);
}

/* USER PANEL COMPONENT */
.user-profile-card {
    background: white;
    border-radius: 30px;
    padding: 30px;
    box-shadow: 0 20px 40px rgba(124, 92, 183, 0.04);
    border: 1px solid #fff;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.avatar-emoticon {
    width: 65px;
    height: 65px;
    background: #f3eeff;
    font-size: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 22px;
    margin-bottom: 20px;
}

/* TENTANG WEB (MINIMALIST & DEEP) */
.about-card {
    background: rgba(255, 255, 255, 0.35);
    border: 1px solid rgba(255, 255, 255, 0.5);
    border-radius: 35px;
    padding: 45px;
    margin-top: 35px;
    box-shadow: inset 0 0 20px rgba(255,255,255,0.5);
}

.about-headline {
    font-family: 'Playfair Display', serif;
    font-size: 36px;
    font-weight: 700;
    color: #251442;
    margin-bottom: 15px;
}

/* NEO-PASTEL INTERACTIVE CARDS */
.card-neo {
    background: white;
    border-radius: 35px;
    padding: 40px;
    height: 100%;
    border: 2px solid transparent;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.015);
    transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: relative;
}

.card-neo:hover {
    transform: translateY(-15px);
}

/* Skema Warna Pastel Eksklusif Tiap Menu */
.row .col-lg-4:nth-child(1) .card-neo {
    background: linear-gradient(180deg, #ffffff 0%, #fff0f4 100%);
    border-bottom: 6px solid #ffa3cc;
}
.row .col-lg-4:nth-child(1) .card-neo:hover { border-color: #ffa3cc; box-shadow: 0 30px 60px rgba(255, 163, 204, 0.25); }

.row .col-lg-4:nth-child(2) .card-neo {
    background: linear-gradient(180deg, #ffffff 0%, #f4efff 100%);
    border-bottom: 6px solid #9d7be6;
}
.row .col-lg-4:nth-child(2) .card-neo:hover { border-color: #9d7be6; box-shadow: 0 30px 60px rgba(157, 123, 230, 0.25); }

.row .col-lg-4:nth-child(3) .card-neo {
    background: linear-gradient(180deg, #ffffff 0%, #ebfbf0 100%);
    border-bottom: 6px solid #63c974;
}
.row .col-lg-4:nth-child(3) .card-neo:hover { border-color: #63c974; box-shadow: 0 30px 60px rgba(99, 201, 116, 0.25); }

.row .col-lg-4:nth-child(4) .card-neo {
    background: linear-gradient(180deg, #ffffff 0%, #fff9eb 100%);
    border-bottom: 6px solid #ffca7b;
}
.row .col-lg-4:nth-child(4) .card-neo:hover { border-color: #ffca7b; box-shadow: 0 30px 60px rgba(255, 202, 123, 0.25); }

.row .col-lg-4:nth-child(5) .card-neo {
    background: linear-gradient(180deg, #ffffff 0%, #ecf5ff 100%);
    border-bottom: 6px solid #6bb5ff;
}
.row .col-lg-4:nth-child(5) .card-neo:hover { border-color: #6bb5ff; box-shadow: 0 30px 60px rgba(107, 181, 255, 0.25); }

.row .col-lg-4:nth-child(6) .card-neo {
    background: linear-gradient(180deg, #ffffff 0%, #e8faf8 100%);
    border-bottom: 6px solid #48c0b4;
}
.row .col-lg-4:nth-child(6) .card-neo:hover { border-color: #48c0b4; box-shadow: 0 30px 60px rgba(72, 192, 180, 0.25); }

.neo-icon-box {
    width: 75px;
    height: 75px;
    background: white;
    box-shadow: 0 10px 25px rgba(0,0,0,0.03);
    border-radius: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 36px;
    margin-bottom: 25px;
}

.neo-title {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 26px;
    font-weight: 700;
    color: #1a1523;
    margin-bottom: 12px;
}

.neo-text {
    font-size: 14.5px;
    color: #6a6175;
    line-height: 1.6;
    margin-bottom: 35px;
}

/* INTERACTIVE PILL BUTTONS */
.btn-pill-modern {
    background: #1a1523;
    color: white;
    border: none;
    border-radius: 100px;
    padding: 14px 30px;
    font-size: 14px;
    font-weight: 600;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: fit-content;
    box-shadow: 0 10px 25px rgba(26, 21, 35, 0.15);
}

.btn-pill-modern:hover {
    background: var(--purple-primary);
    color: white;
    box-shadow: 0 15px 30px rgba(124, 92, 183, 0.3);
    transform: scale(1.03);
}

.btn-pill-modern svg {
    transition: transform 0.3s;
}
.btn-pill-modern:hover svg {
    transform: interstate;
    transform: translateX(4px);
}

/* LOGOUT BUTTON */
.btn-logout-lux {
    background: white;
    border: 1px solid rgba(0, 0, 0, 0.05);
    color: #ff6b9d;
    font-weight: 700;
    font-size: 14px;
    padding: 12px 28px;
    border-radius: 100px;
    box-shadow: 0 10px 25px rgba(255, 107, 157, 0.08);
    transition: all 0.3s;
}

.btn-logout-lux:hover {
    background: #ff6b9d;
    color: white;
    box-shadow: 0 15px 30px rgba(255, 107, 157, 0.25);
    transform: translateY(-2px);
}

/* FOOTER */
.premium-footer {
    margin-top: 100px;
    padding-bottom: 50px;
    text-align: center;
}

.footer-brand {
    font-size: 18px;
    font-weight: 700;
    color: var(--purple-primary);
    margin-bottom: 10px;
}

.footer-copyright {
    font-size: 13px;
    color: #928a9c;
}
</style>
</head>

<body>

<nav class="navbar navbar-modern">
    <div class="container">
        <div class="brand-wrapper">
            <div class="brand-logo">🦋</div>
            <span class="brand-name">SmartKids</span>
        </div>
        <a href="logout.php" class="btn btn-logout-lux">Keluar Akun</a>
    </div>
</nav>

<div class="container animate__animated animate__fadeIn">

    <div class="row g-4 align-items-stretch">
        
        <div class="col-lg-8">
            <div class="hero-glass h-100 d-flex flex-column justify-content-center">
                <div>
                    <span class="hero-tag">PLATFORM DIKUTIP RESMI</span>
                    <h1>Butterfly <span>Learning Space</span></h1>
                    <p class="mt-3 text-secondary mb-0" style="font-size: 16px;">
                        Membimbing anak menavigasi ekosistem digital secara aman, produktif, dan terbebas dari ancaman ketergantungan layar gadget.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="user-profile-card">
                <div class="avatar-emoticon">🎓</div>
                <h3 class="fw-bold mb-1" style="font-size: 20px; color:#1a1523;">
                    <?php echo htmlspecialchars($_SESSION['nama']); ?>
                </h3>
                <p class="text-muted small mb-3">ID Pengguna: #SK-<?php echo $_SESSION['id']; ?></p>
                <div class="d-flex gap-2">
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2" style="font-size: 11px;">Status: Online</span>
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2" style="font-size: 11px;">Level Premium</span>
                </div>
            </div>
        </div>

    </div>

    <div class="about-card">
        <h2 class="about-headline">Misi Utama Kami</h2>
        <p class="mb-0 text-muted" style="font-size: 15px; line-height: 1.8; font-weight: 400;">
            <b>SmartKids</b> didesain khusus sebagai laboratorium kognitif digital anak. Kami percaya bahwa melarang gadget bukanlah solusi utama, melainkan menumbuhkan kesadaran diri (*self-awareness*). Menggunakan filosofi transformasi Kupu-kupu, anak diajak berproses dari fase kepompong (pasif di depan layar) menuju sayap indah yang terbang bebas mengeksplorasi dunia nyata yang penuh petualangan.
        </p>
    </div>

    <div class="d-flex align-items-center gap-3 mt-5 mb-4">
        <h3 class="fw-extrabold m-0" style="font-size: 24px; letter-spacing:-0.5px; font-weight:800;">Eksplorasi Fitur Pembelajaran</h3>
        <hr class="flex-grow-1 opacity-10">
    </div>

    <div class="row g-4">

        <div class="col-lg-4 col-md-6">
            <div class="card-neo">
                <div>
                    <div class="neo-icon-box">📖</div>
                    <h3 class="neo-title">Modul Materi</h3>
                    <p class="neo-text">Pahami infografis interaktif terkait jam ideal pemakaian perangkat elekronik sesuai umur.</p>
                </div>
                <a href="materi.php" class="btn btn-pill-modern">
                    Buka Modul 
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="card-neo">
                <div>
                    <div class="neo-icon-box">🧠</div>
                    <h3 class="neo-title">Uji Kognitif</h3>
                    <p class="neo-text">Evaluasi materi yang telah kamu baca melalui asah otak berhadiah poin bintang skor.</p>
                </div>
                <a href="soal.php" class="btn btn-pill-modern">
                    Ikut Kuis 
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="card-neo">
                <div>
                    <div class="neo-icon-box">💬</div>
                    <h3 class="neo-title">ceritain</h3>
                    <p class="neo-text">ceritain cerita kamu.</p>
                </div>
                <a href="kontak.php" class="btn btn-pill-modern">
                    Mulai Sesi 
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="card-neo">
                <div>
                    <div class="neo-icon-box">🕹️</div>
                    <h3 class="neo-title">Arena Game</h3>
                    <p class="neo-text">Petualangan virtual simulasi pembatasan durasi screen-time yang dikemas interaktif.</p>
                </div>
                <a href="game.php" class="btn btn-pill-modern">
                    Mainkan 
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="card-neo">
                <div>
                    <div class="neo-icon-box">⏱️</div>
                    <h3 class="neo-title">Skrining Durasi</h3>
                    <p class="neo-text">Masukkan durasi harianmu dan ketahui apakah skormu masuk zona hijau aman atau merah.</p>
                </div>
                <a href="cek_gadget.php" class="btn btn-pill-modern">
                    Cek Status 
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="card-neo">
                <div>
                    <div class="neo-icon-box">🏆</div>
                    <h3 class="neo-title">Papan Lencana</h3>
                    <p class="neo-text">Kumpulkan koleksi trofi emas hasil ketekunanmu membatasi waktu layar internet.</p>
                </div>
                <a href="prestasi.php" class="btn btn-pill-modern">
                    Buka Lemari 
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
            </div>
        </div>

    </div>

    <div class="premium-footer">
        <div class="footer-brand">🦋 SmartKids Hub</div>
        <div class="footer-copyright">
            © 2026 SmartKids Global Ecosystem. Seluruh hak cipta dilindungi undang-undang.
        </div>
    </div>

</div>

</body>
</html>