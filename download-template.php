<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Set Header Download CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=template_import_penduduk.csv');

// Buka output stream
$output = fopen('php://output', 'w');

// Tulis Baris 1: Header/Judul Kolom Sesuai Atribut Data Penduduk
fputcsv($output, array('NIK', 'Nama', 'Tempat Lahir', 'Tanggal Lahir', 'Jenis Kelamin', 'Agama', 'Pekerjaan', 'Status Keluarga', 'Alamat Lengkap'));

// Tulis Baris 2 & 3: Contoh Data Pengisian
fputcsv($output, array('1371012345670001', 'Budi Santoso', 'Padang', '1995-08-17', 'Laki-laki', 'Islam', 'Karyawan', 'Kepala Keluarga', 'Jl. Raya Balai Gadang No. 12 RT 01/RW 02'));
fputcsv($output, array('1371012345670002', 'Siti Rahma', 'Padang', '1998-05-12', 'Perempuan', 'Islam', 'IRT', 'Istri', 'Jl. Raya Balai Gadang No. 12 RT 01/RW 02'));

fclose($output);
exit();
?>