<?php
session_start();
require_once 'koneksi.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

// Pastikan kolom 'email' tersedia di tabel users
$cek_kolom_email = mysqli_query($koneksi, "SHOW COLUMNS FROM `users` LIKE 'email'");
if ($cek_kolom_email && mysqli_num_rows($cek_kolom_email) == 0) {
    mysqli_query($koneksi, "ALTER TABLE `users` ADD `email` VARCHAR(100) UNIQUE DEFAULT NULL AFTER `username`");
}

// Cek apakah kolom 'nama' sempat ditambahkan sebelumnya
$cek_kolom_nama = mysqli_query($koneksi, "SHOW COLUMNS FROM `users` LIKE 'nama'");
$punya_kolom_nama = ($cek_kolom_nama && mysqli_num_rows($cek_kolom_nama) > 0);

$error   = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_lengkap = trim($_POST['nama']);
    $email        = trim($_POST['email']);
    $username     = trim($_POST['username']);
    $role         = $_POST['role'];
    $password     = trim($_POST['password']);
    $konfirm      = trim($_POST['konfirmasi_password']);

    if (empty($nama_lengkap) || empty($email) || empty($username) || empty($password)) {
        $error = "Semua kolom wajib diisi!";
    } elseif ($password !== $konfirm) {
        $error = "Konfirmasi kata sandi tidak cocok!";
    } else {
        $cek = mysqli_prepare($koneksi, "SELECT id FROM users WHERE email = ? OR username = ?");
        mysqli_stmt_bind_param($cek, "ss", $email, $username);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);

        if (mysqli_stmt_num_rows($cek) > 0) {
            $error = "Email atau Username tersebut sudah terdaftar!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            if ($punya_kolom_nama) {
                $stmt = mysqli_prepare($koneksi, "INSERT INTO users (nama_lengkap, nama, username, email, password, role) VALUES (?, ?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "ssssss", $nama_lengkap, $nama_lengkap, $username, $email, $hashed_password, $role);
            } else {
                $stmt = mysqli_prepare($koneksi, "INSERT INTO users (nama_lengkap, username, email, password, role) VALUES (?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "sssss", $nama_lengkap, $username, $email, $hashed_password, $role);
            }

            if (mysqli_stmt_execute($stmt)) {
                $success = "Pendaftaran berhasil! Silakan klik Masuk di bawah untuk login.";
            } else {
                $error = "Terjadi kesalahan saat menyimpan akun: " . mysqli_error($koneksi);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIBARAT - Pendaftaran Akun Kelurahan</title>
    <link rel="stylesheet" href="assets/css/login.css?v=1.5">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .login-card {
            max-width: 1020px;
            min-height: auto;
            height: auto;
        }
        .login-form-container {
            padding: 25px 35px;
            justify-content: center;
        }
        .form-header {
            margin-bottom: 14px;
        }
        .form-header img {
            width: 48px;
            margin-bottom: 5px;
        }
        .form-header h2 {
            font-size: 20px;
        }
        .form-grid-reg {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px 14px;
        }
        .form-grid-reg .full-col {
            grid-column: span 2;
        }
        .form-group {
            margin-bottom: 0;
        }
        .form-group label {
            font-size: 12px;
            margin-bottom: 4px;
            display: block;
        }
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 9px 12px;
            border: 1.5px solid #cbd5e1;
            border-radius: 7px;
            font-size: 13px;
            background: #f8fafc;
            outline: none;
        }
        .form-group input:focus,
        .form-group select:focus {
            border-color: #0d3b66;
            background: #ffffff;
        }
        .btn-login-submit {
            margin-top: 14px;
            padding: 11px;
        }
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            padding: 9px 12px;
            border-radius: 7px;
            font-size: 12px;
            margin-bottom: 12px;
            border: 1px solid #a7f3d0;
        }
        .alert-error {
            padding: 9px 12px;
            font-size: 12px;
            margin-bottom: 12px;
        }
        .auth-link {
            text-align: center;
            margin-top: 12px;
            font-size: 13px;
            color: #475569;
        }
        .auth-link a {
            color: #0d3b66;
            font-weight: 700;
            text-decoration: none;
        }
        .auth-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body class="login-body">

    <div class="login-card">
        <!-- SISI KIRI: BANNER IDENTITAS KELURAHAN -->
        <div class="login-banner">
            <div class="banner-header">
                <img src="assets/img/logo-kelurahan.png" alt="Logo Kelurahan Balai Gadang">
                <div class="banner-header-text">
                    <h3>KELURAHAN BALAI GADANG</h3>
                    <p>Kecamatan Koto Tangah<br>Kota Padang</p>
                </div>
            </div>

            <div class="banner-body">
                <div style="width: 40px; height: 3px; background: #00d2d3; margin-bottom: 15px;"></div>
                <h1>Registrasi Akun<br><span>Perangkat Kelurahan</span><br>Balai Gadang</h1>
                <p>Buat akun mandiri menggunakan email resmi Anda untuk mengakses sistem pengarsipan</p>
            </div>

            <div class="banner-footer">
                <div class="badge-info">
                    <i class="fa-solid fa-user-shield"></i>
                    <span>Privasi<br>Terjaga</span>
                </div>
                <div class="badge-info">
                    <i class="fa-solid fa-envelope-circle-check"></i>
                    <span>Email<br>Mandiri</span>
                </div>
                <div class="badge-info">
                    <i class="fa-solid fa-lock"></i>
                    <span>Sandi<br>Terenkripsi</span>
                </div>
            </div>
        </div>

        <!-- SISI KANAN: FORM REGISTRASI 2 KOLOM -->
        <div class="login-form-container">
            <div class="form-header">
                <img src="assets/img/logo-sibara.png" alt="Logo SIBARAT">
                <h2>Buat Akun Baru</h2>
                <p>Lengkapi data diri dan email resmi Anda</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="alert-success">
                    <i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <form action="register.php" method="POST" class="login-form">
                <div class="form-grid-reg">
                    <div class="form-group full-col">
                        <label>Nama Lengkap / Jabatan</label>
                        <input type="text" name="nama" placeholder="Contoh: Siti Rasma / Lurah Balai Gadang" required>
                    </div>

                    <div class="form-group">
                        <label>Email Resmi</label>
                        <input type="email" name="email" placeholder="nama@gmail.com" required>
                    </div>

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" placeholder="Buat username" required>
                    </div>

                    <div class="form-group full-col">
                        <label>Jabatan / Peran Akses</label>
                        <select name="role" required>
                            <option value="Admin">Lurah / Pimpinan (Admin Monitoring)</option>
                            <option value="Staff">Staff Kelurahan (Operator Arsip)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Kata Sandi</label>
                        <input type="password" name="password" placeholder="Buat sandi" required>
                    </div>

                    <div class="form-group">
                        <label>Konfirmasi Sandi</label>
                        <input type="password" name="konfirmasi_password" placeholder="Ulangi sandi" required>
                    </div>
                </div>

                <button type="submit" class="btn-login-submit">Daftar Akun</button>

                <div class="auth-link">
                    Sudah memiliki akun? <a href="index.php">Masuk di sini</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>