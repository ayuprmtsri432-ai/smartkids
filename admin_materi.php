<?php
session_start();
include "config/koneksi.php";

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php"); exit;
}

// ================= PROSES SIMPAN MATERI BARU =================
if (isset($_POST['simpan_materi'])) {
    $stmt = mysqli_prepare($conn, "INSERT INTO materi (judul_materi, kategori, isi_materi) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param(
        $stmt,
        "sss",
        $_POST['judul_materi'],
        $_POST['kategori'],
        $_POST['isi_materi']
    );
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: admin_materi.php");
    exit;
}

// ================= PROSES UBAH MATERI =================
if (isset($_POST['ubah_materi'])) {
    $stmt = mysqli_prepare($conn, "UPDATE materi SET judul_materi=?, kategori=?, isi_materi=? WHERE id=?");
    mysqli_stmt_bind_param(
        $stmt,
        "sssi",
        $_POST['judul_materi'],
        $_POST['kategori'],
        $_POST['isi_materi'],
        $_POST['id']
    );
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: admin_materi.php");
    exit;
}

// ================= PROSES HAPUS MATERI =================
if (isset($_GET['hapus_materi'])) {
    $stmt = mysqli_prepare($conn, "DELETE FROM materi WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $_GET['hapus_materi']);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: admin_materi.php");
    exit;
}

// ================= AMBIL SEMUA DATA MATERI SEKALIGUS =================
$materi_result = mysqli_query($conn, "SELECT * FROM materi ORDER BY id DESC");
$daftar_materi = [];
while ($row = mysqli_fetch_assoc($materi_result)) {
    $daftar_materi[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Materi Belajar - SmartKids</title>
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
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand"> SmartKids</div>
        <nav class="nav flex-column">
            <a class="nav-link" href="admin.php"><i class="fa-solid fa-chart-pie"></i> Monitor Utama</a>
            <a class="nav-link active" href="admin_materi.php"><i class="fa-solid fa-book-open"></i> Kelola Materi</a>
            <a class="nav-link" href="admin_soal.php"><i class="fa-solid fa-file-question"></i> Kelola Soal Kuis</a>
            <hr>
            <a class="nav-link text-danger" href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a>
        </nav>
    </div>

    <div class="content-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 style="font-family: 'Fredoka', sans-serif; color: #6c4ab6;">Manajemen Materi Pelajaran</h2>
            <button class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#modalTambahMateri">
                <i class="fa-solid fa-plus"></i> Tambah Materi Baru
            </button>
        </div>

        <div class="glass-card">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th width="8%">No</th>
                        <th width="50%">Judul Materi</th>
                        <th width="22%">Kategori</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($daftar_materi) > 0): ?>
                        <?php $no = 1; foreach ($daftar_materi as $m): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td>
                                    <b class="text-primary" role="button" style="cursor:pointer;"
                                       data-bs-toggle="modal" data-bs-target="#modalEditMateri<?= $m['id']; ?>"
                                       title="Klik untuk edit materi ini">
                                        <?= htmlspecialchars($m['judul_materi']); ?>
                                    </b>
                                </td>
                                <td><span class="badge bg-secondary px-3 py-2 rounded-pill"><?= htmlspecialchars($m['kategori']); ?></span></td>
                                <td>
                                    <button type="button" class="btn btn-outline-warning btn-action me-1"
                                            data-bs-toggle="modal" data-bs-target="#modalEditMateri<?= $m['id']; ?>" title="Edit Materi">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                    <a href="admin_materi.php?hapus_materi=<?= $m['id']; ?>" class="btn btn-outline-danger btn-action" onclick="return confirm('Hapus materi ini?')" title="Hapus Materi">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Belum ada materi. Klik tombol "+ Tambah Materi Baru" untuk mengisi data.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ================= SEMUA MODAL EDIT MATERI (DI LUAR TABEL) ================= -->
    <?php foreach ($daftar_materi as $m): ?>
    <div class="modal fade" id="modalEditMateri<?= $m['id']; ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form action="admin_materi.php" method="POST" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-warning"><i class="fa-solid fa-pen"></i> Edit Materi Pembelajaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?= $m['id']; ?>">
                    <div class="mb-3">
                        <label class="fw-bold mb-1">Judul Materi</label>
                        <input type="text" name="judul_materi" class="form-control" value="<?= htmlspecialchars($m['judul_materi']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold mb-1">Kategori</label>
                        <input type="text" name="kategori" class="form-control" value="<?= htmlspecialchars($m['kategori']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold mb-1">Isi Konten Pembelajaran</label>
                        <textarea name="isi_materi" class="form-control" rows="8" required><?= htmlspecialchars($m['isi_materi']); ?></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="ubah_materi" class="btn btn-warning text-white px-4 rounded-pill">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
    <?php endforeach; ?>

    <!-- MODAL TAMBAH MATERI -->
    <div class="modal fade" id="modalTambahMateri" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form action="admin_materi.php" method="POST" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-primary"><i class="fa-solid fa-plus"></i> Tambah Materi Edukasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="fw-bold mb-1">Judul Materi</label>
                        <input type="text" name="judul_materi" class="form-control" placeholder="Contoh: Mengenal Bahaya Cyberbullying" required>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold mb-1">Kategori</label>
                        <input type="text" name="kategori" placeholder="Misal: Internet Sehat, Sains, Matematika" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold mb-1">Isi Konten Pembelajaran</label>
                        <textarea name="isi_materi" class="form-control" placeholder="Tulis isi materi secara lengkap di sini..." rows="6" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="simpan_materi" class="btn btn-primary px-4 rounded-pill">Simpan Materi</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>