<?php
session_start();
require_once 'koneksi.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Cek apakah parameter ID tersedia di URL
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Query untuk menghapus data penduduk berdasarkan ID
    $query = "DELETE FROM penduduk WHERE id = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);
    
    if (mysqli_stmt_execute($stmt)) {
        echo "<script>
                alert('Data penduduk berhasil dihapus!');
                window.location.href = 'data-penduduk.php';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('Gagal menghapus data penduduk!');
                window.location.href = 'data-penduduk.php';
              </script>";
        exit();
    }
} else {
    header("Location: data-penduduk.php");
    exit();
}
?>