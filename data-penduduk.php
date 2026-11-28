<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Menangani Filter Pencarian
$keyword   = $_GET['keyword'] ?? '';
$jk_filter  = $_GET['jk'] ?? '';
$pek_filter = $_GET['pekerjaan'] ?? '';

$where_clauses = [];

if (!empty($keyword)) {
    $escaped_kw = mysqli_real_escape_string($koneksi, $keyword);
    $where_clauses[] = "(nik LIKE '%$escaped_kw%' OR nama LIKE '%$escaped_kw%')";
}
if (!empty($jk_filter)) {
    $where_clauses[] = "jenis_kelamin = '" . mysqli_real_escape_string($koneksi, $jk_filter) . "'";
}
if (!empty($pek_filter)) {
    $where_clauses[] = "pekerjaan = '" . mysqli_real_escape_string($koneksi, $pek_filter) . "'";
}

$query = "SELECT * FROM penduduk";
if (count($where_clauses) > 0) {
    $query .= " WHERE " . implode(" AND ", $where_clauses);
}
$query .= " ORDER BY id DESC";

$result = mysqli_query($koneksi, $query);
$total_rows = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIBARA - Data Penduduk</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/data-penduduk.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .btn-group-action {
            display: flex;
            gap: 10px;
        }
        .btn-import {
            background-color: #27ae60;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.2s;
        }
        .btn-import:hover {
            background-color: #219150;
        }
        .excel-note-box {
            background-color: #f8f9fa;
            border-left: 4px solid #27ae60;
            padding: 12px 15px;
            border-radius: 4px;
            margin-bottom: 15px;
            text-align: left;
            font-size: 12px;
            color: #333;
        }
        .excel-note-box h4 {
            margin: 0 0 6px 0;
            color: #27ae60;
            font-size: 13px;
        }
        .excel-note-box ul {
            margin: 0;
            padding-left: 18px;
        }
        .excel-note-box ul li {
            margin-bottom: 3px;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <img src="assets/img/logo-sibara.png" alt="Logo SIBARA" class="sidebar-logo">
                <h2>SIBARAT</h2>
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
                    <h1>Data Penduduk</h1>
                    <p>Kelola data penduduk untuk pelayanan surat</p>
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

            <div class="btn-add-container" style="justify-content: space-between; display: flex;">
                <button type="button" class="btn-import" onclick="bukaModalImport()"><i class="fa-solid fa-file-excel"></i> Import File Excel</button>
                <a href="tambah-penduduk.php" class="btn-add"><i class="fa-solid fa-plus"></i> Tambah Data Penduduk</a>
            </div>

            <section class="content-card">
                <div class="card-title">
                    <h3><i class="fa-solid fa-users"></i> Daftar Data Penduduk</h3>
                </div>

                <form method="GET" action="data-penduduk.php" class="filter-container">
                    <div class="filter-group">
                        <label>Cari NIK/Nama</label>
                        <div class="filter-input-wrapper">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" name="keyword" value="<?= htmlspecialchars($keyword); ?>" placeholder="Cari penduduk" onchange="this.form.submit()">
                        </div>
                    </div>
                    <div class="filter-group">
                        <label>Jenis Kelamin</label>
                        <select name="jk" onchange="this.form.submit()">
                            <option value="">Semua</option>
                            <option value="Laki-laki" <?= $jk_filter == 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                            <option value="Perempuan" <?= $jk_filter == 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Pekerjaan</label>
                        <select name="pekerjaan" onchange="this.form.submit()">
                            <option value="">Semua</option>
                            <option value="Petani" <?= $pek_filter == 'Petani' ? 'selected' : ''; ?>>Petani</option>
                            <option value="IRT" <?= $pek_filter == 'IRT' ? 'selected' : ''; ?>>IRT</option>
                            <option value="Pelajar" <?= $pek_filter == 'Pelajar' ? 'selected' : ''; ?>>Pelajar</option>
                            <option value="Karyawan" <?= $pek_filter == 'Karyawan' ? 'selected' : ''; ?>>Karyawan</option>
                        </select>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIK</th>
                                <th>Nama Penduduk</th>
                                <th>Alamat</th>
                                <th>Jenis Kelamin</th>
                                <th>Pekerjaan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($total_rows > 0): ?>
                                <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?= $no++; ?>.</td>
                                    <td class="font-bold"><?= htmlspecialchars($row['nik']); ?></td>
                                    <td class="font-bold"><?= htmlspecialchars($row['nama']); ?></td>
                                    <td><?= htmlspecialchars($row['alamat']); ?></td>
                                    <td class="text-center">
                                        <?php if ($row['jenis_kelamin'] == 'Laki-laki'): ?>
                                            <div class="gender-icon male"><i class="fa-solid fa-user"></i></div>
                                        <?php else: ?>
                                            <div class="gender-icon female"><i class="fa-solid fa-user-nurse"></i></div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="font-bold"><?= htmlspecialchars($row['pekerjaan']); ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="javascript:void(0)" class="btn-action btn-view" title="Detail" 
                                               onclick="bukaDetail(
                                                   '<?= htmlspecialchars($row['nik'], ENT_QUOTES); ?>',
                                                   '<?= htmlspecialchars($row['nama'], ENT_QUOTES); ?>',
                                                   '<?= htmlspecialchars($row['tempat_lahir'] ?? '-', ENT_QUOTES); ?>',
                                                   '<?= htmlspecialchars($row['tanggal_lahir'] ?? '-', ENT_QUOTES); ?>',
                                                   '<?= htmlspecialchars($row['jenis_kelamin'], ENT_QUOTES); ?>',
                                                   '<?= htmlspecialchars($row['agama'] ?? '-', ENT_QUOTES); ?>',
                                                   '<?= htmlspecialchars($row['pekerjaan'], ENT_QUOTES); ?>',
                                                   '<?= htmlspecialchars($row['status_keluarga'] ?? '-', ENT_QUOTES); ?>',
                                                   '<?= htmlspecialchars($row['alamat'], ENT_QUOTES); ?>'
                                               )"><i class="fa-solid fa-magnifying-glass-plus"></i></a>
                                            <a href="edit-penduduk.php?id=<?= $row['id']; ?>" class="btn-action btn-edit" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                                            <a href="javascript:void(0)" class="btn-action btn-delete" title="Hapus" onclick="konfirmasiHapus(<?= $row['id']; ?>)"><i class="fa-solid fa-trash-can"></i></a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align:center; padding: 20px; color: #777;">Tidak ada data penduduk yang ditemukan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="table-pagination-footer">
                    <span class="info-text">Menampilkan <?= $total_rows; ?> data</span>
                    <div class="pagination">
                        <a href="#"><i class="fa-solid fa-angles-left"></i></a>
                        <a href="#" class="active">1</a>
                        <a href="#"><i class="fa-solid fa-angles-right"></i></a>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- MODAL IMPORT EXCEL (FITUR REVISI DOSEN) -->
    <div id="modalImport" class="modal-overlay">
        <div class="modal-box modal-detail-box" style="max-width: 500px;">
            <div class="modal-detail-header">
                <h3><i class="fa-solid fa-file-excel" style="color: #27ae60;"></i> Import Data Penduduk dari Excel</h3>
                <span class="close-modal" onclick="tutupModalImport()">&times;</span>
            </div>
            
            <form action="import-penduduk.php" method="POST" enctype="multipart/form-data">
                <div class="modal-detail-body">
                    
                    <!-- CATATAN / PETUNJUK FORMAT EXCEL -->
                    <div class="excel-note-box">
                        <h4><i class="fa-solid fa-circle-info"></i> Petunjuk & Catatan Atribut File:</h4>
                        <ul>
                            <li><strong>Urutan Kolom Excel (9 Atribut):</strong><br>
                                <code>NIK</code> | <code>Nama</code> | <code>Tempat Lahir</code> | <code>Tanggal Lahir</code> | <code>Jenis Kelamin</code> | <code>Agama</code> | <code>Pekerjaan</code> | <code>Status Keluarga</code> | <code>Alamat Lengkap</code>
                            </li>
                            <li><strong>Format Tanggal Lahir:</strong> <code>YYYY-MM-DD</code> (contoh: 1995-08-20).</li>
                            <li><strong>Jenis Kelamin:</strong> Harus diisi <code>Laki-laki</code> atau <code>Perempuan</code>.</li>
                            <li>Format file disarankan bertipe <strong>.CSV</strong> atau <strong>.XLSX</strong>.</li>
                        </ul>
                    </div>

                    <div style="margin-top: 15px;">
                        <label style="font-weight: bold; font-size: 13px; display: block; margin-bottom: 5px;">Pilih File Excel / CSV:</label>
                        <input type="file" name="file_excel" accept=".csv, .xlsx, .xls" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                    </div>
                </div>
                
                <div class="modal-detail-footer" style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px;">
                    <a href="download-template.php" class="btn-download-file"><i class="fa-solid fa-download"></i> Unduh Template (.CSV)</a>
                    <div>
                        <button type="button" class="btn-modal-tidak" onclick="tutupModalImport()">Batal</button>
                        <button type="submit" class="btn-modal-ya" style="background-color: #27ae60;">Upload & Import</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL DETAIL PENDUDUK -->
    <div id="modalDetail" class="modal-overlay">
        <div class="modal-box modal-detail-box">
            <div class="modal-detail-header">
                <h3><i class="fa-solid fa-id-card"></i> Detail Data Penduduk</h3>
                <span class="close-modal" onclick="tutupDetail()">&times;</span>
            </div>
            <div class="modal-detail-body">
                <table class="table-detail">
                    <tr><th>NIK</th><td id="d_nik">: -</td></tr>
                    <tr><th>Nama Lengkap</th><td id="d_nama">: -</td></tr>
                    <tr><th>Tempat/Tgl Lahir</th><td id="d_ttl">: -</td></tr>
                    <tr><th>Jenis Kelamin</th><td id="d_jk">: -</td></tr>
                    <tr><th>Agama</th><td id="d_agama">: -</td></tr>
                    <tr><th>Pekerjaan</th><td id="d_pekerjaan">: -</td></tr>
                    <tr><th>Status Keluarga</th><td id="d_status">: -</td></tr>
                    <tr><th>Alamat</th><td id="d_alamat">: -</td></tr>
                </table>
            </div>
            <div class="modal-detail-footer">
                <button type="button" class="btn-modal-tidak" onclick="tutupDetail()">Tutup</button>
            </div>
        </div>
    </div>

    <!-- MODAL HAPUS DATA -->
    <div id="modalHapus" class="modal-overlay">
        <div class="modal-box">
            <h3>Yakin Hapus Data ?</h3>
            <div class="modal-buttons">
                <a id="btnYaHapus" href="#" class="btn-modal-ya">Ya</a>
                <button type="button" class="btn-modal-tidak" onclick="tutupModalHapus()">Tidak</button>
            </div>
        </div>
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
        function bukaModalImport() {
            document.getElementById('modalImport').style.display = 'flex';
        }

        function tutupModalImport() {
            document.getElementById('modalImport').style.display = 'none';
        }

        function konfirmasiHapus(id) {
            document.getElementById('btnYaHapus').href = 'hapus-penduduk.php?id=' + id;
            document.getElementById('modalHapus').style.display = 'flex';
        }

        function tutupModalHapus() {
            document.getElementById('modalHapus').style.display = 'none';
        }

        function konfirmasiLogout() {
            document.getElementById('modalLogout').style.display = 'flex';
        }

        function tutupModalLogout() {
            document.getElementById('modalLogout').style.display = 'none';
        }

        function bukaDetail(nik, nama, tempat, tgl, jk, agama, pekerjaan, status, alamat) {
            document.getElementById('d_nik').innerText = ": " + nik;
            document.getElementById('d_nama').innerText = ": " + nama;
            document.getElementById('d_ttl').innerText = ": " + tempat + ", " + tgl;
            document.getElementById('d_jk').innerText = ": " + jk;
            document.getElementById('d_agama').innerText = ": " + agama;
            document.getElementById('d_pekerjaan').innerText = ": " + pekerjaan;
            document.getElementById('d_status').innerText = ": " + status;
            document.getElementById('d_alamat').innerText = ": " + alamat;
            document.getElementById('modalDetail').style.display = 'flex';
        }

        function tutupDetail() {
            document.getElementById('modalDetail').style.display = 'none';
        }
    </script>
</body>
</html>