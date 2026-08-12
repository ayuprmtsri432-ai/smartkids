<?php
session_start();
include "config/koneksi.php";

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['kirim'])){

    $user_id = $_SESSION['id'];
    $kategori = $_POST['kategori'];
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];

    $query = mysqli_query($conn,
    "INSERT INTO pengaduan(user_id,kategori,judul,isi)
    VALUES('$user_id','$kategori','$judul','$isi')");

    if($query){
        echo "<script>alert('Pengaduan berhasil dikirim!');</script>";
    }else{
        echo "<script>alert('Pengaduan gagal!');</script>";
    }
}
 { ?>

</table>
<?php } ?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Pengaduan SmartKids</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

@import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Poppins:wght@300;400;500&display=swap');

body{
    background: linear-gradient(135deg,#fff6fb,#f3edff);
    font-family:'Poppins',sans-serif;
    min-height:100vh;
}

.main-card{
    background:white;
    border-radius:35px;
    overflow:hidden;
    box-shadow:0 15px 40px rgba(0,0,0,.08);
}

.left-panel{
    background:linear-gradient(135deg,#e8d8ff,#ffd9eb);
    padding:60px;
    height:100%;
    position:relative;
}

.left-panel h1{
    font-family:'Cormorant Garamond',serif;
    font-size:70px;
    line-height:.9;
    color:#2c2c2c;
}

.left-panel p{
    color:#555;
    margin-top:20px;
}

.butterfly{
    position:absolute;
    font-size:90px;
    opacity:.15;
}

.b1{
    top:20px;
    right:20px;
}

.b2{
    bottom:20px;
    left:20px;
}

.right-panel{
    padding:50px;
}

.form-control,
.form-select{
    border-radius:15px;
    padding:12px;
}

.form-control:focus,
.form-select:focus{
    box-shadow:none;
    border-color:#9d7ce7;
}

.btn-send{
    background:#7b61c9;
    color:white;
    border:none;
    border-radius:50px;
    padding:12px 30px;
}

.btn-send:hover{
    background:#684db7;
    color:white;
}

.btn-back{
    border-radius:50px;
}

.title{
    color:#7b61c9;
    font-weight:600;
}

</style>
</head>

<body>

<div class="container py-5">

    <div class="main-card">

        <div class="row g-0">

            <div class="col-lg-5">

                <div class="left-panel">

                    <div class="butterfly b1">🦋</div>
                    <div class="butterfly b2">🦋</div>

                    <h1>
                        Butterfly<br>
                        Care
                    </h1>

                    <p>
                        SmartKids siap menerima pertanyaan, masukan,
                        dan pengaduan mengenai penggunaan gadget pada anak.
                    </p>

                </div>

            </div>

            <div class="col-lg-7">

                <div class="right-panel">

                    <h3 class="title mb-4">
                        💜 mau cerita apa?
                    </h3>

                    <form method="POST">

                        <div class="mb-3">

                            <label class="form-label">
                                Kategori
                            </label>

                            <select
                            name="kategori"
                            class="form-select"
                            required>

                                <option value="">
    Pilih Topik
</option>

<option value="materi">
    📖 Materi Belajar
</option>

<option value="kuis">
    📝 Kuis
</option>

<option value="pertanyaan">
    ❓ Pertanyaan
</option>

<option value="saran">
    💡 Saran
</option>

<option value="kendala">
    ⚙️ Kendala Teknis
</option>

<option value="pengalaman">
    🌟 Pengalaman Belajar
</option>

<option value="lainnya">
    📌 Lainnya
</option>
                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Judul 
                            </label>

                            <input
                            type="text"
                            name="judul"
                            class="form-control"
                            placeholder="mau ceritain apa?..."
                            required>

                        </div>

                        <div class="mb-4">

                            <label class="form-label">
                             tulis ceritamu disini....
                            </label>

                            <textarea
                            name="isi"
                            rows="6"
                            class="form-control"
                            placeholder="ceritain di sini..."
                            required></textarea>

                        </div>

                        <button
                        type="submit"
                        name="kirim"
                        class="btn btn-send">

                            Kirim cerita

                        </button>

                        <a
                        href="index.php"
                        class="btn btn-outline-secondary btn-back ms-2">

                            Kembali

                        </a>

                    </form>

                </div>

            </div>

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