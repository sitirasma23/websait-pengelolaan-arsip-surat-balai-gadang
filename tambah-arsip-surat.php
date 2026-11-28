<?php
session_start();
require_once 'koneksi.php';

// Validasi Keamanan Login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error   = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $no_surat     = trim($_POST['no_surat']);
    $nama_pemohon = trim($_POST['nama_pemohon']);
    $jenis_arsip  = $_POST['jenis_arsip'];
    $jenis_surat  = $_POST['jenis_surat'];
    $tanggal_surat= $_POST['tanggal_surat'];
    $tahun        = $_POST['tahun'] ?? date('Y', strtotime($tanggal_surat));
    $perihal      = trim($_POST['perihal']);
    $keterangan   = trim($_POST['keterangan']);

    // Proses Unggah File Berkas Surat
    $file_nama = "";
    if (isset($_FILES['file_surat']) && $_FILES['file_surat']['error'] == 0) {
        $allowed = ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'];
        $filename = $_FILES['file_surat']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            $file_nama = time() . '_' . preg_replace("/[^a-zA-Z0-9.]/", "_", $filename);
            $target_dir = "assets/uploads/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            move_uploaded_file($_FILES['file_surat']['tmp_name'], $target_dir . $file_nama);
        } else {
            $error = "Format file tidak didukung! Gunakan PDF, JPG, PNG, atau DOC.";
        }
    }

    if (empty($error)) {
        $query = "INSERT INTO arsip_surat (no_surat, nama_pemohon, jenis_arsip, jenis_surat, tanggal_surat, tahun, perihal, keterangan, file_surat) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($koneksi, $query);
        mysqli_stmt_bind_param($stmt, "sssssssss", $no_surat, $nama_pemohon, $jenis_arsip, $jenis_surat, $tanggal_surat, $tahun, $perihal, $keterangan, $file_nama);

        if (mysqli_stmt_execute($stmt)) {
            // Otomatis catat log aktivitas
            catatAktivitas($koneksi, $_SESSION['user_id'], $_SESSION['nama'], 'Staff menambahkan surat masuk', $perihal, 'tambah');

            header("Location: arsip-surat.php?status=tambah_sukses");
            exit();
        } else {
            $error = "Gagal menyimpan data ke database: " . mysqli_error($koneksi);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIBARAT - Tambah Arsip Surat</title>
    <link rel="stylesheet" href="assets/css/dashboard.css?v=1.1">
    <link rel="stylesheet" href="assets/css/arsip-surat.css?v=1.1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .form-card { background: #fff; padding: 30px; border-radius: 10px; max-width: 800px; margin: 0 auto; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { display: flex; flex-direction: column; gap: 6px; margin-bottom: 15px; }
        .form-group.full { grid-column: span 2; }
        .form-group label { font-weight: 700; font-size: 13px; color: #333; }
        .form-group input, .form-group select, .form-group textarea { padding: 9px 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 13px; outline: none; }
        .btn-group { display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px; }
        .btn-submit { background: #27ae60; color: #fff; border: none; padding: 10px 24px; border-radius: 6px; font-weight: 700; cursor: pointer; }
        .btn-cancel { background: #95a5a6; color: #fff; text-decoration: none; padding: 10px 24px; border-radius: 6px; font-weight: 700; }
        .alert-error { background: #f8d7da; color: #721c24; padding: 12px; border-radius: 6px; margin-bottom: 20px; font-size: 13px; }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <img src="assets/img/logo-sibara.png" alt="Logo SIBARAT" class="sidebar-logo">
                <h2>SIBARAT</h2>
                <p>Sistem Informasi<br>Balai Gadang Arsip</p>
            </div>
            <nav class="sidebar-menu">
                <ul>
                    <li><a href="dashboard.php"><i class="fa-solid fa-chart-simple"></i> Dashboard</a></li>
                    <li><a href="data-penduduk.php"><i class="fa-solid fa-users"></i> Data Penduduk</a></li>
                    <li class="active"><a href="arsip-surat.php"><i class="fa-solid fa-folder-open"></i> Arsip Surat</a></li>
                    <li><a href="laporan-administrasi.php"><i class="fa-solid fa-file-lines"></i> Laporan Administrasi</a></li>
                    <li><a href="logout.php"><i class="fa-solid fa-door-open"></i> Logout</a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <div class="header-title">
                    <h1>Tambah Arsip Surat</h1>
                    <p>Input data pengarsipan surat baru ke dalam sistem</p>
                </div>
            </header>

            <div class="form-card">
                <?php if (!empty($error)): ?>
                    <div class="alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form action="tambah-arsip-surat.php" method="POST" enctype="multipart/form-data">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>No Surat</label>
                            <input type="text" name="no_surat" placeholder="Contoh: 001/SK/i/2026" required>
                        </div>
                        <div class="form-group">
                            <label>Nama Pemohon</label>
                            <input type="text" name="nama_pemohon" placeholder="Masukkan nama pemohon" required>
                        </div>
                        <div class="form-group">
                            <label>Jenis Arsip</label>
                            <select name="jenis_arsip" required>
                                <option value="Buku Umum">Buku Umum</option>
                                <option value="Domisili">Domisili</option>
                                <option value="Surat Masuk">Surat Masuk</option>
                                <option value="Surat Keluar">Surat Keluar</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Jenis Surat</label>
                            <select name="jenis_surat" required>
                                <option value="Beda Nama">Beda Nama</option>
                                <option value="Ket. Domisili">Ket. Domisili</option>
                                <option value="Permohonan Data Penduduk">Permohonan Data Penduduk</option>
                                <option value="Surat Tanah">Surat Tanah</option>
                                <option value="Surat Kepemilikan / Keterangan Tanah">Surat Kepemilikan / Keterangan Tanah</option>
                                <option value="KRK">KRK</option>
                                <option value="Surat Ahli Waris">Surat Ahli Waris</option>
                                <option value="Surat Keterangan Waris Tanah">Surat Keterangan Waris Tanah</option>
                                <option value="Surat Kepemilikan Tanah">Surat Kepemilikan Tanah</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Tanggal Surat</label>
                            <input type="date" name="tanggal_surat" required>
                        </div>
                        <div class="form-group">
                            <label>Tahun</label>
                            <input type="number" name="tahun" value="2026" required>
                        </div>
                        <div class="form-group full">
                            <label>Perihal</label>
                            <input type="text" name="perihal" placeholder="Masukkan perihal surat" required>
                        </div>
                        <div class="form-group full">
                            <label>Keterangan</label>
                            <textarea name="keterangan" rows="3" placeholder="Masukkan keterangan tambahan jika ada..."></textarea>
                        </div>
                        <div class="form-group full">
                            <label>Unggah Berkas (PDF / Gambar / Doc)</label>
                            <input type="file" name="file_surat">
                        </div>
                    </div>

                    <div class="btn-group">
                        <a href="arsip-surat.php" class="btn-cancel">Batal</a>
                        <button type="submit" class="btn-submit"><i class="fa-solid fa-floppy-disk"></i> Simpan Data</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>