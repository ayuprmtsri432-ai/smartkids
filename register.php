<?php
include "config/koneksi.php";

if(isset($_POST['register'])){
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = mysqli_query($conn,
        "INSERT INTO users(nama,email,password,role)
VALUES('$nama','$email','$password','user')"
    );

    if($query){
        echo "<script>alert('Registrasi berhasil!');</script>";
    }else{
        echo "<script>alert('Registrasi gagal!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register SmartKids</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

@import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;700&family=Poppins:wght@300;400;500&display=swap');

body{
    font-family:'Poppins',sans-serif;
    background: linear-gradient(135deg,#fff6fb,#f5edff);
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    overflow:hidden;
}

/* 🦋 butterfly background */
.butterfly{
    position:absolute;
    font-size:120px;
    opacity:.08;
}

.b1{ top:30px; right:60px; }
.b2{ bottom:30px; left:60px; }

.register-card{
    background:rgba(255,255,255,.75);
    backdrop-filter:blur(15px);
    border-radius:30px;
    padding:50px;
    width:100%;
    max-width:450px;
    box-shadow:0 20px 40px rgba(0,0,0,.08);
    position:relative;
    z-index:2;
}

.title{
    font-family:'Cormorant Garamond',serif;
    font-size:42px;
    text-align:center;
    color:#6c4ab6;
    font-weight:700;
}

.subtitle{
    text-align:center;
    color:#777;
    margin-bottom:25px;
}

.form-control{
    border-radius:15px;
    padding:12px;
    border:1px solid #eee;
}

.form-control:focus{
    border-color:#6c4ab6;
    box-shadow:none;
}

.btn-custom{
    background:#6c4ab6;
    color:white;
    border:none;
    border-radius:50px;
    padding:12px;
    width:100%;
    font-weight:500;
}

.btn-custom:hover{
    background:#5a3ca0;
}

.link{
    text-align:center;
    margin-top:15px;
}

.link a{
    color:#6c4ab6;
    text-decoration:none;
}

.link a:hover{
    text-decoration:underline;
}

</style>
</head>

<body>

<div class="butterfly b1">🦋</div>
<div class="butterfly b2">🦋</div>

<div class="register-card">

    <div class="title">SmartKids</div>
    <div class="subtitle">Buat akun baru</div>

    <form method="POST">

        <div class="mb-3">
            <input type="text" name="nama"
            class="form-control"
            placeholder="Nama Lengkap"
            required>
        </div>

        <div class="mb-3">
            <input type="email" name="email"
            class="form-control"
            placeholder="Email"
            required>
        </div>

        <div class="mb-3">
            <input type="password" name="password"
            class="form-control"
            placeholder="Password"
            required>
        </div>

        <button type="submit" name="register"
        class="btn btn-custom">
            Daftar
        </button>

    </form>

    <div class="link">
        Sudah punya akun?
        <a href="login.php">Login</a>
    </div>

</div>

</body>
</html>