<?php include __DIR__ . '/layout_header.php'; ?>
<?php
// Fetch Desa Info for Map
$stmt = $pdo->query('SELECT * FROM ' . DB_PREFIX . 'desa_info LIMIT 1');
$desa = $stmt->fetch(PDO::FETCH_ASSOC);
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
