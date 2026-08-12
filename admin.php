<?php
session_start();
include "config/koneksi.php";

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// ================= KONFIGURASI =================
$BATAS_ONLINE_MENIT = 5;   // dianggap "online" jika aktif dalam X menit terakhir
$BATAS_DURASI_MENIT  = 20; // batas waktu main sebelum dianggap "Perlu Istirahat"

// ================= STATISTIK RINGKAS =================
$q_user = mysqli_query($conn, "SELECT id FROM users");
$jml_user = $q_user ? mysqli_num_rows($q_user) : 0;

$q_online = mysqli_query($conn, "SELECT id FROM users WHERE last_activity IS NOT NULL AND last_activity >= (NOW() - INTERVAL $BATAS_ONLINE_MENIT MINUTE)");
$jml_online = $q_online ? mysqli_num_rows($q_online) : 0;

$pengaduan = mysqli_query($conn, "SELECT * FROM pengaduan");
$jml_pengaduan = $pengaduan ? mysqli_num_rows($pengaduan) : 0;

$kuis = mysqli_query($conn, "SELECT * FROM hasil_kuis");
$jml_kuis = $kuis ? mysqli_num_rows($kuis) : 0;

// ================= DATA MONITOR SISWA (login, online, durasi) =================
$user_aktivitas = mysqli_query($conn, "SELECT id, nama, email, durasi, last_login, last_activity FROM users ORDER BY last_activity DESC");

// ================= DATA PENGADUAN =================
$queryAduan = mysqli_query($conn, "SELECT * FROM pengaduan ORDER BY id DESC");

// ================= DATA HASIL KUIS =================
$queryKuis = mysqli_query($conn, "SELECT hasil_kuis.*, users.nama FROM hasil_kuis JOIN users ON hasil_kuis.user_id = users.id ORDER BY hasil_kuis.id DESC");

// ================= HELPER: FORMAT WAKTU RELATIF =================
function waktu_relatif($datetime)
{
    if (empty($datetime)) return "Belum pernah";
    $selisih = time() - strtotime($datetime);
    if ($selisih < 60) return "Baru saja";
    if ($selisih < 3600) return floor($selisih / 60) . " menit lalu";
    if ($selisih < 86400) return floor($selisih / 3600) . " jam lalu";
    return floor($selisih / 86400) . " hari lalu";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>SmartKids Pusat Kendali Admin </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f4f6fa;
            color: #2c2543;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            background: #ffffff;
            position: fixed;
            top: 0;
            left: 0;
            border-right: 1px solid rgba(108, 74, 182, 0.1);
            padding: 30px 20px;
            z-index: 100;
        }

        .sidebar .brand {
            font-family: 'Fredoka', sans-serif;
            font-size: 26px;
            color: #6c4ab6;
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar .nav-link {
            color: #7c7495;
            font-weight: 600;
            padding: 12px 15px;
            border-radius: 12px;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.2s;
            text-decoration: none;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #f0ebff;
            color: #6c4ab6;
        }

        .content-body {
            margin-left: 260px;
            padding: 40px;
        }

        .glass-card {
            background: #ffffff;
            border-radius: 24px;
            padding: 30px;
            border: 1px solid rgba(108, 74, 182, 0.08);
            box-shadow: 0 10px 30px rgba(108, 74, 182, 0.02);
            margin-bottom: 30px;
        }

        .stat-card {
            border-radius: 20px;
            padding: 25px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .bg-purple { background: linear-gradient(135deg, #8c69d4, #6c4ab6); }
        .bg-pink   { background: linear-gradient(135deg, #ff8fc7, #ff5b94); }
        .bg-blue   { background: linear-gradient(135deg, #5ec3ff, #2575fc); }
        .bg-green  { background: linear-gradient(135deg, #6be3a7, #22b573); }

        .modal-content {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .dot-online {
            width: 9px; height: 9px; border-radius: 50%;
            background: #22b573; display: inline-block; margin-right: 6px;
        }
        .dot-offline {
            width: 9px; height: 9px; border-radius: 50%;
            background: #b8b3c9; display: inline-block; margin-right: 6px;
        }

        tr.row-warning { background: #fff5f5; }
    </style>
</head>

<body>

    <div class="sidebar">
        <div class="brand"> SmartKids</div>
        <nav class="nav flex-column">
            <a class="nav-link active" href="admin.php"><i class="fa-solid fa-chart-pie"></i> Monitor Utama</a>
            <a class="nav-link" href="admin_materi.php"><i class="fa-solid fa-book-open"></i> Kelola Materi</a>
            <a class="nav-link" href="admin_soal.php"><i class="fa-solid fa-file-question"></i> Kelola Soal Kuis</a>
            <hr>
            <a class="nav-link text-danger" href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a>
        </nav>
    </div>

    <div class="content-body">
        <h1 style="font-family: 'Fredoka', sans-serif; font-size: 32px;">Pusat Kendali Monitor</h1>
        <p class="text-muted">Selamat bekerja kembali, <b><?= htmlspecialchars($_SESSION['nama'] ?? 'Admin'); ?></b>!</p>

        <div class="row mb-4 g-3">
            <div class="col-md-3">
                <div class="stat-card bg-purple">
                    <div>
                        <h6 class="mb-1">Total Siswa</h6>
                        <h3 class="mb-0"><?= $jml_user; ?></h3>
                    </div>
                    <i class="fa-solid fa-user-graduate fa-lg"></i>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card bg-green">
                    <div>
                        <h6 class="mb-1">Online Sekarang</h6>
                        <h3 class="mb-0"><?= $jml_online; ?></h3>
                    </div>
                    <i class="fa-solid fa-signal fa-lg"></i>
                </div>
            </div>
            <div class="col-md-3">
                <button class="btn btn-link p-0 w-100 text-decoration-none" data-bs-toggle="modal" data-bs-target="#modalAduan">
                    <div class="stat-card bg-pink">
                        <div>
                            <h6 class="mb-1">Aduan</h6>
                            <h3 class="mb-0"><?= $jml_pengaduan; ?></h3>
                        </div>
                        <i class="fa-solid fa-eye"></i>
                    </div>
                </button>
            </div>
            <div class="col-md-3">
                <button class="btn btn-link p-0 w-100 text-decoration-none" data-bs-toggle="modal" data-bs-target="#modalKuis">
                    <div class="stat-card bg-blue">
                        <div>
                            <h6 class="mb-1">Hasil Kuis</h6>
                            <h3 class="mb-0"><?= $jml_kuis; ?></h3>
                        </div>
                        <i class="fa-solid fa-eye"></i>
                    </div>
                </button>
            </div>
        </div>

        <div class="glass-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0"><i class="fa-solid fa-hourglass-half"></i> Monitor Login, Aktivitas &amp; Durasi Bermain</h4>
                <small class="text-muted">Peringatan otomatis jika bermain &gt; <?= $BATAS_DURASI_MENIT; ?> menit</small>
            </div>
            <table class="table align-middle">
                <thead class="text-muted">
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Login Terakhir</th>
                        <th>Durasi Main</th>
                        <th>Peringatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($user_aktivitas)):
                        $durasi = (int)($row['durasi'] ?? 0);
                        $is_perlu_istirahat = $durasi >= $BATAS_DURASI_MENIT;

                        $is_online = false;
                        if (!empty($row['last_activity'])) {
                            $is_online = (time() - strtotime($row['last_activity'])) <= ($BATAS_ONLINE_MENIT * 60);
                        }
                    ?>
                        <tr class="<?= $is_perlu_istirahat ? 'row-warning' : ''; ?>">
                            <td><b><?= htmlspecialchars($row['nama']); ?></b></td>
                            <td class="text-muted"><?= htmlspecialchars($row['email']); ?></td>
                            <td>
                                <?php if ($is_online): ?>
                                    <span class="dot-online"></span>Online
                                <?php else: ?>
                                    <span class="dot-offline"></span>Offline
                                    <div class="small text-muted">Aktif <?= waktu_relatif($row['last_activity']); ?></div>
                                <?php endif; ?>
                            </td>
                            <td><?= waktu_relatif($row['last_login'] ?? null); ?></td>
                            <td><?= $durasi; ?> Menit</td>
                            <td>
                                <?php if ($is_perlu_istirahat): ?>
                                    <span class="badge bg-danger"><i class="fa-solid fa-triangle-exclamation"></i> Perlu Istirahat</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Aman</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    <?php if ($jml_user == 0): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data siswa.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL PENGADUAN -->
    <div class="modal fade" id="modalAduan" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content p-3">
                <h5><i class="fa-solid fa-envelope"></i> Daftar Pengaduan</h5>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Judul</th>
                            <th>Isi Aduan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($queryAduan)): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['user_id']); ?></td>
                                <td><?= htmlspecialchars($row['judul']); ?></td>
                                <td><?= htmlspecialchars($row['isi']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                        <?php if ($jml_pengaduan == 0): ?>
                            <tr><td colspan="3" class="text-center text-muted py-3">Belum ada pengaduan.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- MODAL HASIL KUIS -->
    <div class="modal fade" id="modalKuis" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content p-3">
                <h5><i class="fa-solid fa-brain"></i> Hasil Pengerjaan Kuis</h5>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>Skor (Skala 100)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($queryKuis)):
                            $skor_mentah = $row['skor'];
                            $skor_final = round(($skor_mentah / 140) * 100);
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($row['nama']); ?></td>
                                <td><span class="badge bg-primary"><?= $skor_final; ?></span></td>
                            </tr>
                        <?php endwhile; ?>
                        <?php if ($jml_kuis == 0): ?>
                            <tr><td colspan="3" class="text-center text-muted py-3">Belum ada siswa yang mengerjakan kuis.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>