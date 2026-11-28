<?php
session_start();
require_once 'koneksi.php';

// Jika pengguna sudah login, langsung alihkan ke dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login_id = trim($_POST['username']); // Bisa diisi Email ATAU Username
    $password = trim($_POST['password']);

    if (!empty($login_id) && !empty($password)) {
        // Query untuk mencari user berdasarkan username ATAU email
        $query = "SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1";
        $stmt  = mysqli_prepare($koneksi, $query);
        mysqli_stmt_bind_param($stmt, "ss", $login_id, $login_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($user = mysqli_fetch_assoc($result)) {
            // Verifikasi Password (mendukung plain text, password_verify, dan md5)
            if ($password === $user['password'] || password_verify($password, $user['password']) || md5($password) === $user['password']) {
                
                // Simpan data login ke session
                $_SESSION['user_id']  = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email']    = $user['email'] ?? '';
                $_SESSION['nama']     = $user['nama'] ?? $user['username'];
                $_SESSION['role']     = $user['role']; // Peran (Admin/Staff) otomatis terdeteksi dari database

                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Kata sandi yang Anda masukkan salah!";
            }
        } else {
            $error = "Email atau Username tidak ditemukan!";
        }
    } else {
        $error = "Harap isi email/username dan kata sandi!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIBARAT - Login</title>
    <!-- Pemanggilan File CSS Terpisah dengan Anti-Cache -->
    <link rel="stylesheet" href="assets/css/login.css?v=1.2">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="login-body">

    <div class="login-card">
        <!-- SISI KIRI: BANNER INFORMASI & LOGO KELURAHAN -->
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
                <h1>Sistem Informasi<br><span>Pengelolaan Arsip Surat</span><br>Kantor Lurah Balai Gadang</h1>
                <p>Pengelolaan arsip surat yang lebih tertib, aman, dan mudah diakses</p>
            </div>

            <div class="banner-footer">
                <div class="badge-info">
                    <i class="fa-solid fa-file-invoice"></i>
                    <span>Arsip<br>Terstruktur</span>
                </div>
                <div class="badge-info">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Akses<br>Terenkripsi</span>
                </div>
                <div class="badge-info">
                    <i class="fa-solid fa-users-gear"></i>
                    <span>Mendukung<br>Pelayanan Publik</span>
                </div>
            </div>
        </div>

        <!-- SISI KANAN: FORM LOGIN SIBARAT -->
        <div class="login-form-container">
            <div class="form-header">
                <img src="assets/img/logo-sibara.png" alt="Logo SIBARAT">
                <h2>SIBARAT</h2>
                <h4>Sistem Informasi Kelurahan Balai Gadang Arsip Dan Surat</h4>
                <p>Silahkan login Untuk Menggunakan Sistem</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form action="index.php" method="POST" class="login-form">
                <div class="form-group">
                    <label>Email atau Username</label>
                    <div class="input-wrapper">
                        <input type="text" name="username" value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" placeholder="Masukkan email atau username" required autofocus>
                    </div>
                </div>

                <div class="form-group">
                    <label>Kata Sandi</label>
                    <div class="input-wrapper">
                        <input type="password" name="password" id="passInput" placeholder="Masukkan Kata Sandi" required>
                        <i class="fa-regular fa-eye toggle-password" onclick="togglePass()"></i>
                    </div>
                </div>

                <button type="submit" class="btn-login-submit">Masuk</button>

                <!-- Tautan Pendaftaran Mandiri untuk Pihak Kelurahan -->
                <div style="text-align: center; margin-top: 15px; font-size: 13px; color: #475569;">
                    Belum punya akun kelurahan? 
                    <a href="register.php" style="color: #0d3b66; font-weight: 700; text-decoration: none;">Daftar Akun Mandiri</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function togglePass() {
            const passInput = document.getElementById('passInput');
            const icon = document.querySelector('.toggle-password');
            if (passInput.type === 'password') {
                passInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>

</body>
</html>