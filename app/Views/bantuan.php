<?php
// app/Views/bantuan.php
// REVERTED to Standard Page Structure (No AJAX Frame)

// 1. Handle Export Action
// 1. Handle Export Action (XLS via HTML Table for Excel Compatibility)
if (isset($_GET['action']) && $_GET['action'] === 'export') {
    ob_end_clean();
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="data_usulan_' . date('Y-m-d') . '.xls"');
    header('Pragma: no-cache');
    header('Expires: 0');

    $filterKategori = $_GET['kategori'] ?? '';
    $whereHtml = '';
    $params = [];
    if (!empty($filterKategori)) {
        $whereHtml = ' WHERE kategori_bantuan = ? ';
        $params[] = $filterKategori;
    }

    $stmt = $pdo->prepare('SELECT * FROM ' . DB_PREFIX . 'usulan_bantuan ' . $whereHtml . ' ORDER BY tanggal_usulan DESC');
    $stmt->execute($params);
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $total = count($data);

    echo '
    <html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <style>
            .header-title { font-size: 16pt; font-weight: bold; text-align: center; }
            table { border-collapse: collapse; width: 100%; }
            th { background-color: #f2f2f2; border: 0.5pt solid #000; padding: 5px; font-weight: bold; }
            td { border: 0.5pt solid #000; padding: 5px; vertical-align: top; }
            .footer-row { background-color: #eee; font-weight: bold; }
        </style>
    </head>
    <body>
        <div class="header-title">LAPORAN DATA USULAN BANTUAN SOSIAL</div>
        <div style="text-align: center; margin-bottom: 10px;">
            Kategori: ' . (!empty($filterKategori) ? ucfirst(str_replace('_', ' ', $filterKategori)) : 'Semua Kategori') . ' | 
            Tanggal Cetak: ' . date('d-m-Y H:i') . '
        </div>
        <br>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Usulan</th>
                    <th>Tanggal</th>
                    <th>Nama Lengkap</th>
                    <th>NIK</th>
                    <th>No KK</th>
                    <th>Kategori Bantuan</th>
                    <th>Status</th>
                    <th>Alamat Lengkap</th>
                    <th>Deskripsi Kebutuhan</th>
                </tr>
            </thead>
            <tbody>';

    $i = 1;
    foreach ($data as $row) {
        echo '<tr>
                <td style="text-align: center;">' . $i++ . '</td>
                <td>' . $row['kode_usulan'] . '</td>
                <td>' . date('d-m-Y', strtotime($row['tanggal_usulan'])) . '</td>
                <td>' . htmlspecialchars($row['nama_lengkap']) . '</td>
                <td style=\'mso-number-format:"\@";\'>' . $row['nik'] . '</td>
                <td style=\'mso-number-format:"\@";\'>' . $row['no_kk'] . '</td>
                <td>' . htmlspecialchars($row['kategori_bantuan']) . '</td>
                <td>' . htmlspecialchars($row['status']) . '</td>
                <td>' . htmlspecialchars($row['alamat_lengkap']) . '</td>
                <td>' . htmlspecialchars($row['deskripsi_kebutuhan']) . '</td>
              </tr>';
    }

    echo '</tbody>
            <tfoot>
                <tr class="footer-row">
                    <td colspan="3" style="text-align: center;">TOTAL DATA</td>
                    <td colspan="7">' . $total . ' Rekaman Usulan</td>
                </tr>
            </tfoot>
        </table>
        <div style="margin-top: 20px;">
            <p>Dicetak pada: ' . date('d/m/Y H:i') . ' oleh Sistem SI-BANDES</p>
        </div>
    </body>
    </html>';
    exit;
}

// 1.b Handle Print / PDF View
if (isset($_GET['action']) && $_GET['action'] === 'print') {
    $filterKategori = $_GET['kategori'] ?? '';
    $whereHtml = '';
    $params = [];
    if (!empty($filterKategori)) {
        $whereHtml = ' WHERE kategori_bantuan = ? ';
        $params[] = $filterKategori;
    }

    $stmt = $pdo->prepare('SELECT * FROM ' . DB_PREFIX . 'usulan_bantuan ' . $whereHtml . ' ORDER BY tanggal_usulan DESC');
    $stmt->execute($params);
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
                <h3 class="fw-bold">Laporan Data Usulan Bantuan <?php echo !empty($filterKategori) ? ' - ' . ucfirst(str_replace('_', ' ', $filterKategori)) : ''; ?></h3>
                <div class="no-print">
                    <button class="btn btn-secondary me-2" onclick="window.history.back()">Kembali</button>
                    <?php if (!isset($_GET['photos'])): ?>
                    <a href="?page=bantuan&action=print&photos=1&kategori=<?php echo $filterKategori; ?>" class="btn btn-primary">Cetak dengan Foto</a>
                    <?php endif; ?>
                </div>
            </div>
            <p>Tanggal Cetak: <?php echo date('d-m-Y H:i'); ?> | Kategori: <?php echo !empty($filterKategori) ? ucfirst(str_replace('_', ' ', $filterKategori)) : 'Semua'; ?></p>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th style="width: 100px;">Kode</th>
                        <th style="width: 80px;">Tanggal</th>
                        <th>Identitas Pemohon</th>
                        <th style="width: 150px;">Kategori & Status</th>
                        <th>Alamat & Kebutuhan</th>
                        <th style="width: 300px;">Lampiran (Foto)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usulan as $row): ?>
                    <tr>
                        <td class="fw-bold"><?php echo $row['kode_usulan']; ?></td>
                        <td><?php echo date('d/m/y', strtotime($row['tanggal_usulan'])); ?></td>
                        <td>
                            <b><?php echo htmlspecialchars($row['nama_lengkap']); ?></b><br>
                            <small class="text-muted">NIK: <?php echo $row['nik']; ?></small><br>
                            <small class="text-muted">KK: <?php echo $row['no_kk']; ?></small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border"><?php echo ucfirst(str_replace('_', ' ', $row['kategori_bantuan'])); ?></span><br>
                            <small class="fw-bold text-<?php echo $row['status'] == 'disetujui' ? 'success' : ($row['status'] == 'ditolak' ? 'danger' : 'warning'); ?>">
                                [<?php echo strtoupper($row['status']); ?>]
                            </small>
                        </td>
                        <td>
                            <small><b>Alamat:</b> <?php echo htmlspecialchars($row['alamat_lengkap']); ?></small><br>
                            <div class="mt-1 small text-secondary italic">"<?php echo htmlspecialchars($row['deskripsi_kebutuhan']); ?>"</div>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <div class="text-center">
                                    <img src="uploads/<?php echo $row['file_ktp']; ?>" style="width: 90px; height: 60px; object-fit: cover; border: 1px solid #ccc;" onerror="this.style.display='none'">
                                    <div style="font-size: 8px;">KTP</div>
                                </div>
                                <div class="text-center">
                                    <img src="uploads/<?php echo $row['foto_rumah_depan']; ?>" style="width: 90px; height: 60px; object-fit: cover; border: 1px solid #ccc;" onerror="this.style.display='none'">
                                    <div style="font-size: 8px;">RUMAH</div>
                                </div>
                                <?php if ($row['foto_rumah_dalam']): ?>
                                <div class="text-center">
                                    <img src="uploads/<?php echo $row['foto_rumah_dalam']; ?>" style="width: 90px; height: 60px; object-fit: cover; border: 1px solid #ccc;" onerror="this.style.display='none'">
                                    <div style="font-size: 8px;">INTERIOR</div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </td>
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
                    <h5 class="mb-0 card-title fw-bold text-warning"><i class="fas fa-images me-2"></i> Lampiran & Bukti</h5>
                </div>
                <div class="card-body p-3">
                    <div class="row g-3">
                        <!-- KTP -->
                        <div class="col-12">
                            <label class="small text-muted text-uppercase fw-bold mb-2 d-block">Identitas (KTP)</label>
                            <div class="position-relative group">
                                <img src="uploads/<?php echo $row['file_ktp']; ?>" class="img-fluid rounded-3 border shadow-sm w-100 img-viewer" data-caption="KTP: <?php echo htmlspecialchars($row['nama_lengkap']); ?>" style="height: 180px; object-fit: cover;" onerror="this.src='https://placehold.co/400x300?text=KTP+Tidak+Ditemukan'">
                                <div class="mt-2 d-flex justify-content-between">
                                    <a href="uploads/<?php echo $row['file_ktp']; ?>" target="_blank" class="btn btn-sm btn-outline-primary py-1 px-3 rounded-pill"><i class="fas fa-expand me-1"></i> Perbesar</a>
                                    <span class="badge bg-light text-dark border">NIK: <?php echo $row['nik']; ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- KK -->
                        <div class="col-12 mt-3">
                            <label class="small text-muted text-uppercase fw-bold mb-2 d-block">Kartu Keluarga (PDF/Gambar)</label>
                            <div class="p-4 bg-light rounded-3 text-center border dashed">
                                <?php if (pathinfo($row['file_kk'], PATHINFO_EXTENSION) === 'pdf'): ?>
                                    <i class="fas fa-file-pdf fa-3x text-danger mb-2"></i>
                                    <div class="fw-bold">Dokumen KK (PDF)</div>
                                    <a href="uploads/<?php echo $row['file_kk']; ?>" target="_blank" class="btn btn-sm btn-danger mt-2 rounded-pill px-3 pdf-viewer">Buka File PDF</a>
                                <?php else: ?>
                                    <img src="uploads/<?php echo $row['file_kk']; ?>" class="img-fluid rounded-3 mb-2 img-viewer" style="max-height: 150px;" onerror="this.src='https://placehold.co/400x300?text=KK+Tidak+Ditemukan'">
                                    <br>
                                    <a href="uploads/<?php echo $row['file_kk']; ?>" target="_blank" class="btn btn-sm btn-outline-dark rounded-pill px-3 pdf-viewer">Lihat KK</a>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Rumah -->
                        <div class="col-12 mt-3">
                            <label class="small text-muted text-uppercase fw-bold mb-2 d-block">Foto Rumah (Depan)</label>
                            <div class="position-relative">
                                <img src="uploads/<?php echo $row['foto_rumah_depan']; ?>" class="img-fluid rounded-3 border shadow-sm w-100 img-viewer" data-caption="Rumah (Depan): <?php echo htmlspecialchars($row['nama_lengkap']); ?>" style="height: 180px; object-fit: cover;" onerror="this.src='https://placehold.co/400x300?text=Foto+Rumah+Kosong'">
                                <div class="mt-2">
                                     <a href="uploads/<?php echo $row['foto_rumah_depan']; ?>" target="_blank" class="btn btn-sm btn-outline-primary py-1 px-3 rounded-pill w-100"><i class="fas fa-home me-1"></i> Lihat Foto Penuh</a>
                                </div>
                            </div>
                        </div>

                        <?php if (!empty($row['foto_rumah_dalam'])): ?>
                        <div class="col-12 mt-3">
                            <label class="small text-muted text-uppercase fw-bold mb-2 d-block">Foto Rumah (Dalam/Kamar)</label>
                            <div class="position-relative">
                                <img src="uploads/<?php echo $row['foto_rumah_dalam']; ?>" class="img-fluid rounded-3 border shadow-sm w-100 img-viewer" data-caption="Rumah (Dalam): <?php echo htmlspecialchars($row['nama_lengkap']); ?>" style="height: 180px; object-fit: cover;" onerror="this.src='https://placehold.co/400x300?text=Foto+Interior+Kosong'">
                                <div class="mt-2">
                                     <a href="uploads/<?php echo $row['foto_rumah_dalam']; ?>" target="_blank" class="btn btn-sm btn-outline-secondary py-1 px-3 rounded-pill w-100">Lihat Interior</a>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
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
if (isset($_GET['action'])) {
    if (!isset($_GET['csrf']) && !isset($_POST['csrf'])) {
        die('Invalid CSRF Token (No Token)');
    }

    // Check GET CSRF or POST CSRF
    $token = $_GET['csrf'] ?? $_POST['csrf'];
    if ($token !== $_SESSION['csrf_token']) {
        die('Invalid CSRF Token (Mismatch)');
    }

    $action = $_GET['action'];

    // SINGLE ACTIONS (GET)
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $status = ($action == 'approve') ? 'disetujui' : (($action == 'reject') ? 'ditolak' : '');

        if ($action == 'delete' && in_array($_SESSION['user']['role'], ['admin', 'super_admin'])) {
            $stmt = $pdo->prepare('DELETE FROM ' . DB_PREFIX . 'usulan_bantuan WHERE id = ?');
            $stmt->execute([$id]);
        } elseif ($status) {
            $stmt = $pdo->prepare('UPDATE ' . DB_PREFIX . 'usulan_bantuan SET status = ?, verified_by = ? WHERE id = ?');
            $stmt->execute([$status, $_SESSION['user']['id'], $id]);
        }
    }
    // BULK ACTIONS (POST)
    elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ids']) && is_array($_POST['ids'])) {
        $ids = $_POST['ids'];
        $status = ($action == 'approve_all') ? 'disetujui' : (($action == 'reject_all') ? 'ditolak' : '');

        $placeholders = implode(',', array_fill(0, count($ids), '?'));

        if ($action == 'delete_all' && in_array($_SESSION['user']['role'], ['admin', 'super_admin'])) {
            $sql = 'DELETE FROM ' . DB_PREFIX . 'usulan_bantuan WHERE id IN (' . $placeholders . ')';
            $stmt = $pdo->prepare($sql);
            $stmt->execute($ids);
        } elseif ($status) {
            $sql = 'UPDATE ' . DB_PREFIX . 'usulan_bantuan SET status = ?, verified_by = ? WHERE id IN (' . $placeholders . ')';

            // Prepare params: status, user_id, ...ids
            $params = array_merge([$status, $_SESSION['user']['id']], $ids);

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
        }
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
        <a href="?page=bantuan&action=export&kategori=<?php echo $filterKategori; ?>" class="btn btn-success rounded-pill shadow-sm px-3 me-2">
            <i class="fas fa-file-excel me-2"></i> Export XLS
        </a>
        <div class="btn-group shadow-sm rounded-pill">
            <a href="?page=bantuan&action=print&kategori=<?php echo $filterKategori; ?>" target="_blank" class="btn btn-outline-danger px-3">
                <i class="fas fa-print me-2"></i> Cetak Ringkas
            </a>
            <a href="?page=bantuan&action=print&photos=1&kategori=<?php echo $filterKategori; ?>" target="_blank" class="btn btn-danger px-3">
                <i class="fas fa-images me-2"></i> Cetak Lengkap (+Foto)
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
    <!-- BULK FORM WRAPPER -->
    <form method="POST" action="?page=bantuan&action=bulk_action" id="bulkForm">
        <input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf_token']; ?>">
        
        <!-- Bulk Toolbar (Hidden by default) -->
        <div id="bulkToolbar" class="card position-fixed bottom-0 start-50 translate-middle-x mb-4 shadow rounded-pill border-0 animate__animated animate__fadeInUp d-none" style="z-index: 1050; width: 90%; max-width: 600px;">
            <div class="card-body py-2 px-4 d-flex justify-content-between align-items-center">
                <div class="fw-bold text-dark"><span id="selectedCount">0</span> dipilih</div>
                <div class="d-flex gap-2">
                    <button type="submit" name="action_type" value="approve_all" class="btn btn-success rounded-pill btn-sm fw-bold"><i class="fas fa-check me-1"></i> Setujui</button>
                    <button type="submit" name="action_type" value="reject_all" class="btn btn-warning rounded-pill btn-sm fw-bold"><i class="fas fa-times me-1"></i> Tolak</button>
                    <?php if (in_array($_SESSION['user']['role'], ['admin', 'super_admin'])): ?>
                    <button type="submit" name="action_type" value="delete_all" class="btn btn-danger rounded-pill btn-sm fw-bold" onclick="return confirm('Yakin hapus data terpilih?')"><i class="fas fa-trash me-1"></i> Hapus</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Select All Header -->
            <div class="col-12 text-end mb-2">
                 <div class="form-check d-inline-block">
                    <input class="form-check-input" type="checkbox" id="selectAll">
                    <label class="form-check-label fw-bold small text-muted" for="selectAll">Pilih Semua</label>
                </div>
            </div>

            <?php
            foreach ($usulan as $row):
                $statusColor = $row['status'] == 'disetujui' ? 'success' : ($row['status'] == 'ditolak' ? 'danger' : 'warning');
                ?>
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden hover-card transition-all position-relative">
                    
                    <!-- Checkbox Overlay -->
                    <div class="position-absolute top-0 start-0 p-3" style="z-index: 10;">
                        <input class="form-check-input border-2 p-2 row-checkbox" type="checkbox" name="ids[]" value="<?php echo $row['id']; ?>" style="border-color: #aaa;">
                    </div>

                    <div class="card-body p-0 ps-5"> <!-- Added padding start for checkbox space -->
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
    </form>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectAll = document.getElementById('selectAll');
            const rowCheckboxes = document.querySelectorAll('.row-checkbox');
            const bulkToolbar = document.getElementById('bulkToolbar');
            const selectedCount = document.getElementById('selectedCount');
            const form = document.getElementById('bulkForm');

            // Handle Action Type Injection
            const buttons = form.querySelectorAll('button[type="submit"]');
            buttons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const actionInput = document.createElement('input');
                    actionInput.type = 'hidden';
                    actionInput.name = 'action'; // Use action param for URL query usually, but here we post to ?action=bulk_action
                    // Wait, PHP logic at top expects ?action=something.
                    // Let's adjust action on form submission.
                    form.action = '?page=bantuan&action=' + this.value;
                });
            });

            function updateToolbar() {
                const checked = document.querySelectorAll('.row-checkbox:checked');
                selectedCount.innerText = checked.length;
                if (checked.length > 0) {
                    bulkToolbar.classList.remove('d-none');
                } else {
                    bulkToolbar.classList.add('d-none');
                }
            }

            selectAll.addEventListener('change', function() {
                rowCheckboxes.forEach(cb => {
                    cb.checked = this.checked;
                });
                updateToolbar();
            });

            rowCheckboxes.forEach(cb => {
                cb.addEventListener('change', updateToolbar);
            });
        });
    </script>
<?php endif; ?>

<?php include __DIR__ . '/layout_footer.php'; ?>
