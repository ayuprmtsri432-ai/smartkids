<?php
session_start();
include "config/koneksi.php";

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $query = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($query);

    if($user && password_verify($password, $user['password'])){

        $_SESSION['id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];

        // Catat waktu login & tandai user sedang aktif
        $stmtLogin = mysqli_prepare($conn, "UPDATE users SET last_login = NOW(), last_activity = NOW() WHERE id = ?");
        mysqli_stmt_bind_param($stmtLogin, "i", $user['id']);
        mysqli_stmt_execute($stmtLogin);
        mysqli_stmt_close($stmtLogin);

        if($user['role']=='admin'){
            header("Location: admin.php");
        }else{
            header("Location: index.php");
        }
        exit;
    }else{
        echo "<script>alert('Email atau Password salah');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Selamat Datang di SmartKids 🎓</title>

<!-- Bootstrap 5 & Animate.css -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
@import url('https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&family=Inter:wght@500;600;700&display=swap');

:root {
    --primary-color: #6c4ab6;
    --primary-light: #f0ebff;
    --accent-orange: #ff9f43;
    --text-dark: #2c2543;
    --text-muted: #7c7495;
}

body {
    font-family: 'Inter', sans-serif;
    background-color: #f7f9fc;
    min-height: 100vh;
    margin: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}

.login-container {
    background: #ffffff;
    border-radius: 32px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(108, 74, 182, 0.08);
    width: 100%;
    max-width: 960px;
    min-height: 580px;
    display: flex;
    margin: 20px;
    border: 1px solid rgba(108, 74, 182, 0.1);
}

/* KANVAS VISUAL BELAJAR (KIRI) */
.visual-side {
    background: linear-gradient(135deg, #7c5cb7 0%, #533496 100%);
    padding: 40px;
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    color: white;
    position: relative;
    text-align: center;
}

/* Hiasan abstrak edu di sisi kiri */
.visual-side::before {
    content: '📚 📐 🎨 🚀 💡';
    position: absolute;
    font-size: 24px;
    opacity: 0.15;
    letter-spacing: 15px;
    word-break: break-all;
    top: 20px;
    bottom: 20px;
    left: 20px;
    right: 20px;
    overflow: hidden;
    pointer-events: none;
}

.mascot-box {
    background: rgba(255, 255, 255, 0.15);
    padding: 30px;
    border-radius: 100px;
    font-size: 70px;
    margin-bottom: 25px;
    box-shadow: inset 0 4px 10px rgba(255,255,255,0.2);
    animation: floating 4s ease-in-out infinite;
}

.visual-title {
    font-family: 'Fredoka', sans-serif;
    font-size: 32px;
    margin-bottom: 12px;
}

.visual-text {
    font-size: 15px;
    color: #dfd5f5;
    max-width: 300px;
    line-height: 1.6;
}

/* PANEL FORM LOGIN (KANAN) */
.form-side {
    flex: 1;
    padding: 50px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.welcome-badge {
    background-color: var(--primary-light);
    color: var(--primary-color);
    font-weight: 700;
    font-size: 13px;
    padding: 6px 16px;
    border-radius: 100px;
    display: inline-block;
    margin-bottom: 15px;
    align-self: flex-start;
}

.form-title {
    font-family: 'Fredoka', sans-serif;
    font-size: 36px;
    color: var(--text-dark);
    margin-bottom: 8px;
}

.form-subtitle {
    color: var(--text-muted);
    font-size: 14.5px;
    margin-bottom: 35px;
    font-weight: 500;
}

/* INPUT BOX MODEREN */
.input-group-custom {
    position: relative;
    margin-bottom: 20px;
}

.input-group-custom label {
    display: block;
    font-weight: 700;
    font-size: 13px;
    color: var(--text-dark);
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.input-group-custom input {
    width: 100%;
    border: 2px solid #e1e5ef;
    background-color: #fafbfc;
    border-radius: 14px;
    padding: 14px 16px;
    font-size: 15px;
    font-weight: 600;
    color: var(--text-dark);
    outline: none;
    transition: all 0.2s ease;
}

.input-group-custom input:focus {
    background-color: #ffffff;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 4px rgba(108, 74, 182, 0.12);
}

/* TOMBOL INTIP KATA SANDI */
.password-toggle-btn {
    position: absolute;
    right: 16px;
    bottom: 14px;
    background: none;
    border: none;
    cursor: pointer;
    font-size: 18px;
    color: var(--text-muted);
    padding: 0;
}

/* BUTTON PREMIUM ACTION */
.btn-submit-premium {
    background: var(--primary-color);
    color: #ffffff;
    font-family: 'Fredoka', sans-serif;
    font-size: 17px;
    font-weight: 600;
    width: 100%;
    padding: 14px;
    border: none;
    border-radius: 14px;
    margin-top: 15px;
    box-shadow: 0 8px 20px rgba(108, 74, 182, 0.2);
    transition: all 0.2s;
}

.btn-submit-premium:hover {
    background: #573997;
    box-shadow: 0 12px 25px rgba(108, 74, 182, 0.3);
    color: #ffffff;
}

.btn-submit-premium:active {
    transform: scale(0.99);
}

/* LINK DAFTAR */
.signup-invite {
    text-align: center;
    margin-top: 30px;
    font-size: 14.5px;
    font-weight: 600;
    color: var(--text-muted);
}

.signup-invite a {
    color: var(--primary-color);
    text-decoration: none;
    font-weight: 700;
}

.signup-invite a:hover {
    text-decoration: underline;
}

/* ANIMASI MELAYANG MASCOT */
@keyframes floating {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-12px); }
}

/* RESPONSIVE UNTUK LAYAR HANDPHONE */
@media (max-width: 768px) {
    .login-container {
        flex-direction: column;
        max-width: 420px;
    }
    .visual-side {
        display: none; /* Sembunyikan panel kiri di HP agar ringkas */
    }
    .form-side {
        padding: 40px 30px;
    }
}
</style>
</head>

<body>

<div class="login-container animate__animated animate__fadeIn">
    
    <!-- Bagian Kiri: Visual Pembelajaran Modern (Otomatis Tersembunyi di HP) -->
    <div class="visual-side">
        <div class="mascot-box">✨🎓</div>
        <h2 class="visual-title">SmartKids</h2>
        <p class="visual-text">Satu tempat seru untuk belajar, mengasah bakat, dan memantau tumbuh kembang digital anak pintar.</p>
    </div>

    <!-- Bagian Kanan: Ruang Input Form yang Bersih -->
    <div class="form-side">
        <span class="welcome-badge">Halo Sahabat Pintar! 👋</span>
        <h1 class="form-title">Masuk Akun</h1>
        <p class="form-subtitle">Silakan masukkan email dan kata sandi akun belajarmu.</p>

        <form method="POST">
            <!-- Email -->
            <div class="input-group-custom">
                <label>Alamat Email</label>
                <input type="email" name="email" placeholder="contoh: budi@smartkids.com" required autocomplete="off">
            </div>

            <!-- Password -->
            <div class="input-group-custom">
                <label>Kata Sandi</label>
                <input type="password" name="password" id="inputPass" placeholder="Masukkan kata sandi" required>
                <button type="button" class="password-toggle-btn" id="btnToggle" onclick="togglePasswordView()">👁️</button>
            </div>

            <!-- Tombol Submit -->
            <button type="submit" name="login" class="btn btn-submit-premium">
                Masuk ke Ruang Belajar
            </button>
        </form>

        <!-- Navigasi Register -->
        <div class="signup-invite">
            Belum terdaftar? <a href="register.php">Buat Akun Baru</a>
        </div>
    </div>

</div>

<!-- SCRIPT UNTUK KLIK LIHAT PASSWORD -->
<script>
function togglePasswordView() {
    const passwordField = document.getElementById("inputPass");
    const toggleButton = document.getElementById("btnToggle");
    
    if (passwordField.type === "password") {
        passwordField.type = "text";
        toggleButton.textContent = "🙈";
    } else {
        passwordField.type = "password";
        toggleButton.textContent = "👁️";
    }
}
</script>

</body>
</html>