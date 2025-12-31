<?php
// app/Views/bantuan.php
// REVERTED to Standard Page Structure (No AJAX Frame)

// 1. Handle Export Action
// 1. Handle Export Action (XLS via HTML Table for Excel Compatibility)
// 1. Handle Export Action (CSV with BOM for Excel)
if (isset($_GET['action']) && $_GET['action'] === 'export') {
    ob_end_clean();  // Clean buffer
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="data_usulan_' . date('Y-m-d') . '.csv"');
    header('Pragma: no-cache');
    header('Expires: 0');

    $output = fopen('php://output', 'w');
    // Add BOM for Excel UTF-8 recognition
    fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

    // Headers (Semicolon separator for Excel in ID/EU)
    fputcsv($output, ['Kode', 'Tanggal', 'Nama Lengkap', 'NIK', 'KK', 'Kategori', 'Status', 'Alamat', 'Keterangan'], ';');

    $stmt = $pdo->query('SELECT * FROM ' . DB_PREFIX . 'usulan_bantuan ORDER BY tanggal_usulan DESC');
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        fputcsv($output, [
            $row['kode_usulan'],
            $row['tanggal_usulan'],
            $row['nama_lengkap'],
            "'" . $row['nik'],  // Force text for Excel
            "'" . $row['no_kk'],
            $row['kategori_bantuan'],
            $row['status'],
            str_replace(["\r", "\n"], ' ', $row['alamat_lengkap']),
            str_replace(["\r", "\n"], ' ', $row['deskripsi_kebutuhan'])
        ], ';');  // Explicitly use semicolon
    }
    fclose($output);
    exit;
}

// 1.b Handle Print / PDF View
if (isset($_GET['action']) && $_GET['action'] === 'print') {
    $stmt = $pdo->query('SELECT * FROM ' . DB_PREFIX . 'usulan_bantuan ORDER BY tanggal_usulan DESC');
    $usulan = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Cetak Data Usulan</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body { font-size: 12px; }
            @media print { .no-print { display: none; } }
            table { width: 100%; border-collapse: collapse; }
            th, td { border: 1px solid #ddd; padding: 8px; }
            th { background-color: #f2f2f2; text-align: left; }
        </style>
    </head>
    <body onload="window.print()">
        <div class="container-fluid mt-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="fw-bold">Laporan Data Usulan Bantuan</h3>
                <button class="btn btn-secondary no-print" onclick="window.history.back()">Kembali</button>
            </div>
            <p>Tanggal Cetak: <?php echo date('d-m-Y H:i'); ?></p>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th>Nama Lengkap</th>
                        <th>NIK</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Alamat</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usulan as $row): ?>
                    <tr>
                        <td><?php echo $row['kode_usulan']; ?></td>
                        <td><?php echo $row['tanggal_usulan']; ?></td>
                        <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                        <td><?php echo $row['nik']; ?></td>
                        <td><?php echo $row['kategori_bantuan']; ?></td>
                        <td><?php echo strtoupper($row['status']); ?></td>
                        <td><?php echo htmlspecialchars($row['alamat_lengkap']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// 2. Handle Detail Page (Full View)
if (isset($_GET['action']) && $_GET['action'] === 'detail' && isset($_GET['id'])) {
    $stmt = $pdo->prepare('SELECT u.*, us.nomor_wa as wa_pengusul FROM ' . DB_PREFIX . 'usulan_bantuan u LEFT JOIN ' . DB_PREFIX . 'users us ON u.user_id = us.id WHERE u.id = ?');
    $stmt->execute([$_GET['id']]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        echo "<script>alert('Data tidak ditemukan'); window.location='?page=bantuan';</script>";
        exit;
    }

    $statusColor = $row['status'] == 'disetujui' ? 'success' : ($row['status'] == 'ditolak' ? 'danger' : 'warning');

    include __DIR__ . '/layout_header.php';
    ?>
    <div class="row mb-4 animate__animated animate__fadeIn">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <a href="?page=bantuan" class="btn btn-outline-secondary rounded-pill px-4 mb-3"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
                <h4 class="mb-0 fw-bold">Detail Usulan #<?php echo $row['kode_usulan']; ?></h4>
            </div>
            <span class="badge bg-<?php echo $statusColor; ?> fs-6 rounded-pill px-3 py-2 shadow-sm"><?php echo strtoupper($row['status']); ?></span>
        </div>
    </div>

    <div class="row g-4 animate__animated animate__fadeInUp">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 card-title fw-bold text-primary"><i class="fas fa-user-circle me-2"></i> Data Pemohon</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="small text-muted text-uppercase fw-bold ls-1">Kode Usulan</label>
                            <div class="fs-5 font-monospace"><?php echo $row['kode_usulan']; ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted text-uppercase fw-bold ls-1">Tanggal</label>
                            <div class="fs-5"><?php echo date('d F Y', strtotime($row['tanggal_usulan'])); ?></div>
                        </div>
                        <div class="col-12"><hr class="my-2 dashed"></div>
                        <div class="col-md-12">
                            <label class="small text-muted text-uppercase fw-bold ls-1">Nama Lengkap</label>
                            <div class="fs-4 fw-extrabold text-dark"><?php echo htmlspecialchars($row['nama_lengkap']); ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted text-uppercase fw-bold ls-1">NIK</label>
                            <div class="fs-5 font-monospace"><?php echo $row['nik']; ?></div>
                        </div>
                         <div class="col-md-6">
                            <label class="small text-muted text-uppercase fw-bold ls-1">NO KK</label>
                            <div class="fs-5 font-monospace"><?php echo $row['no_kk']; ?></div>
                        </div>
                        <div class="col-12">
                            <label class="small text-muted text-uppercase fw-bold ls-1">Alamat Lengkap</label>
                            <div class="fs-5"><?php echo htmlspecialchars($row['alamat_lengkap']); ?></div>
                        </div>
                         <div class="col-12"><hr class="my-2 dashed"></div>
                         <div class="col-md-12">
                            <label class="small text-muted text-uppercase fw-bold ls-1">Kategori Bantuan</label>
                            <div><span class="badge bg-info text-white fs-6 border px-3 py-2 rounded-pill"><?php echo ucfirst(str_replace('_', ' ', $row['kategori_bantuan'])); ?></span></div>
                        </div>
                        <div class="col-md-12">
                              <label class="small text-muted text-uppercase fw-bold ls-1">Kondisi / Keluhan</label>
                              <div class="p-3 bg-light rounded-3 mt-1 border-start border-4 border-info" style="white-space: pre-line;"><?php echo htmlspecialchars($row['deskripsi_kebutuhan']); ?></div>
                        </div>

                        <?php if (!empty($row['latitude']) && !empty($row['longitude'])): ?>
                            <div class="col-12 mt-4">
                                <label class="small text-muted text-uppercase fw-bold ls-1 mb-2 d-block"><i class="fas fa-map-marker-alt me-2 text-danger"></i> Lokasi Rumah (GPS)</label>
                                <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
                                <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
                                <div id="usulan-map" class="rounded-4 border shadow-sm" style="height: 300px; z-index: 1;"></div>
                                <div class="mt-2 text-end">
                                    <a href="https://www.google.com/maps?q=<?php echo $row['latitude']; ?>,<?php echo $row['longitude']; ?>" target="_blank" class="btn btn-sm btn-link text-decoration-none">
                                        <i class="fab fa-google me-1"></i> Buka Rute di Google Maps
                                    </a>
                                </div>
                                <script>
                                    document.addEventListener('DOMContentLoaded', function() {
                                        var map = L.map('usulan-map').setView([<?php echo $row['latitude']; ?>, <?php echo $row['longitude']; ?>], 16);
                                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                            attribution: '&copy; OpenStreetMap contributors'
                                        }).addTo(map);
                                        L.marker([<?php echo $row['latitude']; ?>, <?php echo $row['longitude']; ?>]).addTo(map)
                                            .bindPopup('<b><?php echo htmlspecialchars($row['nama_lengkap']); ?></b>')
                                            .openPopup();
                                    });
                                </script>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 card-title fw-bold text-warning"><i class="fas fa-folder-open me-2"></i> Lampiran</h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <a href="uploads/<?php echo $row['file_ktp']; ?>" target="_blank" class="list-group-item list-group-item-action d-flex align-items-center p-3">
                            <i class="fas fa-id-card fa-2x text-secondary me-3"></i>
                            <div>
                                <div class="fw-bold">KTP</div>
                                <small class="text-muted">Klik untuk lihat</small>
                            </div>
                        </a>
                        <a href="uploads/<?php echo $row['file_kk']; ?>" target="_blank" class="list-group-item list-group-item-action d-flex align-items-center p-3">
                            <i class="fas fa-file-alt fa-2x text-danger me-3"></i>
                            <div>
                                <div class="fw-bold">Kartu Keluarga</div>
                                <small class="text-muted">Klik untuk lihat</small>
                            </div>
                        </a>
                         <a href="uploads/<?php echo $row['foto_rumah_depan']; ?>" target="_blank" class="list-group-item list-group-item-action d-flex align-items-center p-3">
                            <i class="fas fa-home fa-2x text-primary me-3"></i>
                            <div>
                                <div class="fw-bold">Foto Rumah</div>
                                <small class="text-muted">Klik untuk lihat</small>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3">
                     <h5 class="mb-0 card-title fw-bold text-success"><i class="fas fa-check-double me-2"></i> Verifikasi</h5>
                </div>
                <div class="card-body p-4">
                    <?php if ($row['status'] == 'pending'): ?>
                        <div class="d-grid gap-2">
                             <a href="?page=bantuan&action=approve&id=<?php echo $row['id']; ?>&csrf=<?php echo $csrf_token; ?>" class="btn btn-success btn-lg shadow-sm" onclick="return confirm('Yakin Setujui?')">SETUJUI USULAN</a>
                             <a href="?page=bantuan&action=reject&id=<?php echo $row['id']; ?>&csrf=<?php echo $csrf_token; ?>" class="btn btn-outline-danger shadow-sm" onclick="return confirm('Yakin Tolak?')">TOLAK</a>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-<?php echo $statusColor; ?> text-center mb-0">
                            Status: <b><?php echo strtoupper($row['status']); ?></b>
                        </div>
                    <?php endif; ?>
                    <div class="mt-3 text-center">
                         <a href="https://wa.me/<?php echo $row['wa_pengusul']; ?>" target="_blank" class="btn btn-sm btn-outline-success rounded-pill px-4"><i class="fab fa-whatsapp me-2"></i> Chat Pengusul</a>
                    </div>
                     <?php if (in_array($_SESSION['user']['role'], ['super_admin', 'admin'])): ?>
                        <div class="text-center mt-3">
                            <a href="?page=bantuan&action=delete&id=<?php echo $row['id']; ?>&csrf=<?php echo $csrf_token; ?>" class="text-danger small text-decoration-none" onclick="return confirm('Hapus Permanen?')">Hapus Usulan Ini</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php
    include __DIR__ . '/layout_footer.php';
    exit;
}

// 3. Handle Actions (Approve/Reject/Delete) from List
if (isset($_GET['action']) && isset($_GET['id'])) {
    if (!isset($_GET['csrf']) || $_GET['csrf'] !== $_SESSION['csrf_token']) {
        die('Invalid CSRF Token');
    }

    $id = $_GET['id'];
    $action = $_GET['action'];
    $status = ($action == 'approve') ? 'disetujui' : (($action == 'reject') ? 'ditolak' : '');

    if ($action == 'delete' && in_array($_SESSION['user']['role'], ['admin', 'super_admin'])) {
        $stmt = $pdo->prepare('DELETE FROM ' . DB_PREFIX . 'usulan_bantuan WHERE id = ?');
        $stmt->execute([$id]);
    } elseif ($status) {
        $stmt = $pdo->prepare('UPDATE ' . DB_PREFIX . 'usulan_bantuan SET status = ?, verified_by = ? WHERE id = ?');
        $stmt->execute([$status, $_SESSION['user']['id'], $id]);
    }

    header('Location: ?page=bantuan');
    exit;
}

// 4. Main List View logic
$view = $_GET['view'] ?? 'card';  // Default to card/ticket view
$filterKategori = $_GET['kategori'] ?? '';
$search = $_GET['q'] ?? '';

$whereClause = 'WHERE (u.nama_lengkap LIKE ? OR u.nik LIKE ?)';
$params = ["%$search%", "%$search%"];

if (!empty($filterKategori)) {
    $whereClause .= ' AND u.kategori_bantuan = ?';
    $params[] = $filterKategori;
}

$sql = 'SELECT u.*, us.nomor_wa as wa_pengusul, us.nama_lengkap as nama_pengusul FROM ' . DB_PREFIX . 'usulan_bantuan u 
        LEFT JOIN ' . DB_PREFIX . "users us ON u.user_id = us.id 
        $whereClause
        ORDER BY u.tanggal_usulan DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$usulan = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/layout_header.php';
?>

<div class="row align-items-center mb-4">
    <div class="col">
        <h3 class="fw-bold text-dark ls-tight">Antrian Usulan Bantuan</h3>
        <p class="text-muted mb-0">Daftar usulan masyarakat yang perlu verifikasi.</p>
    </div>
    <div class="col-auto">
        <a href="?page=bantuan&action=export" class="btn btn-success rounded-pill shadow-sm px-3 me-2">
            <i class="fas fa-file-excel me-2"></i> Export XLS
        </a>
        <a href="?page=bantuan&action=print" target="_blank" class="btn btn-outline-danger rounded-pill shadow-sm px-3">
            <i class="fas fa-print me-2"></i> Cetak / PDF
        </a>
    </div>
</div>

<!-- Filter & Search (Reverted to Dropdown) -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3">
        <form method="GET" class="row g-2 align-items-center">
            <input type="hidden" name="page" value="bantuan">
            <div class="col-md-3">
                 <select name="kategori" class="form-select border-0 bg-light" onchange="this.form.submit()" style="cursor: pointer;">
                    <option value="">- Semua Kategori -</option>
                    <option value="lansia" <?php echo $filterKategori == 'lansia' ? 'selected' : ''; ?>>👴 Lansia</option>
                    <option value="disabilitas" <?php echo $filterKategori == 'disabilitas' ? 'selected' : ''; ?>>♿ Disabilitas</option>
                    <option value="rentan" <?php echo $filterKategori == 'rentan' ? 'selected' : ''; ?>>🤝 Rentan</option>
                    <option value="stunting" <?php echo $filterKategori == 'stunting' ? 'selected' : ''; ?>>👶 Stunting</option>
                    <option value="ekonomi" <?php echo $filterKategori == 'ekonomi' ? 'selected' : ''; ?>>💰 Ekonomi</option>
                    <option value="rumah_ibadah" <?php echo $filterKategori == 'rumah_ibadah' ? 'selected' : ''; ?>>🕌 Ibadah</option>
                    <option value="guru_ngaji" <?php echo $filterKategori == 'guru_ngaji' ? 'selected' : ''; ?>>📖 Guru Ngaji</option>
                    <option value="fisik_umum" <?php echo $filterKategori == 'fisik_umum' ? 'selected' : ''; ?>>🏗️ Fisik Umum</option>
                </select>
            </div>
            <div class="col-md-9">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 ps-3"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" name="q" class="form-control border-start-0 ps-2" placeholder="Cari Nama atau NIK..." value="<?php echo htmlspecialchars($search); ?>">
                    <button class="btn btn-primary px-4">Cari</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Data Loop (Ticket View) -->
<?php if (empty($usulan)): ?>
     <div class="text-center py-5">
        <div class="mb-3"><i class="fas fa-inbox fa-3x text-light"></i></div>
        <p class="text-muted">Tidak ada data usulan ditemukan.</p>
    </div>
<?php else: ?>
    <div class="row g-4">
        <?php
        foreach ($usulan as $row):
            $statusColor = $row['status'] == 'disetujui' ? 'success' : ($row['status'] == 'ditolak' ? 'danger' : 'warning');
            ?>
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden hover-card transition-all">
                <div class="card-body p-0">
                    <div class="row g-0">
                        <!-- Status Column -->
                        <div class="col-md-2 bg-light d-flex flex-column align-items-center justify-content-center p-3 text-center border-end-md">
                            <span class="badge bg-<?php echo $statusColor; ?> mb-2 px-3 py-2 rounded-pill"><?php echo strtoupper($row['status']); ?></span>
                            <div class="fw-bold font-monospace text-dark"><?php echo $row['kode_usulan']; ?></div>
                            <small class="text-muted mt-1"><?php echo date('d M Y', strtotime($row['tanggal_usulan'])); ?></small>
                        </div>
                        
                        <!-- Info Column -->
                        <div class="col-md-7 p-4">
                             <div class="d-flex justify-content-between mb-2">
                                <h5 class="fw-bold mb-0 text-dark"><?php echo htmlspecialchars($row['nama_lengkap']); ?></h5>
                                <span class="badge bg-soft-info text-info border border-info rounded-pill"><?php echo ucfirst(str_replace('_', ' ', $row['kategori_bantuan'])); ?></span>
                             </div>
                             <div class="row g-2 mb-3">
                                 <div class="col-auto"><small class="text-muted"><i class="fas fa-id-card me-1"></i> <?php echo $row['nik']; ?></small></div>
                                 <div class="col-auto"><small class="text-muted"><i class="fas fa-users me-1"></i> KK: <?php echo $row['no_kk']; ?></small></div>
                             </div>
                             <div class="bg-light p-3 rounded-3 border-start border-4 border-secondary">
                                 <p class="mb-0 small text-secondary" style="display: -webkit-box; -webkit-line-clamp: 2; line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                     <?php echo htmlspecialchars($row['deskripsi_kebutuhan']); ?>
                                 </p>
                             </div>
                        </div>

                        <!-- Action Column -->
                        <div class="col-md-3 bg-light border-start-md p-3 d-flex flex-column justify-content-center border-top border-top-md-0">
                            <a href="?page=bantuan&action=detail&id=<?php echo $row['id']; ?>" class="btn btn-primary w-100 mb-2 rounded-pill shadow-sm">
                                Lihat Detail <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                            <div class="row g-2">
                                <?php if ($row['status'] == 'pending'): ?>
                                <div class="col-6">
                                    <a href="?page=bantuan&action=approve&id=<?php echo $row['id']; ?>&csrf=<?php echo $csrf_token; ?>" class="btn btn-sm btn-success w-100 h-100 d-flex align-items-center justify-content-center" onclick="return confirm('Setujui?')"><i class="fas fa-check"></i></a>
                                </div>
                                <div class="col-6">
                                     <a href="?page=bantuan&action=reject&id=<?php echo $row['id']; ?>&csrf=<?php echo $csrf_token; ?>" class="btn btn-sm btn-outline-danger w-100 h-100 d-flex align-items-center justify-content-center" onclick="return confirm('Tolak?')"><i class="fas fa-times"></i></a>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/layout_footer.php'; ?>
