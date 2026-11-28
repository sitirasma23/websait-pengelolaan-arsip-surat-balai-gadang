<?php
session_start();
require_once 'koneksi.php';

// Hanya Admin / Lurah yang boleh mengakses halaman ini
if (!isset($_SESSION['user_id']) || strcasecmp($_SESSION['role'], 'Admin') !== 0) {
    header("Location: dashboard.php");
    exit();
}

$pesan = "";

// 1. TAMBAH AKUN BARU (EMAIL KELURAHAN)
if (isset($_POST['tambah_akun'])) {
    $nama     = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $role     = $_POST['role'];
    $password = password_hash(trim($_POST['password']), PASSWORD_DEFAULT); // Enkripsi aman

    $cek = mysqli_query($koneksi, "SELECT id FROM users WHERE username='$username' OR email='$email'");
    if (mysqli_num_rows($cek) > 0) {
        $pesan = "<div class='alert-err'>Username atau Email sudah digunakan!</div>";
    } else {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO users (nama, username, email, password, role) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssss", $nama, $username, $email, $password, $role);
        if (mysqli_stmt_execute($stmt)) {
            $pesan = "<div class='alert-ok'>Akun kelurahan berhasil ditambahkan!</div>";
        }
    }
}

// 2. HAPUS AKUN
if (isset($_GET['hapus'])) {
    $id_hapus = (int)$_GET['hapus'];
    if ($id_hapus !== (int)$_SESSION['user_id']) { // Cegah hapus diri sendiri
        mysqli_query($koneksi, "DELETE FROM users WHERE id = $id_hapus");
        header("Location: kelola-akun.php?status=terhapus");
        exit();
    }
}

$daftar_user = mysqli_query($koneksi, "SELECT * FROM users ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIBARAT - Kelola Akun Kelurahan</title>
    <link rel="stylesheet" href="assets/css/dashboard-admin.css?v=1.2">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .grid-akun { display: grid; grid-template-columns: 1fr 1.6fr; gap: 25px; }
        .card-box { background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); }
        .card-box h3 { margin-bottom: 15px; font-size: 16px; color: #0d3b66; }
        .fg { display: flex; flex-direction: column; gap: 5px; margin-bottom: 12px; }
        .fg label { font-size: 13px; font-weight: 700; }
        .fg input, .fg select { padding: 8px 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 13px; }
        .btn-simpan { background: #0d3b66; color: #fff; border: none; padding: 10px; border-radius: 6px; font-weight: 700; cursor: pointer; width: 100%; margin-top: 5px; }
        .tbl-akun { width: 100%; border-collapse: collapse; font-size: 13px; }
        .tbl-akun th { background: #0d3b66; color: #fff; padding: 10px; text-align: left; }
        .tbl-akun td { padding: 10px; border-bottom: 1px solid #eee; }
        .badge-role { padding: 3px 10px; border-radius: 12px; font-size: 11px; font-weight: 700; color: #fff; }
        .alert-ok { background: #d4edda; color: #155724; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 13px; }
        .alert-err { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 13px; }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- SIDEBAR ADMIN -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <img src="assets/img/logo-sibara.png" alt="Logo SIBARAT" class="sidebar-logo">
                <h2>SIBARAT</h2>
                <p>Sistem Informasi Kelurahan<br>Balai Gadang Arsip dan Surat</p>
            </div>
            <nav class="sidebar-menu">
                <ul>
                    <li><a href="dashboard.php"><i class="fa-solid fa-chart-simple"></i> Dashboard</a></li>
                    <li><a href="monitoring.php"><i class="fa-solid fa-file-invoice"></i> Monitoring</a></li>
                    <li class="active"><a href="kelola-akun.php"><i class="fa-solid fa-user-gear"></i> Kelola Akun</a></li>
                    <li><a href="logout.php"><i class="fa-solid fa-door-open"></i> Logout</a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <div class="header-title">
                    <h1>Manajemen Akun Kelurahan</h1>
                    <p>Kelola email dan hak akses login untuk Admin/Lurah serta Staff Kelurahan</p>
                </div>
            </header>

            <?= $pesan; ?>

            <div class="grid-akun">
                <!-- FORM TAMBAH AKUN -->
                <div class="card-box">
                    <h3><i class="fa-solid fa-user-plus"></i> Buat Akun Baru</h3>
                    <form method="POST" action="kelola-akun.php">
                        <div class="fg">
                            <label>Nama Lengkap / Jabatan</label>
                            <input type="text" name="nama" placeholder="Contoh: Lurah Balai Gadang" required>
                        </div>
                        <div class="fg">
                            <label>Email Resmi Kelurahan</label>
                            <input type="email" name="email" placeholder="Contoh: kelurahan@padang.go.id" required>
                        </div>
                        <div class="fg">
                            <label>Username (Opsional untuk Login)</label>
                            <input type="text" name="username" placeholder="Contoh: lurah_bg" required>
                        </div>
                        <div class="fg">
                            <label>Password</label>
                            <input type="password" name="password" placeholder="Buat password baru" required>
                        </div>
                        <div class="fg">
                            <label>Hak Akses (Role)</label>
                            <select name="role" required>
                                <option value="Admin">Admin (Lurah / Pimpinan)</option>
                                <option value="Staff">Staff (Operator Arsip)</option>
                            </select>
                        </div>
                        <button type="submit" name="tambah_akun" class="btn-simpan">Simpan Akun</button>
                    </form>
                </div>

                <!-- DAFTAR AKUN AKTIF -->
                <div class="card-box">
                    <h3><i class="fa-solid fa-users"></i> Daftar Akun Terdaftar</h3>
                    <table class="tbl-akun">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Email / Username</th>
                                <th>Role</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($u = mysqli_fetch_assoc($daftar_user)): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($u['nama']); ?></strong></td>
                                <td>
                                    <?= htmlspecialchars($u['email'] ?? '-'); ?><br>
                                    <small style="color:#777;">User: <?= htmlspecialchars($u['username']); ?></small>
                                </td>
                                <td>
                                    <span class="badge-role" style="background: <?= $u['role'] == 'Admin' ? '#e67e22' : '#27ae60'; ?>;">
                                        <?= htmlspecialchars($u['role']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                        <a href="kelola-akun.php?hapus=<?= $u['id']; ?>" onclick="return confirm('Hapus akun ini?')" style="color:#e74c3c;"><i class="fa-solid fa-trash"></i></a>
                                    <?php else: ?>
                                        <small style="color:#aaa;">Aktif</small>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>