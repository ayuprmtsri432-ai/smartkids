<?php
session_start();
include "config/koneksi.php";

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// ================= PROSES SIMPAN SOAL BARU =================
if (isset($_POST['simpan_soal'])) {
    $opsi_d_kosong = '';
    $stmt = mysqli_prepare($conn, "INSERT INTO soal (pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, jawaban_benar) VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param(
        $stmt,
        "ssssss",
        $_POST['pertanyaan'],
        $_POST['a'],
        $_POST['b'],
        $_POST['c'],
        $opsi_d_kosong,
        $_POST['jawaban_benar']
    );
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: admin_soal.php");
    exit;
}

// ================= PROSES UBAH SOAL =================
if (isset($_POST['ubah_soal'])) {
    $stmt = mysqli_prepare($conn, "UPDATE soal SET pertanyaan=?, opsi_a=?, opsi_b=?, opsi_c=?, opsi_d=?, jawaban_benar=? WHERE id=?");
    mysqli_stmt_bind_param(
        $stmt,
        "ssssssi",
        $_POST['pertanyaan'],
        $_POST['a'],
        $_POST['b'],
        $_POST['c'],
        $_POST['d'],
        $_POST['jawaban_benar'],
        $_POST['id']
    );
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: admin_soal.php");
    exit;
}

// ================= PROSES HAPUS SOAL =================
if (isset($_GET['hapus'])) {
    $stmt = mysqli_prepare($conn, "DELETE FROM soal WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $_GET['hapus']);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: admin_soal.php");
    exit;
}

// ================= AMBIL SEMUA DATA SOAL SEKALIGUS =================
// (diambil penuh ke array supaya bisa dipakai 2x: sekali untuk tabel, sekali untuk modal)
$soal_result = mysqli_query($conn, "SELECT * FROM soal ORDER BY id DESC");
$daftar_soal = [];
while ($row = mysqli_fetch_assoc($soal_result)) {
    $daftar_soal[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Soal Kuis - SmartKids</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f4f6fa; }
        .sidebar { width: 260px; height: 100vh; background: #ffffff; position: fixed; top: 0; left: 0; border-right: 1px solid rgba(108, 74, 182, 0.1); padding: 30px 20px; }
        .sidebar .brand { font-family: 'Fredoka', sans-serif; font-size: 26px; color: #6c4ab6; margin-bottom: 40px; }
        .sidebar .nav-link { color: #7c7495; font-weight: 600; padding: 12px 15px; border-radius: 12px; margin-bottom: 8px; display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #f0ebff; color: #6c4ab6; }
        .content-body { margin-left: 260px; padding: 40px; }
        .glass-card { background: #ffffff; border-radius: 24px; padding: 30px; border: 1px solid rgba(108, 74, 182, 0.08); }
        .btn-action { width: 36px; height: 36px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; transition: all 0.2s; }
        .badge-jawaban { background: #6c4ab6; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand">SmartKids</div>
        <nav class="nav flex-column">
            <a class="nav-link" href="admin.php"><i class="fa-solid fa-chart-pie"></i> Monitor Utama</a>
            <a class="nav-link" href="admin_materi.php"><i class="fa-solid fa-book-open"></i> Kelola Materi</a>
            <a class="nav-link active" href="admin_soal.php"><i class="fa-solid fa-file-question"></i> Kelola Soal Kuis</a>
            <hr>
            <a class="nav-link text-danger" href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a>
        </nav>
    </div>

    <div class="content-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 style="font-family: 'Fredoka', sans-serif; color: #6c4ab6;"> Manajemen Soal Kuis</h2>
            <button class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#modalTambahSoal">
                <i class="fa-solid fa-plus"></i> Tambah Soal Baru
            </button>
        </div>

        <div class="glass-card">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th width="6%">No</th>
                        <th width="34%">Pertanyaan</th>
                        <th width="40%">Opsi Jawaban</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($daftar_soal) > 0): ?>
                        <?php $no = 1; foreach ($daftar_soal as $d): ?>
                            <?php $opsi = ['a' => $d['opsi_a'], 'b' => $d['opsi_b'], 'c' => $d['opsi_c'], 'd' => $d['opsi_d']]; ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td>
                                    <b class="text-primary" role="button" style="cursor:pointer;"
                                       data-bs-toggle="modal" data-bs-target="#modalEditSoal<?= $d['id']; ?>"
                                       title="Klik untuk edit pertanyaan ini">
                                        <?= htmlspecialchars($d['pertanyaan']); ?>
                                    </b>
                                </td>
                                <td>
                                    <?php foreach ($opsi as $kunci => $isi): ?>
                                        <div>
                                            <?php if ($kunci === $d['jawaban_benar']): ?>
                                                <span class="badge badge-jawaban"><?= strtoupper($kunci); ?></span>
                                            <?php else: ?>
                                                <span class="badge bg-light text-dark border"><?= strtoupper($kunci); ?></span>
                                            <?php endif; ?>
                                            <?= htmlspecialchars($isi); ?>
                                        </div>
                                    <?php endforeach; ?>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-outline-warning btn-action me-1"
                                            data-bs-toggle="modal" data-bs-target="#modalEditSoal<?= $d['id']; ?>" title="Edit Soal">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                    <a href="admin_soal.php?hapus=<?= $d['id']; ?>" class="btn btn-outline-danger btn-action"
                                       onclick="return confirm('Hapus soal ini?')" title="Hapus Soal">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Belum ada soal. Klik tombol "+ Tambah Soal Baru" untuk mengisi data.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ================= SEMUA MODAL EDIT SOAL (DI LUAR TABEL) ================= -->
    <?php foreach ($daftar_soal as $d): ?>
    <div class="modal fade" id="modalEditSoal<?= $d['id']; ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form action="admin_soal.php" method="POST" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-warning"><i class="fa-solid fa-pen"></i> Edit Soal Kuis</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?= $d['id']; ?>">
                    <div class="mb-3">
                        <label class="fw-bold mb-1">Pertanyaan</label>
                        <input type="text" name="pertanyaan" class="form-control" value="<?= htmlspecialchars($d['pertanyaan']); ?>" required>
                    </div>
                    <div class="row">
                        <?php foreach (['a', 'b', 'c', ] as $kunci): ?>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold mb-1">Opsi <?= strtoupper($kunci); ?></label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <input class="form-check-input mt-0" type="radio"
                                           name="jawaban_benar" value="<?= $kunci; ?>"
                                           <?= ($d['jawaban_benar'] === $kunci) ? 'checked' : ''; ?> required>
                                </span>
                                <input type="text" name="<?= $kunci; ?>" class="form-control"
                                       value="<?= htmlspecialchars($d['opsi_' . $kunci]); ?>" required>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <small class="text-muted">Pilih bulatan di samping opsi untuk menandai jawaban yang benar.</small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="ubah_soal" class="btn btn-warning text-white px-4 rounded-pill">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
    <?php endforeach; ?>

    <!-- MODAL TAMBAH SOAL -->
    <div class="modal fade" id="modalTambahSoal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form action="admin_soal.php" method="POST" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-primary"><i class="fa-solid fa-plus"></i> Tambah Soal Kuis</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="fw-bold mb-1">Pertanyaan</label>
                        <input type="text" name="pertanyaan" class="form-control" placeholder="Tulis pertanyaan kuis..." required>
                    </div>
                    <div class="row">
                        <?php foreach (['a', 'b', 'c',] as $kunci): ?>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold mb-1">Opsi <?= strtoupper($kunci); ?></label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <input class="form-check-input mt-0" type="radio" name="jawaban_benar" value="<?= $kunci; ?>" required>
                                </span>
                                <input type="text" name="<?= $kunci; ?>" class="form-control" placeholder="Opsi <?= strtoupper($kunci); ?>" required>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <small class="text-muted">Pilih bulatan di samping opsi untuk menandai jawaban yang benar.</small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="simpan_soal" class="btn btn-primary px-4 rounded-pill">Simpan Soal</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>