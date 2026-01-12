<?php
// dashboard_user.php
// Specific Dashboard for "User Biasa"
// Features: Status checking, Proposal submission history

// Get User's Proposals
$userId = $_SESSION['user']['id'];
$userProposals = [];
try {
    $stmt = $pdo->prepare('SELECT * FROM ' . DB_PREFIX . 'usulan_bantuan WHERE user_id = ? ORDER BY created_at DESC LIMIT 5');
    $stmt->execute([$userId]);
    $userProposals = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    // Silent fail
}

include __DIR__ . '/layout_header.php';
?>

<!-- Hero Section - Focus on Usulan Bantuan -->
<div class="hero-section text-center text-white mb-5 p-5 rounded-4 shadow overflow-hidden position-relative" 
    style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.5)), url('assets/img/dashboard_hero.jpg'); background-size: cover; background-position: center;">
    
    <!-- Fallback if image doesn't exist, use gradient -->
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); z-index: -1;"></div>

    <h1 class="display-4 fw-bold mb-3">Layanan Bantuan Sosial Desa</h1>
    <p class="lead mb-4 mx-auto" style="max-width: 700px;">Kami hadir untuk membantu menjembatani kebutuhan Anda dengan program bantuan pemerintah. Sampaikan usulan Anda secara transparan dan mudah.</p>
    
    <div class="d-flex justify-content-center gap-3">
        <a href="?page=usulan" class="btn btn-light btn-lg text-primary fw-bold px-5 shadow-sm rounded-pill">
            <i class="fas fa-hand-holding-heart me-2"></i> Ajukan Usulan Sekarang
        </a>
        <a href="?page=cek_bansos" class="btn btn-outline-light btn-lg fw-bold px-5 rounded-pill">
            <i class="fas fa-search me-2"></i> Cek Status Penerima
        </a>
    </div>
</div>

<!-- Main Content Grid -->
<div class="row g-4">
    
    <!-- Left Column: Status & Services -->
    <div class="col-lg-8">
        
        <!-- Quick Stats / Status Cards -->
        <div class="row mb-4">
            <div class="col-md-6 mb-3 mb-md-0">
                <div class="card h-100 border-0 shadow-sm rounded-4 zoom-effect">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="bg-primary text-white rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-file-invoice"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Pengajuan Saya</h5>
                            <h3 class="mb-0 text-primary"><?php echo count($userProposals); ?> <small class="text-muted fs-6">Usulan</small></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 zoom-effect">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="bg-success text-white rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Status Terakhir</h5>
                            <?php
                            $lastStatus = !empty($userProposals) ? 'Sedang Ditinjau' : '-';
                            $statusColor = !empty($userProposals) ? 'text-info' : 'text-muted';
                            ?>
                            <h3 class="mb-0 <?php echo $statusColor; ?>" style="font-size: 1.5rem;"><?php echo $lastStatus; ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Berita & Informasi Desa -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold"><i class="fas fa-newspaper me-2 text-primary"></i>Berita & Informasi Terbaru</h5>
                <a href="?page=berita" class="btn btn-sm btn-link text-decoration-none">Lihat Semua</a>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Placeholder News Item 1 -->
                    <div class="col-md-6">
                        <div class="card border-0 h-100 shadow-sm">
                            <img src="https://via.placeholder.com/400x200" class="card-img-top rounded-top-3" alt="Berita 1">
                            <div class="card-body">
                                <span class="badge bg-primary mb-2">Berita</span>
                                <h6 class="card-title fw-bold">Penyaluran BLT Dana Desa Bulan Ini</h6>
                                <p class="card-text small text-muted">Jadwal penyaluran BLT Dana Desa akan dilaksanakan pada tanggal...</p>
                                <a href="#" class="stretched-link"></a>
                            </div>
                        </div>
                    </div>
                     <!-- Placeholder News Item 2 -->
                     <div class="col-md-6">
                        <div class="card border-0 h-100 shadow-sm">
                            <img src="https://via.placeholder.com/400x200" class="card-img-top rounded-top-3" alt="Berita 2">
                            <div class="card-body">
                                <span class="badge bg-info mb-2">Info</span>
                                <h6 class="card-title fw-bold">Update Data Penerima Bantuan</h6>
                                <p class="card-text small text-muted">Masyarakat diminta untuk memverifikasi data kependudukan...</p>
                                <a href="#" class="stretched-link"></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Dokumentasi -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold"><i class="fas fa-images me-2 text-primary"></i>Dokumentasi Kegiatan</h5>
                <a href="?page=dokumentasi" class="btn btn-sm btn-link text-decoration-none">Lihat Galeri</a>
            </div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-4">
                        <img src="https://via.placeholder.com/300x300" class="img-fluid rounded shadow-sm" alt="Dok 1">
                    </div>
                    <div class="col-4">
                        <img src="https://via.placeholder.com/300x300" class="img-fluid rounded shadow-sm" alt="Dok 2">
                    </div>
                    <div class="col-4">
                        <img src="https://via.placeholder.com/300x300" class="img-fluid rounded shadow-sm" alt="Dok 3">
                    </div>
                </div>
            </div>
        </div>

        <!-- Update Desil Info -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
            <div class="row g-0">
                <div class="col-md-4 bg-primary d-flex align-items-center justify-content-center p-4">
                    <i class="fas fa-home-user fa-5x text-white opacity-50"></i>
                </div>
                <div class="col-md-8">
                    <div class="card-body p-4">
                        <h5 class="fw-bold text-dark mb-2">Update Data Desil (Kemiskinan)</h5>
                        <p class="small text-muted mb-3">Bantu pemerintah desa memvalidasi tingkat kesejahteraan keluarga Anda melalui survey mandiri yang transparan.</p>
                        <ul class="list-unstyled small mb-3">
                            <li><i class="fas fa-check-circle text-success me-2"></i> Tingkatkan akurasi data bantuan</li>
                            <li><i class="fas fa-check-circle text-success me-2"></i> Transparan & Mudah diakses</li>
                            <li><i class="fas fa-exclamation-circle text-warning me-2"></i> Dibuka tgl 1-8 setiap bulan</li>
                        </ul>
                        <a href="?page=update_desil" class="btn btn-primary rounded-pill px-4 shadow-sm">
                            Mulai Survey Mandiri <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Peta Lokasi Usulan Saya -->
        <?php
        $userMapData = [];
        foreach ($userProposals as $up) {
            if (!empty($up['latitude']) && !empty($up['longitude'])) {
                $userMapData[] = $up;
            }
        }
        ?>
        <?php if (!empty($userMapData)): ?>
        <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold"><i class="fas fa-map-marked-alt me-2 text-primary"></i>Lokasi Rumah Usulan Saya</h5>
            </div>
            <div class="card-body p-0">
                <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
                <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
                <div id="user-map" style="height: 300px; z-index: 1;"></div>
            </div>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    var userPoints = <?php echo json_encode($userMapData); ?>;
                    var map = L.map('user-map').setView([userPoints[0].latitude, userPoints[0].longitude], 15);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap contributors'
                    }).addTo(map);

                    userPoints.forEach(function(p) {
                        L.marker([p.latitude, p.longitude]).addTo(map)
                            .bindPopup('<b>' + p.kode_usulan + '</b><br>' + p.kategori_bantuan);
                    });
                });
            </script>
        </div>
        <?php endif; ?>

    </div>

    <!-- Right Column: History & Sidebar Widgets -->
    <div class="col-lg-4">
        
        <!-- Riwayat Simple -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold"><i class="fas fa-history me-2 text-primary"></i>Riwayat Pengajuan</h5>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php if (empty($userProposals)): ?>
                        <div class="text-center py-4 text-muted">
                            <small>Belum ada riwayat.</small>
                        </div>
                    <?php else: ?>
                        <?php foreach ($userProposals as $p): ?>
                        <div class="list-group-item px-4 py-3 border-0 border-bottom">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <h6 class="mb-0 fw-bold">#<?php echo htmlspecialchars($p['kode_usulan']); ?></h6>
                                <span class="badge bg-secondary rounded-pill" style="font-size: 0.7rem;"><?php echo date('d/m/y', strtotime($p['created_at'])); ?></span>
                            </div>
                            <div class="small text-muted mb-2"><?php echo ucwords(str_replace('_', ' ', $p['kategori_bantuan'])); ?></div>
                            <?php
                            // USER REQUEST: Hide actual status (approved/rejected) and only show "Sedang Ditinjau oleh Tim Pusat"
                            // We will map all statuses to a generic message or keep it simple.
                            $statusLabel = 'Sedang Ditinjau oleh Tim Pusat';
                            $statusClass = 'bg-info text-white';
                            ?>
                            <span class="badge <?php echo $statusClass; ?> rounded-1 w-100"><?php echo $statusLabel; ?></span>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-footer bg-white border-0 text-center pb-3">
                <a href="?page=usulan&action=history" class="btn btn-sm btn-outline-primary w-100 rounded-pill">Lihat Selengkapnya</a>
            </div>
        </div>

        <!-- Info Card -->
        <div class="card border-0 shadow-sm rounded-4 text-white p-4" style="background: linear-gradient(45deg, #11998e, #38ef7d);">
            <h5 class="fw-bold mb-3"><i class="fas fa-headset me-2"></i>Butuh Bantuan?</h5>
            <p class="small mb-4">Jika Anda mengalami kesulitan dalam menggunakan sistem ini, silakan hubungi operator desa.</p>
            <a href="https://wa.me/" class="btn btn-light text-success fw-bold w-100 rounded-pill">
                <i class="fab fa-whatsapp me-2"></i> Chat WhatsApp
            </a>
        </div>

    </div>
</div>

<style>
    .zoom-effect {
        transition: transform 0.3s ease;
    }
    .zoom-effect:hover {
        transform: translateY(-5px);
    }
</style>

<?php include __DIR__ . '/layout_footer.php'; ?>
