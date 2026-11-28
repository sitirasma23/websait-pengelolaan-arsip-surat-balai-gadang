<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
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
    $rt              = trim($_POST['rt']);
    $rw              = trim($_POST['rw']);
    $kelurahan       = trim($_POST['kelurahan']);
    $kecamatan       = trim($_POST['kecamatan']);
    $kota_kabupaten  = trim($_POST['kota_kabupaten']);

    // Gabungkan alamat lengkap untuk ditampilkan di tabel utama
    $alamat_lengkap = $alamat . " RT " . $rt . "/RW " . $rw . ", " . $kelurahan;

    $query = "INSERT INTO penduduk (nik, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, agama, pekerjaan, status_keluarga, alamat, rt, rw, kelurahan, kecamatan, kota_kabupaten) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "ssssssssssssss", $nik, $nama, $tempat_lahir, $tanggal_lahir, $jenis_kelamin, $agama, $pekerjaan, $status_keluarga, $alamat_lengkap, $rt, $rw, $kelurahan, $kecamatan, $kota_kabupaten);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Data penduduk berhasil disimpan!'); window.location.href='data-penduduk.php';</script>";
        exit();
    } else {
        $pesan = "Gagal menyimpan data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIBARA - Tambah Data Penduduk</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/tambah-penduduk.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        
        <!-- SIDEBAR -->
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

        <!-- KONTEN UTAMA -->
        <main class="main-content">
            <header class="topbar">
                <div class="header-title">
                    <h1>Tambah Data Penduduk</h1>
                    <p>Lengkapi data penduduk untuk pelayanan surat</p>
                </div>
                <div class="topbar-right">
                    <div class="search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" placeholder="Cari.......">
                    </div>
                    <div class="notification-icon">
                        <i class="fa-solid fa-bell"></i>
                        <span class="badge">1</span>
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

            <form action="tambah-penduduk.php" method="POST" class="form-container-card">
                
                <!-- BAGIAN 1: INFORMASI PENDUDUK -->
                <div class="form-section-title">
                    <i class="fa-regular fa-user"></i>
                    <h3>Informasi Penduduk</h3>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label>NIK</label>
                        <input type="text" name="nik" maxlength="16" placeholder="Masukkan 16 digit NIK" required>
                    </div>

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" placeholder="Masukkan Nama Lengkap Penduduk" required>
                    </div>

                    <div class="form-group">
                        <label>Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" placeholder="Masukkan Tempat Lahir" required>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" required>
                    </div>

                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin" required>
                            <option value="" disabled selected>Pilih Jenis Kelamin</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Agama</label>
                        <select name="agama" required>
                            <option value="" disabled selected>Pilih Agama</option>
                            <option value="Islam">Islam</option>
                            <option value="Kristen">Kristen</option>
                            <option value="Katolik">Katolik</option>
                            <option value="Hindu">Hindu</option>
                            <option value="Buddha">Buddha</option>
                            <option value="Khonghucu">Khonghucu</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Pekerjaan</label>
                        <select name="pekerjaan" required>
                            <option value="" disabled selected>Pilih Pekerjaan</option>
                            <option value="Petani">Petani</option>
                            <option value="IRT">IRT</option>
                            <option value="Pelajar">Pelajar</option>
                            <option value="Karyawan">Karyawan</option>
                            <option value="PNS">PNS</option>
                            <option value="Wiraswasta">Wiraswasta</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Status Keluarga</label>
                        <select name="status_keluarga" required>
                            <option value="" disabled selected>Pilih Status Keluarga</option>
                            <option value="Kepala Keluarga">Kepala Keluarga</option>
                            <option value="Suami">Suami</option>
                            <option value="Istri">Istri</option>
                            <option value="Anak">Anak</option>
                        </select>
                    </div>
                </div>

                <!-- BAGIAN 2: INFORMASI ALAMAT -->
                <div class="form-section-title margin-top-title">
                    <i class="fa-solid fa-location-dot"></i>
                    <h3>Informasi Alamat</h3>
                </div>

                <div class="form-group full-width">
                    <input type="text" name="alamat" placeholder="Alamat Lengkap" required>
                </div>

                <div class="form-grid-address">
                    <div class="form-group">
                        <input type="text" name="rt" placeholder="RT" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="rw" placeholder="RW" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="kelurahan" value="Balai Gadang" placeholder="Kelurahan" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="kecamatan" value="Kecamatan Kota Tangah" placeholder="Kecamatan" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="kota_kabupaten" value="Kota Padang" placeholder="Kota Kabupaten" required>
                    </div>
                </div>

                <!-- TOMBOL ACTION -->
                <div class="form-buttons">
                    <a href="data-penduduk.php" class="btn-batal">Batal</a>
                    <button type="submit" class="btn-simpan">Simpan</button>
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