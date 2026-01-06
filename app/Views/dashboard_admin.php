<?php
// dashboard_admin.php
// Specific Dashboard for "Admin" and "Super Admin"
// Features: Stats, Recent Activity, Config Shortcuts

// Statistics Logic
try {
    // Count Users
    $stmt = $pdo->query('SELECT COUNT(*) FROM ' . DB_PREFIX . 'users');
    $totalUsers = $stmt->fetchColumn();

    // Count Penduduk (if table exists)
    $totalPenduduk = 0;
    $totalLaki = 0;
    $totalPerempuan = 0;
    $totalKK = 0;
    try {
        $totalPenduduk = $pdo->query('SELECT COUNT(*) FROM ' . DB_PREFIX . 'penduduk')->fetchColumn();
        $totalLaki = $pdo->query('SELECT COUNT(*) FROM ' . DB_PREFIX . "penduduk WHERE jenis_kelamin = 'L'")->fetchColumn();
        $totalPerempuan = $pdo->query('SELECT COUNT(*) FROM ' . DB_PREFIX . "penduduk WHERE jenis_kelamin = 'P'")->fetchColumn();
        $totalKK = $pdo->query('SELECT COUNT(DISTINCT no_kk) FROM ' . DB_PREFIX . 'penduduk')->fetchColumn();
    } catch (Exception $e) {  /* ignore if table missing */
    }

    // Count Usulan (if table exists)
    $totalUsulan = 0;
    try {
        $stmt = $pdo->query('SELECT COUNT(*) FROM ' . DB_PREFIX . 'usulan_bantuan');
        $totalUsulan = $stmt->fetchColumn();
    } catch (Exception $e) {  /* ignore */
    }

    // Pending Usulan Count
    $pendingUsulan = 0;
    try {
        $stmt = $pdo->query('SELECT COUNT(*) FROM ' . DB_PREFIX . "usulan_bantuan WHERE status = 'pending'");
        $pendingUsulan = $stmt->fetchColumn();
    } catch (Exception $e) {
    }

    // Processed Usulan (Approved/Rejected)
    $approvedUsulan = 0;
    $rejectedUsulan = 0;
    try {
        $stmt = $pdo->query('SELECT COUNT(*) FROM ' . DB_PREFIX . "usulan_bantuan WHERE status = 'disetujui'");
        $approvedUsulan = $stmt->fetchColumn();
        $stmt = $pdo->query('SELECT COUNT(*) FROM ' . DB_PREFIX . "usulan_bantuan WHERE status = 'ditolak'");
        $rejectedUsulan = $stmt->fetchColumn();
    } catch (Exception $e) {
    }

    // Category-specific stats (Dasar, Usulan, Penerima)
    $catStats = [];
    try {
        $categories = [
            'Dasar' => '1=1',
            'Usulan' => 'nik IN (SELECT nik FROM ' . DB_PREFIX . 'usulan_bantuan)',
            'Penerima' => 'nik IN (SELECT nik FROM ' . DB_PREFIX . "usulan_bantuan WHERE status IN ('disetujui', 'selesai'))"
        ];
        foreach ($categories as $label => $cond) {
            $catStats[$label] = [
                'total' => $pdo->query('SELECT COUNT(*) FROM ' . DB_PREFIX . "penduduk WHERE $cond")->fetchColumn() ?: 0,
                'L' => $pdo->query('SELECT COUNT(*) FROM ' . DB_PREFIX . "penduduk WHERE $cond AND jenis_kelamin = 'L'")->fetchColumn() ?: 0,
                'P' => $pdo->query('SELECT COUNT(*) FROM ' . DB_PREFIX . "penduduk WHERE $cond AND jenis_kelamin = 'P'")->fetchColumn() ?: 0,
            ];
        }
    } catch (Exception $e) {
    }
} catch (Exception $e) {
    // Silent fail for stats
}

include __DIR__ . '/layout_header.php';
?>

<style>
    .stat-card {
        background: white;
        border-radius: 15px;
        border: none;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s;
        overflow: hidden;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
        margin-bottom: 15px;
    }
</style>

<!-- Welcome Banner -->
<div class="welcome-banner" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('assets/img/dashboard_bg_main.jpg') no-repeat center center / cover; color: white; padding: 40px; border-radius: 20px; margin-bottom: 30px; position: relative;">
    <h2>Selamat Datang, <?php echo htmlspecialchars($_SESSION['user']['nama_lengkap'] ?? 'Admin'); ?>! 👋</h2>
    <p class="mb-0 opacity-75">Role: <span class="badge bg-info text-dark"><?php echo ucfirst($_SESSION['user']['role']); ?></span></p>
</div>

<!-- Stats Grid -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card stat-card h-100 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="stat-icon bg-primary mb-0">
                    <i class="fas fa-users"></i>
                </div>
                <div class="text-end">
                    <h3 class="fw-bold mb-0"><?php echo number_format($totalPenduduk); ?></h3>
                    <div class="text-muted small">Total Penduduk</div>
                </div>
            </div>
            <div class="mt-2 pt-2 border-top">
                <div class="d-flex justify-content-between mb-1">
                    <span class="small text-muted"><i class="fas fa-male me-1 text-primary"></i> Laki-laki</span>
                    <span class="small fw-bold"><?php echo number_format($totalLaki); ?></span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="small text-muted"><i class="fas fa-female me-1 text-danger"></i> Perempuan</span>
                    <span class="small fw-bold"><?php echo number_format($totalPerempuan); ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card h-100 p-4">
            <div class="stat-icon bg-success">
                <i class="fas fa-file-invoice"></i>
            </div>
            <h3 class="fw-bold mb-1"><?php echo number_format($totalUsulan); ?></h3>
            <div class="text-muted">Total Usulan</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card h-100 p-4">
            <div class="stat-icon bg-warning">
                <?php if ($pendingUsulan > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        <?php echo $pendingUsulan; ?>
                    </span>
                <?php endif; ?>
                <i class="fas fa-clock"></i>
            </div>
            <h3 class="fw-bold mb-1"><?php echo number_format($pendingUsulan); ?></h3>
            <div class="text-muted">Usulan Perlu Proses</div>
        </div>
    </div>

    <?php if ($_SESSION['user']['role'] === 'super_admin'): ?>
    <div class="col-md-3">
        <div class="card stat-card h-100 p-4">
             <div class="stat-icon bg-dark">
                <i class="fas fa-user-shield"></i>
            </div>
            <h3 class="fw-bold mb-1"><?php echo number_format($totalUsers); ?></h3>
            <div class="text-muted">Pengguna Sistem</div>
        </div>
    </div>
    <?php else: ?>
    <div class="col-md-3">
        <div class="card stat-card h-100 p-4 cursor-pointer" onclick="window.location='?page=settings'">
            <div class="stat-icon bg-info">
                <i class="fas fa-cogs"></i>
            </div>
            <h5 class="fw-bold mb-1">Konfigurasi</h5>
            <div class="text-muted">Pengaturan Sistem</div>
        </div>
    </div>
    <?php endif; ?>

<!-- Population Category Breakdown -->
<div class="row g-4 mb-4">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-chart-pie me-2 text-primary"></i> Ringkasan Demografi Penduduk</h5>
                <a href="?page=penduduk" class="btn btn-sm btn-outline-primary rounded-pill">Lihat Semua</a>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <?php
                    $colors = ['primary', 'info', 'success'];
                    $i = 0;
                    foreach ($catStats as $label => $data):
                        $color = $colors[$i++];
                        ?>
                    <div class="col-md-4">
                        <div class="p-3 bg-light rounded-4 border-start border-4 border-<?php echo $color; ?>">
                            <h6 class="fw-bold mb-3">Penduduk <?php echo $label; ?></h6>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small text-muted">Total</span>
                                <span class="badge bg-<?php echo $color; ?> rounded-pill px-3"><?php echo number_format($data['total']); ?></span>
                            </div>
                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="d-flex align-items-center">
                                        <div class="p-2 bg-white rounded-circle me-2 shadow-sm text-primary" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-male"></i>
                                        </div>
                                        <div>
                                            <div class="small fw-bold"><?php echo number_format($data['L']); ?></div>
                                            <div class="x-small text-muted">Laki-laki</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center">
                                        <div class="p-2 bg-white rounded-circle me-2 shadow-sm text-danger" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-female"></i>
                                        </div>
                                        <div>
                                            <div class="small fw-bold"><?php echo number_format($data['P']); ?></div>
                                            <div class="x-small text-muted">Perempuan</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<style>.x-small { font-size: 0.7rem; }</style>

<!-- Mobile App Download -->
<div class="row mb-4 animate__animated animate__fadeInUp">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="card-body p-4 text-white">
                <div class="row align-items-center">
                    <div class="col-md-9">
                        <h4 class="fw-bold mb-2"><i class="fas fa-mobile-screen-button me-2"></i> SiBansos Desa Plus Mobile (Android)</h4>
                        <p class="opacity-75 mb-3">Tersedia untuk Android! Download aplikasi resmi untuk mempermudah pendaftaran usulan bantuan sosial, lengkap dengan fitur Foto Lokasi & GPS Accuracy.</p>
                        <div class="d-flex gap-2">
                            <a href="downloads/app-release.apk" class="btn btn-light rounded-pill px-4 fw-bold">
                                <i class="fas fa-download me-2 text-primary"></i> Unduh APK
                            </a>
                            <a href="?page=dokumentasi#mobile" class="btn btn-outline-light rounded-pill px-4">
                                <i class="fas fa-book me-2"></i> Tutorial Instalasi
                            </a>
                        </div>
                    </div>
                    <div class="col-md-3 text-end d-none d-md-block">
                        <i class="fas fa-rocket fa-5x opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Map View Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold"><i class="fas fa-map-marked-alt me-2 text-primary"></i> Sebaran Lokasi Usulan Bantuan (GPS)</h5>
                <div class="d-flex gap-2">
                    <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i> Pending</span>
                    <span class="badge bg-success"><i class="fas fa-check me-1"></i> Disetujui</span>
                </div>
            </div>
            <div class="card-body p-0">
                <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
                <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
                <div id="dashboard-map" style="height: 450px; z-index: 1;"></div>
            </div>
        </div>
    </div>
</div>

<?php
// Fetch all usulan with coordinates for the map
$stmtMap = $pdo->query('SELECT id, nama_lengkap, kategori_bantuan, status, latitude, longitude FROM ' . DB_PREFIX . 'usulan_bantuan WHERE latitude IS NOT NULL AND longitude IS NOT NULL');
$mapData = $stmtMap->fetchAll(PDO::FETCH_ASSOC);

// Fetch Village Center for default view
$stmtDesa = $pdo->query('SELECT latitude, longitude FROM ' . DB_PREFIX . 'desa_info LIMIT 1');
$desaLoc = $stmtDesa->fetch(PDO::FETCH_ASSOC);
$defLat = !empty($desaLoc['latitude']) ? $desaLoc['latitude'] : '-6.2088';
$defLng = !empty($desaLoc['longitude']) ? $desaLoc['longitude'] : '106.8456';
?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var map = L.map('dashboard-map').setView([<?php echo $defLat; ?>, <?php echo $defLng; ?>], 14);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        var points = <?php echo json_encode($mapData); ?>;
        
        points.forEach(function(p) {
            var color = p.status === 'approved' ? '#198754' : (p.status === 'rejected' ? '#dc3545' : '#ffc107');
            
            var customIcon = L.divIcon({
                className: 'custom-div-icon',
                html: `<div style="background-color:${color}; width: 12px; height: 12px; border-radius: 50%; border: 2px solid white; box-shadow: 0 0 5px rgba(0,0,0,0.3);"></div>`,
                iconSize: [12, 12],
                iconAnchor: [6, 6]
            });

            L.marker([p.latitude, p.longitude], {icon: customIcon}).addTo(map)
                .bindPopup(`
                    <div class="p-2">
                        <strong class="d-block mb-1">${p.nama_lengkap}</strong>
                        <span class="badge bg-light text-dark border mb-2">${p.kategori_bantuan}</span>
                        <div class="small text-muted mb-2">Status: <span class="fw-bold" style="color:${color}">${p.status.toUpperCase()}</span></div>
                        <a href="?page=bantuan&action=detail&id=${p.id}" class="btn btn-primary btn-sm w-100 py-1" style="font-size: 11px;">
                            <i class="fas fa-search me-1"></i> Detail Usulan
                        </a>
                    </div>
                `);
        });

        // If there are many points, fit them in view
        if (points.length > 0) {
            var group = new L.featureGroup(points.map(p => L.marker([p.latitude, p.longitude])));
            map.fitBounds(group.getBounds().pad(0.1));
        }
    });
</script>

<!-- Recent Activity / Shortcuts -->
<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Usulan Terbaru</h5>
                <a href="?page=bantuan" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <?php
                // Fetch recent usulan
                try {
                    $stmt = $pdo->query('SELECT * FROM ' . DB_PREFIX . 'usulan_bantuan ORDER BY created_at DESC LIMIT 5');
                    $recentUsulan = $stmt->fetchAll(PDO::FETCH_ASSOC);
                } catch (Exception $e) {
                    $recentUsulan = [];
                }
                ?>
                
                <?php if (empty($recentUsulan)): ?>
                    <div class="text-center py-5 text-muted">
                        <p>Belum ada usulan masuk.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Pemohon</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentUsulan as $r): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold"><?php echo htmlspecialchars($r['nama_lengkap']); ?></div>
                                        <div class="small text-muted"><?php echo htmlspecialchars($r['nik']); ?></div>
                                    </td>
                                    <td><?php echo ucwords(str_replace('_', ' ', $r['kategori_bantuan'])); ?></td>
                                    <td><span class="badge bg-secondary"><?php echo ucfirst($r['status']); ?></span></td>
                                    <td><?php echo date('d/m/y', strtotime($r['created_at'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 h-100 mb-4">
             <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold">Menu Cepat</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="?page=penduduk" class="btn btn-outline-primary text-start p-3">
                        <i class="fas fa-users me-2"></i> Data Penduduk
                    </a>
                    <a href="?page=bantuan" class="btn btn-outline-success text-start p-3">
                        <i class="fas fa-check-circle me-2"></i> Verifikasi Usulan
                    </a>
                    <a href="?page=berita_admin" class="btn btn-outline-info text-start p-3">
                        <i class="fas fa-newspaper me-2"></i> Kelola Berita
                    </a>
                    <a href="?page=galeri" class="btn btn-outline-warning text-start p-3">
                        <i class="fas fa-images me-2"></i> Galeri Kegiatan
                    </a>
                    <a href="?page=kontak&admin=1" class="btn btn-outline-danger text-start p-3">
                        <i class="fas fa-comments me-2"></i> Kontak & Saran
                    </a>
                </div>
            </div>
        </div>

        <!-- Legend and Stats Detail -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold">Legend & Statistik Usulan</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span><i class="fas fa-circle text-warning me-2"></i> Pending</span>
                        <span class="fw-bold"><?php echo $pendingUsulan; ?></span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: <?php echo $totalUsulan > 0 ? ($pendingUsulan / $totalUsulan * 100) : 0; ?>%"></div>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span><i class="fas fa-circle text-success me-2"></i> Disetujui</span>
                        <span class="fw-bold"><?php echo $approvedUsulan; ?></span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo $totalUsulan > 0 ? ($approvedUsulan / $totalUsulan * 100) : 0; ?>%"></div>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span><i class="fas fa-circle text-danger me-2"></i> Ditolak</span>
                        <span class="fw-bold"><?php echo $rejectedUsulan; ?></span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-danger" role="progressbar" style="width: <?php echo $totalUsulan > 0 ? ($rejectedUsulan / $totalUsulan * 100) : 0; ?>%"></div>
                    </div>
                </div>
                <hr>
                <div class="d-grid">
                    <a href="?page=laporan_usulan" class="btn btn-dark">
                        <i class="fas fa-file-pdf me-2"></i> Cetak Rekapitulasi (PDF)
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/layout_footer.php'; ?>
