<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "sibara_db";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}

/**
 * FUNGSI OTOMATIS CATAT AKTIVITAS STAFF
 * Panggil fungsi ini setiap kali Staff menambah, mengedit, atau mengunggah surat
 */
function catatAktivitas($koneksi, $user_id, $nama_user, $aksi, $detail, $tipe = 'tambah') {
    $icon       = 'fa-file-lines';
    $bg_color   = '#ebf5fb';
    $icon_color = '#2980b9';

    if ($tipe === 'edit') {
        $icon       = 'fa-pen-to-square';
        $bg_color   = '#fef9e7';
        $icon_color = '#f39c12';
    } elseif ($tipe === 'keluar') {
        $icon       = 'fa-upload';
        $bg_color   = '#e8f8f5';
        $icon_color = '#1abc9c';
    } elseif ($tipe === 'upload') {
        $icon       = 'fa-file-arrow-up';
        $bg_color   = '#fef9e7';
        $icon_color = '#f1c40f';
    }

    $query = "INSERT INTO log_aktivitas (user_id, nama_user, aksi, detail, icon, bg_color, icon_color) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt  = mysqli_prepare($koneksi, $query);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "issssss", $user_id, $nama_user, $aksi, $detail, $icon, $bg_color, $icon_color);
        mysqli_stmt_execute($stmt);
    }
}
?>