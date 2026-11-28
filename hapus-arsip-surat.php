<?php
session_start();
require_once 'koneksi.php';

// Validasi Keamanan Login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Ambil info data & berkas sebelum dihapus
    $q_get = mysqli_query($koneksi, "SELECT * FROM arsip_surat WHERE id = $id");
    $data  = mysqli_fetch_assoc($q_get);

    if ($data) {
        $perihal_surat = $data['perihal'] ?? $data['no_surat'];
        $file_surat    = $data['file_surat'];

        // Hapus file fisik dari folder uploads jika ada
        if (!empty($file_surat) && file_exists("assets/uploads/" . $file_surat)) {
            unlink("assets/uploads/" . $file_surat);
        }

        // Hapus data dari database
        $q_delete = mysqli_query($koneksi, "DELETE FROM arsip_surat WHERE id = $id");

        if ($q_delete) {
            // Catat log aktivitas penghapusan
            catatAktivitas($koneksi, $_SESSION['user_id'], $_SESSION['nama'], 'Staff menghapus data arsip', $perihal_surat, 'edit');

            header("Location: arsip-surat.php?status=hapus_sukses");
            exit();
        }
    }
}

header("Location: arsip-surat.php");
exit();
?>