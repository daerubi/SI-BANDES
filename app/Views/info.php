<?php include __DIR__ . '/layout_header.php'; ?>
<?php
// Fetch Desa Info for Map
$stmt = $pdo->query('SELECT * FROM ' . DB_PREFIX . 'desa_info LIMIT 1');
$desa = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch Population Stats
$totalPenduduk = $pdo->query('SELECT COUNT(*) FROM ' . DB_PREFIX . 'penduduk')->fetchColumn();
$totalLaki = $pdo->query('SELECT COUNT(*) FROM ' . DB_PREFIX . "penduduk WHERE jenis_kelamin = 'L'")->fetchColumn();
$totalPerempuan = $pdo->query('SELECT COUNT(*) FROM ' . DB_PREFIX . "penduduk WHERE jenis_kelamin = 'P'")->fetchColumn();

// Fetch Category Stats
$catStats = [];
try {
    $categories = [
        'Dasar (Umum)' => '1=1',
        'Usulan Bantuan' => 'nik IN (SELECT nik FROM ' . DB_PREFIX . 'usulan_bantuan)',
        'Penerima Bantuan' => 'nik IN (SELECT nik FROM ' . DB_PREFIX . "usulan_bantuan WHERE status IN ('disetujui', 'selesai'))"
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
?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<style>
    #village-map { height: 400px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border: 4px solid white; }
    .info-card { transition: transform 0.3s ease; }
    .info-card:hover { transform: translateY(-5px); }
</style>

<div class="row mb-5 animate__animated animate__fadeIn">
    <div class="col-md-12">
        <h3 class="fw-bold text-dark ls-tight"><i class="fas fa-info-circle me-2 text-primary"></i> Informasi Desa</h3>
        <p class="text-muted">Profil lengkap dan lokasi geografis kantor desa.</p>
    </div>
</div>

<div class="row g-4 animate__animated animate__fadeInUp">
    <!-- Profil Section -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0 fw-bold"><i class="fas fa-landmark me-2"></i> Profil SI-BANDES</h5>
            </div>
            <div class="card-body p-4">
                <p class="lead">SI-BANDES (Sistem Informasi Bantuan Desa) adalah solusi digital terpadu untuk pengelolaan bantuan sosial yang transparan.</p>
                <div class="mt-4">
                    <h6 class="fw-bold text-primary mb-3">Tentang Sistem:</h6>
                    <p>Platform ini dirancang untuk mempermudah masyarakat dalam mengajukan usulan bantuan dan memungkinkan pemerintah desa melakukan verifikasi data secara akurat dan tepat sasaran.</p>
                </div>
                
                <hr class="my-4">
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 h-100 info-card">
                            <h6 class="fw-bold mb-2 text-primary"><i class="fas fa-envelope me-2"></i> Email Resmi</h6>
                            <p class="mb-0 small"><?php echo htmlspecialchars($desa['email'] ?? 'support@desabansos.id'); ?></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 h-100 info-card">
                            <h6 class="fw-bold mb-2 text-success"><i class="fas fa-map-marked-alt me-2"></i> Alamat Kantor</h6>
                            <p class="mb-0 small"><?php echo htmlspecialchars($desa['alamat_kantor'] ?? 'Kantor Desa'); ?>, <?php echo htmlspecialchars($desa['kecamatan'] ?? '-'); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Map Section -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
            <div class="card-header bg-dark text-white py-3">
                <h5 class="mb-0 fw-bold"><i class="fas fa-map-marker-alt me-2 text-danger"></i> Lokasi Kantor Desa</h5>
            </div>
            <div class="card-body p-3">
                <?php if (!empty($desa['latitude']) && !empty($desa['longitude'])): ?>
                    <div id="village-map"></div>
                    <div class="mt-3 text-center">
                        <a href="https://www.google.com/maps?q=<?php echo $desa['latitude']; ?>,<?php echo $desa['longitude']; ?>" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-4">
                            <i class="fab fa-google me-2"></i> Buka di Google Maps
                        </a>
                    </div>
                <?php else: ?>
                    <div class="d-flex flex-column align-items-center justify-content-center h-100 py-5 text-muted">
                        <i class="fas fa-map-signs fa-3x mb-3 opacity-25"></i>
                        <p>Lokasi belum ditentukan oleh Admin.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Population Summary Section -->
<div class="row mt-5 animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
    <div class="col-md-12 mb-4 text-center">
        <h3 class="fw-bold text-dark mb-1">Data Kependudukan Desa</h3>
        <p class="text-muted">Ringkasan demografi penduduk Desa <?php echo htmlspecialchars($desa['nama_desa'] ?? ''); ?> berdasarkan sistem.</p>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 info-card text-center h-100" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);">
            <div class="stats-icon bg-primary text-white mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 70px; height: 70px; font-size: 1.8rem; box-shadow: 0 10px 20px rgba(13, 110, 253, 0.2);">
                <i class="fas fa-users"></i>
            </div>
            <h2 class="fw-bold mb-1"><?php echo number_format($totalPenduduk); ?></h2>
            <div class="text-uppercase small fw-bold text-muted letter-spacing-1">Total Penduduk</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 info-card text-center h-100" style="background: linear-gradient(135deg, #e0f2f1 0%, #80cbc4 100%);">
            <div class="stats-icon bg-success text-white mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 70px; height: 70px; font-size: 1.8rem; box-shadow: 0 10px 20px rgba(25, 135, 84, 0.2);">
                <i class="fas fa-male"></i>
            </div>
            <h2 class="fw-bold mb-1"><?php echo number_format($totalLaki); ?></h2>
            <div class="text-uppercase small fw-bold text-muted letter-spacing-1">Laki-laki</div>
            <div class="small text-dark opacity-50"><?php echo $totalPenduduk > 0 ? round(($totalLaki / $totalPenduduk) * 100, 1) : 0; ?>% dari total</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 info-card text-center h-100" style="background: linear-gradient(135deg, #fce4ec 0%, #f48fb1 100%);">
            <div class="stats-icon bg-danger text-white mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 70px; height: 70px; font-size: 1.8rem; box-shadow: 0 10px 20px rgba(220, 53, 69, 0.2);">
                <i class="fas fa-female"></i>
            </div>
            <h2 class="fw-bold mb-1"><?php echo number_format($totalPerempuan); ?></h2>
            <div class="text-uppercase small fw-bold text-muted letter-spacing-1">Perempuan</div>
            <div class="small text-dark opacity-50"><?php echo $totalPenduduk > 0 ? round(($totalPerempuan / $totalPenduduk) * 100, 1) : 0; ?>% dari total</div>
        </div>
    </div>
</div>

<!-- Detailed Category Breakdown Section -->
<div class="row mt-4 animate__animated animate__fadeInUp" style="animation-delay: 0.3s;">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mt-2">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-dark text-white text-center">
                        <tr>
                            <th class="py-3 ps-4 text-start">Kategori Data</th>
                            <th class="py-3">Laki-laki (L)</th>
                            <th class="py-3">Perempuan (P)</th>
                            <th class="py-3 pe-4">Total Keseluruhan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($catStats as $label => $data): ?>
                        <tr>
                            <td class="ps-4 fw-bold text-dark py-3"><i class="fas fa-circle text-primary me-2 shadow-sm" style="font-size: 8px;"></i> <?php echo $label; ?></td>
                            <td class="text-center text-primary fw-medium"><?php echo number_format($data['L']); ?> Jiwa</td>
                            <td class="text-center text-danger fw-medium"><?php echo number_format($data['P']); ?> Jiwa</td>
                            <td class="text-center pe-4 font-monospace fw-bold h5 mb-0 text-success"><?php echo number_format($data['total']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="text-center mt-3 text-muted small italic">
            <i class="fas fa-history me-1"></i> Data diupdate secara berkala sesuai perkembangan administrasi desa.
        </div>
    </div>
</div>

<?php if (!empty($desa['latitude']) && !empty($desa['longitude'])): ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var lat = <?php echo $desa['latitude']; ?>;
        var lng = <?php echo $desa['longitude']; ?>;
        var zoom = <?php echo $desa['map_zoom'] ?? 15; ?>;
        var map = L.map('village-map').setView([lat, lng], zoom);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        L.marker([lat, lng]).addTo(map)
            .bindPopup('<b>Kantor Desa <?php echo htmlspecialchars($desa['nama_desa'] ?? ''); ?></b><br><?php echo htmlspecialchars($desa['alamat_kantor'] ?? ''); ?>')
            .openPopup();
    });
</script>
<?php endif; ?>
<?php include __DIR__ . '/layout_footer.php'; ?>
