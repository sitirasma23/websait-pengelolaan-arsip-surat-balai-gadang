<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: data-penduduk.php");
    exit();
}

$query = "SELECT * FROM penduduk WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data) {
    echo "<script>alert('Data penduduk tidak ditemukan!'); window.location.href='data-penduduk.php';</script>";
    exit();
}

$pesan = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nik             = trim($_POST['nik']);
    $nama            = trim($_POST['nama']);
    $tempat_lahir    = trim($_POST['tempat_lahir']);
    $tanggal_lahir   = trim($_POST['tanggal_lahir']);
    $jenis_kelamin   = trim($_POST['jenis_kelamin']);
    $agama           = trim($_POST['agama']);
    $pekerjaan       = trim($_POST['pekerjaan']);
    $status_keluarga = trim($_POST['status_keluarga']);
    $alamat          = trim($_POST['alamat']);

    $q_update = "UPDATE penduduk SET nik=?, nama=?, tempat_lahir=?, tanggal_lahir=?, jenis_kelamin=?, agama=?, pekerjaan=?, status_keluarga=?, alamat=? WHERE id=?";
    $stmt_up = mysqli_prepare($koneksi, $q_update);
    mysqli_stmt_bind_param($stmt_up, "sssssssssi", $nik, $nama, $tempat_lahir, $tanggal_lahir, $jenis_kelamin, $agama, $pekerjaan, $status_keluarga, $alamat, $id);

    if (mysqli_stmt_execute($stmt_up)) {
        echo "<script>alert('Data penduduk berhasil diperbarui!'); window.location.href='data-penduduk.php';</script>";
        exit();
    } else {
        $pesan = "Gagal memperbarui data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIBARA - Edit Data Penduduk</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/tambah-penduduk.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        
        <aside class="sidebar">
            <div class="sidebar-header">
                <img src="assets/img/logo-sibara.png" alt="Logo SIBARA" class="sidebar-logo">
                <h2>SIBARA</h2>
                <p>Sistem Informasi<br>Balai Gadang Arsip</p>
            </div>
            <nav class="sidebar-menu">
                <ul>
                    <li><a href="dashboard.php"><i class="fa-solid fa-chart-simple"></i> Dashboard</a></li>
                    <li class="active"><a href="data-penduduk.php"><i class="fa-solid fa-users"></i> Data Penduduk</a></li>
                    <li><a href="arsip-surat.php"><i class="fa-solid fa-folder-open"></i> Arsip Surat</a></li>
                    <li><a href="laporan-administrasi.php"><i class="fa-solid fa-file-lines"></i> Laporan Administrasi</a></li>
                    <li><a href="javascript:void(0)" onclick="konfirmasiLogout()"><i class="fa-solid fa-door-open"></i> Logout</a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <div class="header-title">
                    <h1>Edit Data Penduduk</h1>
                    <p>Perbarui data penduduk untuk pelayanan surat</p>
                </div>
                <div class="topbar-right">
                    <div class="search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" placeholder="Cari.......">
                    </div>
                    <div class="user-profile">
                        <div class="avatar"><i class="fa-regular fa-user"></i></div>
                        <span class="role-text"><?= htmlspecialchars($_SESSION['role'] ?? 'Staff'); ?></span>
                    </div>
                </div>
            </header>

            <?php if (!empty($pesan)): ?>
                <div class="alert-error"><?= $pesan; ?></div>
            <?php endif; ?>

            <form action="edit-penduduk.php?id=<?= $id; ?>" method="POST" class="form-container-card">
                <div class="form-section-title">
                    <i class="fa-regular fa-user"></i>
                    <h3>Informasi Penduduk</h3>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label>NIK</label>
                        <input type="text" name="nik" value="<?= htmlspecialchars($data['nik']); ?>" maxlength="16" required>
                    </div>

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" value="<?= htmlspecialchars($data['tempat_lahir'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" value="<?= htmlspecialchars($data['tanggal_lahir'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin" required>
                            <option value="Laki-laki" <?= $data['jenis_kelamin'] == 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                            <option value="Perempuan" <?= $data['jenis_kelamin'] == 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Agama</label>
                        <select name="agama" required>
                            <?php 
                            $agama_list = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Khonghucu'];
                            foreach ($agama_list as $a):
                            ?>
                                <option value="<?= $a; ?>" <?= ($data['agama'] ?? '') == $a ? 'selected' : ''; ?>><?= $a; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Pekerjaan</label>
                        <select name="pekerjaan" required>
                            <?php 
                            $pek_list = ['Petani', 'IRT', 'Pelajar', 'Karyawan', 'PNS', 'Wiraswasta'];
                            foreach ($pek_list as $p):
                            ?>
                                <option value="<?= $p; ?>" <?= $data['pekerjaan'] == $p ? 'selected' : ''; ?>><?= $p; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Status Keluarga</label>
                        <select name="status_keluarga" required>
                            <?php 
                            $status_list = ['Kepala Keluarga', 'Suami', 'Istri', 'Anak'];
                            foreach ($status_list as $s):
                            ?>
                                <option value="<?= $s; ?>" <?= ($data['status_keluarga'] ?? '') == $s ? 'selected' : ''; ?>><?= $s; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-section-title margin-top-title">
                    <i class="fa-solid fa-location-dot"></i>
                    <h3>Informasi Alamat</h3>
                </div>

                <div class="form-group full-width">
                    <input type="text" name="alamat" value="<?= htmlspecialchars($data['alamat']); ?>" required>
                </div>

                <div class="form-buttons">
                    <a href="data-penduduk.php" class="btn-batal">Batal</a>
                    <button type="submit" class="btn-simpan">Simpan Perubahan</button>
                </div>
            </form>
        </main>
    </div>

    <!-- MODAL LOGOUT -->
    <div id="modalLogout" class="modal-overlay">
        <div class="modal-box">
            <h3>Yakin logout?</h3>
            <div class="modal-buttons">
                <a href="logout.php" class="btn-modal-ya">ya</a>
                <button type="button" class="btn-modal-tidak" onclick="tutupModalLogout()">Tidak</button>
            </div>
        </div>
    </div>

    <script>
        function konfirmasiLogout() {
            document.getElementById('modalLogout').style.display = 'flex';
        }
        function tutupModalLogout() {
            document.getElementById('modalLogout').style.display = 'none';
        }
    </script>
</body>
</html>