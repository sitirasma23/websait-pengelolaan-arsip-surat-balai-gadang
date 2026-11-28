<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$jenis_arsip_filter = $_GET['jenis_arsip'] ?? 'Semua';
$jenis_surat_filter = $_GET['jenis_surat'] ?? 'Semua';
$tahun_filter       = $_GET['tahun'] ?? 'Semua';
$tanggal_filter     = $_GET['tanggal'] ?? '';

$where_clauses = [];

if (!empty($jenis_arsip_filter) && $jenis_arsip_filter != 'Semua') {
    $where_clauses[] = "jenis_arsip = '" . mysqli_real_escape_string($koneksi, $jenis_arsip_filter) . "'";
}
if (!empty($jenis_surat_filter) && $jenis_surat_filter != 'Semua') {
    $where_clauses[] = "jenis_surat = '" . mysqli_real_escape_string($koneksi, $jenis_surat_filter) . "'";
}
if (!empty($tahun_filter) && $tahun_filter != 'Semua') {
    $where_clauses[] = "YEAR(tanggal_surat) = '" . mysqli_real_escape_string($koneksi, $tahun_filter) . "'";
}
if (!empty($tanggal_filter)) {
    $where_clauses[] = "tanggal_surat = '" . mysqli_real_escape_string($koneksi, $tanggal_filter) . "'";
}

$query = "SELECT * FROM arsip_surat";
if (count($where_clauses) > 0) {
    $query .= " WHERE " . implode(" AND ", $where_clauses);
}
$query .= " ORDER BY id DESC";

$result = mysqli_query($koneksi, $query);

// Set Header Http untuk Download Excel
header("Content-Type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Arsip_Surat_" . date('Y-m-d') . ".xls");
?>

<h2>LAPORAN REKAPAN ARSIP SURAT KANTOR LURAH BALAI GADANG</h2>
<table border="1">
    <thead>
        <tr style="background-color: #0e2b48; color: white;">
            <th>No</th>
            <th>No Surat</th>
            <th>Jenis Arsip</th>
            <th>Jenis Surat</th>
            <th>Nama Pemohon</th>
            <th>Tanggal Surat</th>
            <th>Tahun</th>
            <th>Perihal</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $row['no_surat']; ?></td>
                <td><?= $row['jenis_arsip']; ?></td>
                <td><?= $row['jenis_surat']; ?></td>
                <td><?= $row['nama_pemohon']; ?></td>
                <td><?= date('d-m-Y', strtotime($row['tanggal_surat'])); ?></td>
                <td><?= $row['tahun'] ?? '-'; ?></td>
                <td><?= $row['perihal'] ?? '-'; ?></td>
                <td><?= $row['keterangan'] ?? '-'; ?></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="9">Tidak ada data ditemukan.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>