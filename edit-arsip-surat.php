<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'] ?? 0;
$query_get = mysqli_query($koneksi, "SELECT * FROM arsip_surat WHERE id = '$id'");
$data = mysqli_fetch_assoc($query_get);

if (!$data) {
    header("Location: arsip-surat.php");
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $no_surat     = trim($_POST['no_surat']);
    $nama_pemohon = trim($_POST['nama_pemohon']);
    $jenis_arsip  = $_POST['jenis_arsip'];
    $jenis_surat  = $_POST['jenis_surat'];
    $tanggal_surat= $_POST['tanggal_surat'];
    $tahun        = $_POST['tahun'];
    $perihal      = trim($_POST['perihal']);
    $keterangan   = trim($_POST['keterangan']);
    
    $file_nama = $data['file_surat'];

    // Jika mengunggah berkas baru
    if (isset($_FILES['file_surat']) && $_FILES['file_surat']['error'] == 0) {
        $allowed = ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'];
        $filename = $_FILES['file_surat']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            $file_nama = time() . '_' . preg_replace("/[^a-zA-Z0-9.]/", "_", $filename);
            move_uploaded_file($_FILES['file_surat']['tmp_name'], "assets/uploads/" . $file_nama);
        }
    }

    $query_update = "UPDATE arsip_surat SET 
                        no_surat = ?, nama_pemohon = ?, jenis_arsip = ?, jenis_surat = ?, 
                        tanggal_surat = ?, tahun = ?, perihal = ?, keterangan = ?, file_surat = ?
                    WHERE id = ?";
    $stmt = mysqli_prepare($koneksi, $query_update);
    mysqli_stmt_bind_param($stmt, "sssssssssi", $no_surat, $nama_pemohon, $jenis_arsip, $jenis_surat, $tanggal_surat, $tahun, $perihal, $keterangan, $file_nama, $id);

    if (mysqli_stmt_execute($stmt)) {
        // Catat aktivitas edit secara otomatis
        catatAktivitas($koneksi, $_SESSION['user_id'], $_SESSION['nama'], 'Staff memperbarui data arsip', $perihal, 'edit');

        header("Location: arsip-surat.php?status=edit_sukses");
        exit();
    } else {
        $error = "Gagal memperbarui data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIBARAT - Edit Arsip Surat</title>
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
        .btn-submit { background: #f39c12; color: #fff; border: none; padding: 10px 24px; border-radius: 6px; font-weight: 700; cursor: pointer; }
        .btn-cancel { background: #95a5a6; color: #fff; text-decoration: none; padding: 10px 24px; border-radius: 6px; font-weight: 700; }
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
                    <h1>Edit Arsip Surat</h1>
                    <p>Perbarui informasi data arsip surat</p>
                </div>
            </header>

            <div class="form-card">
                <form action="edit-arsip-surat.php?id=<?= $id; ?>" method="POST" enctype="multipart/form-data">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>No Surat</label>
                            <input type="text" name="no_surat" value="<?= htmlspecialchars($data['no_surat']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Nama Pemohon</label>
                            <input type="text" name="nama_pemohon" value="<?= htmlspecialchars($data['nama_pemohon']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Jenis Arsip</label>
                            <select name="jenis_arsip" required>
                                <option value="Buku Umum" <?= $data['jenis_arsip'] == 'Buku Umum' ? 'selected' : ''; ?>>Buku Umum</option>
                                <option value="Domisili" <?= $data['jenis_arsip'] == 'Domisili' ? 'selected' : ''; ?>>Domisili</option>
                                <option value="Surat Masuk" <?= $data['jenis_arsip'] == 'Surat Masuk' ? 'selected' : ''; ?>>Surat Masuk</option>
                                <option value="Surat Keluar" <?= $data['jenis_arsip'] == 'Surat Keluar' ? 'selected' : ''; ?>>Surat Keluar</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Jenis Surat</label>
                            <select name="jenis_surat" required>
                                <option value="Beda Nama" <?= $data['jenis_surat'] == 'Beda Nama' ? 'selected' : ''; ?>>Beda Nama</option>
                                <option value="Ket. Domisili" <?= $data['jenis_surat'] == 'Ket. Domisili' ? 'selected' : ''; ?>>Ket. Domisili</option>
                                <option value="Permohonan Data Penduduk" <?= $data['jenis_surat'] == 'Permohonan Data Penduduk' ? 'selected' : ''; ?>>Permohonan Data Penduduk</option>
                                <option value="Surat Tanah" <?= $data['jenis_surat'] == 'Surat Tanah' ? 'selected' : ''; ?>>Surat Tanah</option>
                                <option value="Surat Kepemilikan / Keterangan Tanah" <?= $data['jenis_surat'] == 'Surat Kepemilikan / Keterangan Tanah' ? 'selected' : ''; ?>>Surat Kepemilikan / Keterangan Tanah</option>
                                <option value="KRK" <?= $data['jenis_surat'] == 'KRK' ? 'selected' : ''; ?>>KRK</option>
                                <option value="Surat Ahli Waris" <?= $data['jenis_surat'] == 'Surat Ahli Waris' ? 'selected' : ''; ?>>Surat Ahli Waris</option>
                                <option value="Surat Keterangan Waris Tanah" <?= $data['jenis_surat'] == 'Surat Keterangan Waris Tanah' ? 'selected' : ''; ?>>Surat Keterangan Waris Tanah</option>
                                <option value="Surat Kepemilikan Tanah" <?= $data['jenis_surat'] == 'Surat Kepemilikan Tanah' ? 'selected' : ''; ?>>Surat Kepemilikan Tanah</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Tanggal Surat</label>
                            <input type="date" name="tanggal_surat" value="<?= $data['tanggal_surat']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Tahun</label>
                            <input type="number" name="tahun" value="<?= $data['tahun']; ?>" required>
                        </div>
                        <div class="form-group full">
                            <label>Perihal</label>
                            <input type="text" name="perihal" value="<?= htmlspecialchars($data['perihal']); ?>" required>
                        </div>
                        <div class="form-group full">
                            <label>Keterangan</label>
                            <textarea name="keterangan" rows="3"><?= htmlspecialchars($data['keterangan']); ?></textarea>
                        </div>
                        <div class="form-group full">
                            <label>Ganti Berkas (Biarkan kosong jika tidak diubah)</label>
                            <input type="file" name="file_surat">
                            <?php if (!empty($data['file_surat'])): ?>
                                <small style="color: #666; margin-top: 4px;">File saat ini: <?= htmlspecialchars($data['file_surat']); ?></small>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="btn-group">
                        <a href="arsip-surat.php" class="btn-cancel">Batal</a>
                        <button type="submit" class="btn-submit"><i class="fa-solid fa-pen-to-square"></i> Update Data</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>