<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['file_excel'])) {
    $fileName = $_FILES['file_excel']['name'];
    $fileTmp  = $_FILES['file_excel']['tmp_name'];
    $ext      = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    // Validasi Ekstensi File (CSV atau Excel)
    if (!in_array($ext, ['csv', 'xlsx', 'xls'])) {
        echo "<script>alert('Format file tidak didukung! Harap unggah file .csv atau .xlsx'); window.location.href='data-penduduk.php';</script>";
        exit();
    }

    $berhasil = 0;
    $gagal    = 0;

    // Opsi 1: Pembacaan Berbasis File CSV (Sangat Ringan & Native Tanpa Library Tambahan)
    if (($handle = fopen($fileTmp, "r")) !== FALSE) {
        // Lewati baris pertama (Header/Judul Kolom)
        fgetcsv($handle, 1000, ",");

        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            // Pastikan baris tidak kosong
            if (count($data) >= 9) {
                $nik             = trim($data[0]);
                $nama            = trim($data[1]);
                $tempat_lahir    = trim($data[2]);
                $tanggal_lahir   = trim($data[3]); // Format YYYY-MM-DD
                $jenis_kelamin   = trim($data[4]); // Laki-laki / Perempuan
                $agama           = trim($data[5]);
                $pekerjaan       = trim($data[6]);
                $status_keluarga = trim($data[7]);
                $alamat          = trim($data[8]);

                // Cek NIK agar tidak duplikat
                $check = mysqli_query($koneksi, "SELECT nik FROM penduduk WHERE nik = '$nik'");
                if (mysqli_num_rows($check) == 0) {
                    $query = "INSERT INTO penduduk (nik, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, agama, pekerjaan, status_keluarga, alamat) 
                              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                    $stmt = mysqli_prepare($koneksi, $query);
                    mysqli_stmt_bind_param($stmt, "sssssssss", $nik, $nama, $tempat_lahir, $tanggal_lahir, $jenis_kelamin, $agama, $pekerjaan, $status_keluarga, $alamat);
                    
                    if (mysqli_stmt_execute($stmt)) {
                        $berhasil++;
                    } else {
                        $gagal++;
                    }
                } else {
                    $gagal++; // Abaikan jika NIK sudah ada
                }
            }
        }
        fclose($handle);
    }

    echo "<script>
            alert('Proses Import Selesai! Berhasil: $berhasil data. Gagal/Duplikat: $gagal data.');
            window.location.href='data-penduduk.php';
          </script>";
    exit();
} else {
    header("Location: data-penduduk.php");
    exit();
}
?>