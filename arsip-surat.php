<?php
session_start();
require_once 'koneksi.php';

// Validasi Keamanan Login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Menangani Filter & Kata Kunci Pencarian Topbar
$jenis_arsip_filter = $_GET['jenis_arsip'] ?? 'Semua';
$jenis_surat_filter = $_GET['jenis_surat'] ?? 'Semua';
$tahun_filter       = $_GET['tahun'] ?? 'Semua';
$tanggal_filter     = $_GET['tanggal'] ?? '';
$keyword            = trim($_GET['keyword'] ?? '');

$where_clauses = ["1=1"];

// Filter Kata Kunci Pencarian dari Topbar (No Surat / Nama Pemohon / Perihal)
if (!empty($keyword)) {
    $keyword_escaped = mysqli_real_escape_string($koneksi, $keyword);
    $where_clauses[] = "(no_surat LIKE '%$keyword_escaped%' OR nama_pemohon LIKE '%$keyword_escaped%' OR perihal LIKE '%$keyword_escaped%')";
}

if (!empty($jenis_arsip_filter) && $jenis_arsip_filter != 'Semua') {
    $ja_escaped = mysqli_real_escape_string($koneksi, $jenis_arsip_filter);
    $where_clauses[] = "jenis_arsip = '$ja_escaped'";
}

if (!empty($jenis_surat_filter) && $jenis_surat_filter != 'Semua') {
    $js_escaped = mysqli_real_escape_string($koneksi, $jenis_surat_filter);
    $where_clauses[] = "jenis_surat = '$js_escaped'";
}

if (!empty($tahun_filter) && $tahun_filter != 'Semua') {
    $th_escaped = mysqli_real_escape_string($koneksi, $tahun_filter);
    $where_clauses[] = "(YEAR(tanggal_surat) = '$th_escaped' OR tahun = '$th_escaped')";
}

if (!empty($tanggal_filter)) {
    $tgl_escaped = mysqli_real_escape_string($koneksi, $tanggal_filter);
    $where_clauses[] = "tanggal_surat = '$tgl_escaped'";
}

$where_sql = implode(' AND ', $where_clauses);
$query     = "SELECT * FROM arsip_surat WHERE $where_sql ORDER BY id DESC";
$result    = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIBARAT - Arsip Surat</title>
    <link rel="stylesheet" href="assets/css/dashboard.css?v=1.1">
    <link rel="stylesheet" href="assets/css/arsip-surat.css?v=1.1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .search-box {
            position: relative;
            display: flex;
            align-items: center;
        }
        .btn-clear-search {
            color: #777;
            cursor: pointer;
            font-size: 14px;
            margin-left: -25px;
            z-index: 10;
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
                    <li><a href="data-penduduk.php"><i class="fa-solid fa-users"></i> Data Penduduk</a></li>
                    <li class="active"><a href="arsip-surat.php"><i class="fa-solid fa-folder-open"></i> Arsip Surat</a></li>
                    <li><a href="laporan-administrasi.php"><i class="fa-solid fa-file-lines"></i> Laporan Administrasi</a></li>
                    <li><a href="javascript:void(0)" onclick="konfirmasiLogout()"><i class="fa-solid fa-door-open"></i> Logout</a></li>
                </ul>
            </nav>
        </aside>

        <!-- KONTEN UTAMA -->
        <main class="main-content">
            <header class="topbar">
                <div class="header-title">
                    <h1>Arsip Surat</h1>
                    <p>Kelola arsip surat digital</p>
                </div>
                <div class="topbar-right">
                    <!-- FORM PENCARIAN TOPBAR UTAMA -->
                    <form method="GET" action="arsip-surat.php" class="search-box" id="topSearchForm">
                        <i class="fa-solid fa-magnifying-glass" onclick="document.getElementById('topSearchForm').submit();" style="cursor: pointer;"></i>
                        <input type="text" name="keyword" id="topSearchInput" value="<?= htmlspecialchars($keyword); ?>" placeholder="Cari No Surat / Nama..." onkeypress="if(event.key === 'Enter') document.getElementById('topSearchForm').submit();">
                        <?php if(!empty($keyword)): ?>
                            <i class="fa-solid fa-xmark btn-clear-search" onclick="window.location.href='arsip-surat.php';"></i>
                        <?php endif; ?>
                    </form>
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

            <div class="btn-add-container">
                <a href="tambah-arsip-surat.php" class="btn-add"><i class="fa-solid fa-plus"></i> Tambah Arsip Surat</a>
            </div>

            <section class="content-card">
                <div class="card-title">
                    <h3><i class="fa-solid fa-folder-open"></i> Daftar Arsip Surat</h3>
                </div>

                <!-- FORM FILTER UTAMA -->
                <form method="GET" action="arsip-surat.php" class="filter-wrapper">
                    <?php if(!empty($keyword)): ?>
                        <input type="hidden" name="keyword" value="<?= htmlspecialchars($keyword); ?>">
                    <?php endif; ?>

                    <div class="filter-controls">
                        <div class="filter-item">
                            <label>Jenis Arsip</label>
                            <select name="jenis_arsip">
                                <option value="Semua">Semua</option>
                                <option value="Buku Umum" <?= $jenis_arsip_filter == 'Buku Umum' ? 'selected' : ''; ?>>Buku Umum</option>
                                <option value="Domisili" <?= $jenis_arsip_filter == 'Domisili' ? 'selected' : ''; ?>>Domisili</option>
                                <option value="Surat Masuk" <?= $jenis_arsip_filter == 'Surat Masuk' ? 'selected' : ''; ?>>Surat Masuk</option>
                                <option value="Surat Keluar" <?= $jenis_arsip_filter == 'Surat Keluar' ? 'selected' : ''; ?>>Surat Keluar</option>
                            </select>
                        </div>

                        <div class="filter-item">
                            <label>Jenis Surat</label>
                            <select name="jenis_surat">
                                <option value="Semua">Semua</option>
                                <option value="Beda Nama" <?= $jenis_surat_filter == 'Beda Nama' ? 'selected' : ''; ?>>Beda Nama</option>
                                <option value="Ket. Domisili" <?= $jenis_surat_filter == 'Ket. Domisili' ? 'selected' : ''; ?>>Ket. Domisili</option>
                                <option value="Permohonan Data Penduduk" <?= $jenis_surat_filter == 'Permohonan Data Penduduk' ? 'selected' : ''; ?>>Permohonan Data Penduduk</option>
                                <option value="Surat Tanah" <?= $jenis_surat_filter == 'Surat Tanah' ? 'selected' : ''; ?>>Surat Tanah</option>
                                <option value="Surat Kepemilikan / Keterangan Tanah" <?= $jenis_surat_filter == 'Surat Kepemilikan / Keterangan Tanah' ? 'selected' : ''; ?>>Surat Kepemilikan / Keterangan Tanah</option>
                                <option value="KRK" <?= $jenis_surat_filter == 'KRK' ? 'selected' : ''; ?>>KRK</option>
                                <option value="Surat Ahli Waris" <?= $jenis_surat_filter == 'Surat Ahli Waris' ? 'selected' : ''; ?>>Surat Ahli Waris</option>
                                <option value="Surat Keterangan Waris Tanah" <?= $jenis_surat_filter == 'Surat Keterangan Waris Tanah' ? 'selected' : ''; ?>>Surat Keterangan Waris Tanah</option>
                                <option value="Surat Kepemilikan Tanah" <?= $jenis_surat_filter == 'Surat Kepemilikan Tanah' ? 'selected' : ''; ?>>Surat Kepemilikan Tanah</option>
                            </select>
                        </div>

                        <div class="filter-item">
                            <label>Tahun</label>
                            <select name="tahun">
                                <option value="Semua">Semua</option>
                                <option value="2026" <?= $tahun_filter == '2026' ? 'selected' : ''; ?>>2026</option>
                                <option value="2025" <?= $tahun_filter == '2025' ? 'selected' : ''; ?>>2025</option>
                                <option value="2024" <?= $tahun_filter == '2024' ? 'selected' : ''; ?>>2024</option>
                            </select>
                        </div>

                        <div class="filter-item">
                            <label>Tanggal</label>
                            <input type="date" name="tanggal" value="<?= htmlspecialchars($tanggal_filter); ?>">
                        </div>

                        <div class="filter-buttons">
                            <button type="submit" class="btn-search"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
                            <a href="arsip-surat.php" class="btn-reset">Reset</a>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No Surat</th>
                                <th>Jenis Arsip</th>
                                <th>Jenis Surat</th>
                                <th>Nama Pemohon</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                                <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): 
                                    $tgl_tampil = (!empty($row['tanggal_surat']) && $row['tanggal_surat'] != '0000-00-00') ? date('d M Y', strtotime($row['tanggal_surat'])) : '-';
                                ?>
                                <tr>
                                    <td><?= $no++; ?>.</td>
                                    <td class="font-bold"><?= htmlspecialchars($row['no_surat'] ?? '-'); ?></td>
                                    <td><?= htmlspecialchars($row['jenis_arsip'] ?? '-'); ?></td>
                                    <td><?= htmlspecialchars($row['jenis_surat'] ?? '-'); ?></td>
                                    <td class="font-bold"><?= htmlspecialchars($row['nama_pemohon'] ?? '-'); ?></td>
                                    <td><?= $tgl_tampil; ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <!-- Tombol Detail -->
                                            <a href="javascript:void(0)" class="btn-action btn-view" title="Detail" 
                                               onclick="bukaDetail(
                                                   '<?= htmlspecialchars($row['no_surat'] ?? '-', ENT_QUOTES); ?>',
                                                   '<?= htmlspecialchars($row['nama_pemohon'] ?? '-', ENT_QUOTES); ?>',
                                                   '<?= htmlspecialchars($row['jenis_surat'] ?? '-', ENT_QUOTES); ?>',
                                                   '<?= htmlspecialchars($row['jenis_arsip'] ?? '-', ENT_QUOTES); ?>',
                                                   '<?= $tgl_tampil; ?>',
                                                   '<?= htmlspecialchars($row['tahun'] ?? '-', ENT_QUOTES); ?>',
                                                   '<?= htmlspecialchars($row['perihal'] ?? '-', ENT_QUOTES); ?>',
                                                   '<?= htmlspecialchars($row['keterangan'] ?? '-', ENT_QUOTES); ?>',
                                                   '<?= htmlspecialchars($row['file_surat'] ?? '', ENT_QUOTES); ?>'
                                               )"><i class="fa-solid fa-magnifying-glass-plus"></i></a>
                                            
                                            <!-- Tombol Edit -->
                                            <a href="edit-arsip-surat.php?id=<?= $row['id']; ?>" class="btn-action btn-edit" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                                            
                                            <!-- Tombol Hapus -->
                                            <a href="javascript:void(0)" class="btn-action btn-delete" title="Hapus" onclick="konfirmasiHapus(<?= $row['id']; ?>)"><i class="fa-solid fa-trash-can"></i></a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center empty-state">Tidak ada data arsip surat yang ditemukan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="table-pagination-footer">
                    <div></div>
                    <div class="pagination">
                        <a href="#"><i class="fa-solid fa-angles-left"></i></a>
                        <a href="#" class="active">1</a>
                        <a href="#"><i class="fa-solid fa-angles-right"></i></a>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- MODAL POPUP DETAIL ARSIP -->
    <div id="modalDetail" class="modal-overlay">
        <div class="modal-box modal-detail-box">
            <div class="modal-detail-header">
                <h3><i class="fa-solid fa-file-lines"></i> Detail Arsip Surat</h3>
                <span class="close-modal" onclick="tutupDetail()">&times;</span>
            </div>
            <div class="modal-detail-body">
                <table class="table-detail">
                    <tr><th>No Surat</th><td id="d_no_surat">: -</td></tr>
                    <tr><th>Nama Pemohon</th><td id="d_nama_pemohon">: -</td></tr>
                    <tr><th>Jenis Surat</th><td id="d_jenis_surat">: -</td></tr>
                    <tr><th>Jenis Arsip</th><td id="d_jenis_arsip">: -</td></tr>
                    <tr><th>Tanggal Surat</th><td id="d_tanggal">: -</td></tr>
                    <tr><th>Tahun</th><td id="d_tahun">: -</td></tr>
                    <tr><th>Perihal</th><td id="d_perihal">: -</td></tr>
                    <tr><th>Keterangan</th><td id="d_keterangan">: -</td></tr>
                    <tr><th>Berkas File</th><td id="d_file">: Tidak ada file</td></tr>
                </table>
            </div>
            <div class="modal-detail-footer">
                <button type="button" class="btn-modal-tidak" onclick="tutupDetail()">Tutup</button>
            </div>
        </div>
    </div>

    <!-- MODAL POPUP KONFIRMASI HAPUS -->
    <div id="modalHapus" class="modal-overlay">
        <div class="modal-box">
            <h3>Yakin Hapus Data ?</h3>
            <div class="modal-buttons">
                <a id="btnYaHapus" href="#" class="btn-modal-ya">Ya</a>
                <button type="button" class="btn-modal-tidak" onclick="tutupModal()">Tidak</button>
            </div>
        </div>
    </div>

    <!-- MODAL POPUP KONFIRMASI LOGOUT -->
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
        function konfirmasiHapus(id) {
            document.getElementById('btnYaHapus').href = 'hapus-arsip-surat.php?id=' + id;
            document.getElementById('modalHapus').style.display = 'flex';
        }

        function tutupModal() {
            document.getElementById('modalHapus').style.display = 'none';
        }

        function konfirmasiLogout() {
            document.getElementById('modalLogout').style.display = 'flex';
        }

        function tutupModalLogout() {
            document.getElementById('modalLogout').style.display = 'none';
        }

        function bukaDetail(no_surat, nama, j_surat, j_arsip, tgl, tahun, perihal, ket, file) {
            document.getElementById('d_no_surat').innerText = ": " + no_surat;
            document.getElementById('d_nama_pemohon').innerText = ": " + nama;
            document.getElementById('d_jenis_surat').innerText = ": " + j_surat;
            document.getElementById('d_jenis_arsip').innerText = ": " + j_arsip;
            document.getElementById('d_tanggal').innerText = ": " + tgl;
            document.getElementById('d_tahun').innerText = ": " + tahun;
            document.getElementById('d_perihal').innerText = ": " + perihal;
            document.getElementById('d_keterangan').innerText = ": " + ket;
            
            if(file && file !== '' && file !== 'null') {
                document.getElementById('d_file').innerHTML = ': <a href="assets/uploads/' + file + '" target="_blank" class="btn-download-file"><i class="fa-solid fa-download"></i> Unduh / Lihat File</a>';
            } else {
                document.getElementById('d_file').innerText = ": Tidak ada berkas terunggah";
            }

            document.getElementById('modalDetail').style.display = 'flex';
        }

        function tutupDetail() {
            document.getElementById('modalDetail').style.display = 'none';
        }
    </script>
</body>
</html>