<?php
session_start();
require_once 'koneksi.php';

// Validasi Keamanan Login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$nama_user = $_SESSION['nama'] ?? 'Admin';
$role      = $_SESSION['role'] ?? 'Staff';

// Menangkap Filter & Kata Kunci Pencarian
$jenis_arsip = $_GET['jenis_arsip'] ?? 'Semua';
$jenis_surat = $_GET['jenis_surat'] ?? 'Semua';
$tahun       = $_GET['tahun'] ?? 'Semua';
$tanggal     = $_GET['tanggal'] ?? '';
$keyword     = trim($_GET['keyword'] ?? '');

$where_clauses = ["1=1"];

if (!empty($keyword)) {
    $keyword_escaped = mysqli_real_escape_string($koneksi, $keyword);
    $where_clauses[] = "(no_surat LIKE '%$keyword_escaped%' OR nama_pemohon LIKE '%$keyword_escaped%' OR perihal LIKE '%$keyword_escaped%')";
}

if ($jenis_arsip !== 'Semua' && !empty($jenis_arsip)) {
    $ja_escaped = mysqli_real_escape_string($koneksi, $jenis_arsip);
    $where_clauses[] = "jenis_arsip = '$ja_escaped'";
}

if ($jenis_surat !== 'Semua' && !empty($jenis_surat)) {
    $js_escaped = mysqli_real_escape_string($koneksi, $jenis_surat);
    $where_clauses[] = "jenis_surat = '$js_escaped'";
}

if ($tahun !== 'Semua' && !empty($tahun)) {
    $th_escaped = mysqli_real_escape_string($koneksi, $tahun);
    $where_clauses[] = "(YEAR(tanggal_surat) = '$th_escaped' OR tahun = '$th_escaped')";
}

if (!empty($tanggal)) {
    $tgl_escaped = mysqli_real_escape_string($koneksi, $tanggal);
    $where_clauses[] = "tanggal_surat = '$tgl_escaped'";
}

$where_sql = implode(' AND ', $where_clauses);

// AMBIL DATA DARI TABEL ARSIP_SURAT SAMA SEPERTI STAFF
$query = "SELECT * FROM arsip_surat WHERE $where_sql ORDER BY id DESC";
$result = mysqli_query($koneksi, $query);
$total_data = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIBARAT - Monitoring Arsip Surat</title>
    <link rel="stylesheet" href="assets/css/monitoring.css?v=1.5">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .search-btn-box { position: relative; display: flex; align-items: center; }
        .btn-clear-search { color: rgba(255, 255, 255, 0.7); cursor: pointer; font-size: 14px; margin-left: 5px; }
        .btn-clear-search:hover { color: #ffffff; }
    </style>
</head>
<body>

    <div class="dashboard-container">
        
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <img src="assets/img/logo-sibara.png" alt="Logo SIBARAT" class="sidebar-logo">
                <h2>SIBARAT</h2>
                <p>Sistem Informasi Kelurahan<br>Balai Gadang Arsip dan Surat</p>
            </div>
            <nav class="sidebar-menu">
                <ul>
                    <li><a href="dashboard.php"><i class="fa-solid fa-chart-simple"></i> Dashboard</a></li>
                    <li class="active"><a href="monitoring.php"><i class="fa-solid fa-file-invoice"></i> Monitoring</a></li>
                    <li><a href="javascript:void(0)" onclick="konfirmasiLogout()"><i class="fa-solid fa-door-open"></i> Logout</a></li>
                </ul>
            </nav>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content">
            <header class="topbar">
                <div class="header-title">
                    <h1>Monitoring Arsip Surat</h1>
                    <p>Telusuri dan pantau arsip surat yang dikelola oleh staff</p>
                </div>
                <div class="topbar-right">
                    <div class="notification-icon">
                        <i class="fa-solid fa-bell"></i>
                        <span class="badge">1</span>
                    </div>
                    <div class="user-profile">
                        <div class="avatar"><i class="fa-regular fa-user"></i></div>
                        <span class="role-text"><?= htmlspecialchars($role); ?></span>
                    </div>
                </div>
            </header>

            <div class="monitoring-card">
                
                <form method="GET" action="monitoring.php" id="filterForm">
                    <div class="search-row">
                        <div class="search-btn-box">
                            <i class="fa-solid fa-magnifying-glass" onclick="document.getElementById('filterForm').submit();" style="cursor: pointer;"></i>
                            <input type="text" name="keyword" id="searchInput" 
                                   value="<?= htmlspecialchars($keyword); ?>" 
                                   placeholder="Cari Nomor Surat Atau Perihal" 
                                   onkeypress="if(event.key === 'Enter') document.getElementById('filterForm').submit();"
                                   oninput="checkSearchInput(this)">
                            
                            <i class="fa-solid fa-xmark btn-clear-search" id="clearBtn" 
                               style="display: <?= !empty($keyword) ? 'inline-block' : 'none'; ?>;" 
                               onclick="resetSearchInput()"></i>
                        </div>
                    </div>

                    <div class="filter-hint">
                        Gunakan pencarian atau filter untuk menemukan surat.<br>
                        Pilih detail untuk membaca dokumen
                    </div>

                    <div class="filter-form">
                        <div class="form-group-filter">
                            <label>Jenis Arsip</label>
                            <select name="jenis_arsip">
                                <option value="Semua">Semua</option>
                                <option value="Buku Umum" <?= $jenis_arsip == 'Buku Umum' ? 'selected' : ''; ?>>Buku Umum</option>
                                <option value="Domisili" <?= $jenis_arsip == 'Domisili' ? 'selected' : ''; ?>>Domisili</option>
                                <option value="Surat Masuk" <?= $jenis_arsip == 'Surat Masuk' ? 'selected' : ''; ?>>Surat Masuk</option>
                                <option value="Surat Keluar" <?= $jenis_arsip == 'Surat Keluar' ? 'selected' : ''; ?>>Surat Keluar</option>
                            </select>
                        </div>

                        <div class="form-group-filter">
                            <label>Jenis Surat</label>
                            <select name="jenis_surat">
                                <option value="Semua">Semua</option>
                                <option value="Beda Nama" <?= $jenis_surat == 'Beda Nama' ? 'selected' : ''; ?>>Beda Nama</option>
                                <option value="Ket. Domisili" <?= $jenis_surat == 'Ket. Domisili' ? 'selected' : ''; ?>>Ket. Domisili</option>
                                <option value="Permohonan Data Penduduk" <?= $jenis_surat == 'Permohonan Data Penduduk' ? 'selected' : ''; ?>>Permohonan Data Penduduk</option>
                                <option value="Surat Tanah" <?= $jenis_surat == 'Surat Tanah' ? 'selected' : ''; ?>>Surat Tanah</option>
                                <option value="Surat Kepemilikan / Keterangan Tanah" <?= $jenis_surat == 'Surat Kepemilikan / Keterangan Tanah' ? 'selected' : ''; ?>>Surat Kepemilikan / Keterangan Tanah</option>
                                <option value="KRK" <?= $jenis_surat == 'KRK' ? 'selected' : ''; ?>>KRK</option>
                                <option value="Surat Ahli Waris" <?= $jenis_surat == 'Surat Ahli Waris' ? 'selected' : ''; ?>>Surat Ahli Waris</option>
                                <option value="Surat Keterangan Waris Tanah" <?= $jenis_surat == 'Surat Keterangan Waris Tanah' ? 'selected' : ''; ?>>Surat Keterangan Waris Tanah</option>
                                <option value="Surat Kepemilikan Tanah" <?= $jenis_surat == 'Surat Kepemilikan Tanah' ? 'selected' : ''; ?>>Surat Kepemilikan Tanah</option>
                            </select>
                        </div>

                        <div class="form-group-filter">
                            <label>Tahun</label>
                            <select name="tahun">
                                <option value="Semua">Semua</option>
                                <option value="2026" <?= $tahun == '2026' ? 'selected' : ''; ?>>2026</option>
                                <option value="2025" <?= $tahun == '2025' ? 'selected' : ''; ?>>2025</option>
                                <option value="2024" <?= $tahun == '2024' ? 'selected' : ''; ?>>2024</option>
                            </select>
                        </div>

                        <div class="form-group-filter">
                            <label>Tanggal</label>
                            <input type="date" name="tanggal" value="<?= htmlspecialchars($tanggal); ?>">
                        </div>

                        <button type="submit" class="btn-terapkan">Terapkan</button>
                        <?php if(!empty($keyword) || $jenis_arsip!='Semua' || $jenis_surat!='Semua' || $tahun!='Semua' || !empty($tanggal)): ?>
                            <a href="monitoring.php" style="font-size: 12px; color: #e74c3c; text-decoration: none; margin-left: 5px;">Reset Filter</a>
                        <?php endif; ?>
                    </div>
                </form>

                <!-- TABEL DATA MONITORING SAMA DENGAN STAFF -->
                <table class="custom-table">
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
                        <?php if ($result && $total_data > 0): ?>
                            <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): 
                                $tgl_tampil = (!empty($row['tanggal_surat']) && $row['tanggal_surat'] != '0000-00-00') ? date('d M Y', strtotime($row['tanggal_surat'])) : '-';
                            ?>
                                <tr>
                                    <td><strong><?= $no++; ?>.</strong></td>
                                    <td><strong><?= htmlspecialchars($row['no_surat']); ?></strong></td>
                                    <td><?= htmlspecialchars($row['jenis_arsip']); ?></td>
                                    <td><?= htmlspecialchars($row['jenis_surat']); ?></td>
                                    <td><strong><?= htmlspecialchars($row['nama_pemohon']); ?></strong></td>
                                    <td><?= $tgl_tampil; ?></td>
                                    <td>
                                        <button type="button" class="btn-detail" 
                                                onclick="bukaDetail(
                                                    '<?= htmlspecialchars($row['no_surat'], ENT_QUOTES); ?>',
                                                    '<?= htmlspecialchars($row['nama_pemohon'], ENT_QUOTES); ?>',
                                                    '<?= htmlspecialchars($row['jenis_surat'], ENT_QUOTES); ?>',
                                                    '<?= htmlspecialchars($row['jenis_arsip'], ENT_QUOTES); ?>',
                                                    '<?= $tgl_tampil; ?>',
                                                    '<?= htmlspecialchars($row['tahun'] ?? '-', ENT_QUOTES); ?>',
                                                    '<?= htmlspecialchars($row['perihal'] ?? '-', ENT_QUOTES); ?>',
                                                    '<?= htmlspecialchars($row['keterangan'] ?? '-', ENT_QUOTES); ?>',
                                                    '<?= htmlspecialchars($row['file_surat'] ?? '', ENT_QUOTES); ?>'
                                                )">Detail</button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 20px; color: #777;">Tidak ada data arsip surat yang ditemukan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>

                <div class="table-footer">
                    <span>Menampilkan 1-<?= $total_data; ?> data</span>
                    <div class="pagination">
                        <a href="#">&lt;&lt;</a>
                        <a href="#" class="active">1</a>
                        <a href="#">&gt;&gt;</a>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- MODAL POPUP DETAIL ARSIP ADMIN -->
    <div id="modalDetail" class="modal-overlay">
        <div class="modal-box" style="width: 450px; text-align: left;">
            <h3 style="margin-bottom: 15px; border-bottom: 2px solid #eee; padding-bottom: 10px;"><i class="fa-solid fa-file-lines"></i> Detail Arsip Surat</h3>
            <table style="width: 100%; font-size: 13px; line-height: 1.8;">
                <tr><th style="text-align: left; width: 120px;">No Surat</th><td id="d_no_surat">: -</td></tr>
                <tr><th style="text-align: left;">Nama Pemohon</th><td id="d_nama_pemohon">: -</td></tr>
                <tr><th style="text-align: left;">Jenis Surat</th><td id="d_jenis_surat">: -</td></tr>
                <tr><th style="text-align: left;">Jenis Arsip</th><td id="d_jenis_arsip">: -</td></tr>
                <tr><th style="text-align: left;">Tanggal Surat</th><td id="d_tanggal">: -</td></tr>
                <tr><th style="text-align: left;">Tahun</th><td id="d_tahun">: -</td></tr>
                <tr><th style="text-align: left;">Perihal</th><td id="d_perihal">: -</td></tr>
                <tr><th style="text-align: left;">Keterangan</th><td id="d_keterangan">: -</td></tr>
                <tr><th style="text-align: left;">Berkas File</th><td id="d_file">: Tidak ada file</td></tr>
            </table>
            <div style="margin-top: 20px; text-align: right;">
                <button type="button" class="btn-modal-tidak" onclick="tutupDetail()">Tutup</button>
            </div>
        </div>
    </div>

    <!-- MODAL LOGOUT -->
    <div id="modalLogout" class="modal-overlay">
        <div class="modal-box">
            <h3 style="margin-bottom: 20px;">Yakin ingin logout?</h3>
            <div style="display: flex; gap: 10px; justify-content: center;">
                <a href="logout.php" class="btn-modal-ya">Ya</a>
                <button type="button" class="btn-modal-tidak" onclick="tutupModalLogout()">Tidak</button>
            </div>
        </div>
    </div>

    <script>
        function konfirmasiLogout() {
            document.getElementById('modalLogout').style.display = 'flex';
        }

        function tutupModalLogout() {
            document.getElementById('modalLogout').style.display = 'none';
        }

        function checkSearchInput(input) {
            const clearBtn = document.getElementById('clearBtn');
            if (input.value.length > 0) {
                clearBtn.style.display = 'inline-block';
            } else {
                clearBtn.style.display = 'none';
                document.getElementById('filterForm').submit();
            }
        }

        function resetSearchInput() {
            document.getElementById('searchInput').value = '';
            document.getElementById('clearBtn').style.display = 'none';
            document.getElementById('filterForm').submit();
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
                document.getElementById('d_file').innerHTML = ': <a href="assets/uploads/' + file + '" target="_blank" style="color: #3498db; text-decoration: underline;"><i class="fa-solid fa-download"></i> Unduh / Lihat File</a>';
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