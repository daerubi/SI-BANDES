<?php
// Usulan Form View
$msg = '';
$errorMsg = '';
if (isset($_GET['success'])) {
    $msg = 'Usulan berhasil dikirim!';
} elseif (isset($_GET['error'])) {
    if ($_GET['error'] === 'duplicate') {
        $errorMsg = 'Gagal: Usulan dengan NIK, Nama, dan KK tersebut sudah pernah diajukan.';
    } elseif ($_GET['error'] === 'not_found') {
        $errorMsg = 'NIK/Nama Anda tidak terdaftar sebagai penduduk desa ini. Silakan update data diri Anda ke kantor desa terlebih dahulu.';
    } elseif ($_GET['error'] === 'missing_files') {
        $errorMsg = 'Gagal: Anda harus mengupload Foto KTP, KK, dan Foto Rumah (Depan).';
    } else {
        $errorMsg = 'Terjadi kesalahan saat mengirim usulan.';
    }
}

// Handle History View
if (isset($_GET['action']) && $_GET['action'] === 'history') {
    $userId = $_SESSION['user']['id'];
    $stmt = $pdo->prepare('SELECT * FROM ' . DB_PREFIX . 'usulan_bantuan WHERE user_id = ? ORDER BY tanggal_usulan DESC');
    $stmt->execute([$userId]);
    $history = $stmt->fetchAll(PDO::FETCH_ASSOC);

    include __DIR__ . '/layout_header.php';
    ?>
    <div class="row mb-4">
        <div class="col-12">
            <a href="?page=dashboard" class="btn btn-outline-secondary rounded-pill px-4 mb-3"><i class="fas fa-arrow-left me-2"></i> Kembali ke Dashboard</a>
            <h3 class="fw-bold"><i class="fas fa-history me-2 text-primary"></i> Riwayat Usulan Saya</h3>
        </div>
    </div>

    <?php if (empty($history)): ?>
        <div class="card border-0 shadow-sm rounded-4 text-center py-5">
            <div class="card-body">
                <i class="fas fa-inbox fa-4x text-light mb-3"></i>
                <h5>Belum ada usulan yang dikirim</h5>
                <a href="?page=usulan" class="btn btn-primary mt-2 rounded-pill px-4">Ajukan Sekarang</a>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php
            foreach ($history as $row):
                // USER REQUEST: Hide actual status and only show generic "Sedang Ditinjau"
                $statusLabel = 'Sedang Ditinjau oleh Tim Pusat';
                $statusColor = 'info';  // Uniform color
                ?>
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden hover-card transition-all">
                    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                        <span class="badge bg-<?php echo $statusColor; ?> rounded-pill"><?php echo $statusLabel; ?></span>
                        <small class="text-muted"><?php echo date('d/m/Y', strtotime($row['tanggal_usulan'])); ?></small>
                    </div>
                    <div class="card-body">
                        <h5 class="fw-bold text-dark mb-1">#<?php echo $row['kode_usulan']; ?></h5>
                        <div class="mb-3"><span class="badge bg-soft-info text-info border border-info rounded-pill px-2"><?php echo ucfirst(str_replace('_', ' ', $row['kategori_bantuan'])); ?></span></div>
                        
                        <!-- Visual Viewer -->
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="x-small text-muted text-uppercase d-block mb-1">KTP</label>
                                <img src="uploads/<?php echo $row['file_ktp']; ?>" class="img-fluid rounded border shadow-sm img-viewer" data-caption="KTP" style="height: 60px; width: 100%; object-fit: cover;" onerror="this.src='https://placehold.co/100x60?text=No+Img'">
                            </div>
                            <div class="col-6">
                                <label class="x-small text-muted text-uppercase d-block mb-1">Rumah</label>
                                <img src="uploads/<?php echo $row['foto_rumah_depan']; ?>" class="img-fluid rounded border shadow-sm img-viewer" data-caption="Foto Rumah" style="height: 60px; width: 100%; object-fit: cover;" onerror="this.src='https://placehold.co/100x60?text=No+Img'">
                            </div>
                        </div>

                        <p class="text-muted small mb-0 ls-tight" style="height: 40px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                            <?php echo htmlspecialchars($row['deskripsi_kebutuhan']); ?>
                        </p>
                    </div>
                    <?php if (!empty($row['catatan_admin'])): ?>
                    <div class="card-footer bg-light border-top-0 p-3">
                        <small class="d-block text-uppercase fw-bold text-dark x-small mb-1">Catatan Admin:</small>
                        <div class="small text-danger fst-italic"><?php echo htmlspecialchars($row['catatan_admin']); ?></div>
                    </div>
                    <?php endif; ?>
                    <div class="card-footer bg-white border-top-0 p-3 pt-0">
                         <a href="?page=bantuan&action=detail&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary w-100 rounded-pill">Lihat Detail Lengkap</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php
    include __DIR__ . '/layout_footer.php';
    exit;
}
?>
<?php include __DIR__ . '/layout_header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card border-0 shadow-lg rounded-4">
            <div class="card-header bg-white border-0 py-4">
                <h3 class="fw-bold mb-0 text-primary"><i class="fas fa-hand-holding-heart me-2"></i> Form Usulan Bantuan
                    Sosial</h3>
                <p class="text-muted mb-0">Silakan isi data diri dan upload dokumen yang diperlukan.</p>
            </div>
            <div class="card-body p-4">

                <?php if ($msg): ?>
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3">
                        <i class="fas fa-check-circle me-2"></i> <?php echo $msg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if ($errorMsg): ?>
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3">
                        <i class="fas fa-exclamation-triangle me-2"></i> <?php echo $errorMsg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form id="usulanForm" action="?page=usulan" method="POST" enctype="multipart/form-data">
                    <h5 class="mb-3 text-secondary border-bottom pb-2">1. Data Diri Pengusul</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control rounded-3" required
                                value="<?php echo $_SESSION['user']['nama_lengkap'] ?? ''; ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">NIK (16 Digit)</label>
                            <input type="number" name="nik" class="form-control rounded-3" required maxlength="16">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No. KK (16 Digit)</label>
                            <input type="number" name="no_kk" class="form-control rounded-3" required maxlength="16">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select rounded-3" required>
                                <option value="">- Pilih -</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status Perkawinan</label>
                            <select name="status_perkawinan" class="form-select rounded-3" required>
                                <option value="">- Pilih -</option>
                                <option value="belum_kawin">Belum Kawin</option>
                                <option value="kawin">Kawin</option>
                                <option value="cerai_hidup">Cerai Hidup</option>
                                <option value="cerai_mati">Cerai Mati</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control rounded-3" rows="3" required
                                placeholder="Jalan, RT/RW, Dusun..."></textarea>
                        </div>
                    </div>

                    <h5 class="mb-3 mt-5 text-secondary border-bottom pb-2">2. Jenis Bantuan</h5>
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Kategori Usulan</label>
                            <select name="kategori" class="form-select rounded-3" required>
                                <?php
                                $stmtCfg = $pdo->query('SELECT config_value FROM ' . DB_PREFIX . 'system_config WHERE config_key = "usulan_categories"');
                                $enabledCatsJson = $stmtCfg->fetchColumn();
                                $enabledCats = json_decode($enabledCatsJson ?: '[]', true);
                                if (empty($enabledCats)) {
                                    $enabledCats = ['ekonomi', 'kesehatan', 'disabilitas', 'lansia', 'rentan', 'stunting', 'rumah_ibadah', 'guru_ngaji', 'fisik_umum', 'bencana_alam', 'pendidikan', 'lainnya'];
                                }

                                $allCats = [
                                    'ekonomi' => 'Bantuan Ekonomi / Sembako',
                                    'kesehatan' => 'Bantuan Kesehatan',
                                    'disabilitas' => 'Disabilitas',
                                    'lansia' => 'Lansia',
                                    'rentan' => 'Rentan (Kurang Mampu)',
                                    'stunting' => 'Stunting (Balita)',
                                    'rumah_ibadah' => 'Renovasi Rumah Ibadah',
                                    'guru_ngaji' => 'Insentif Guru Ngaji',
                                    'fisik_umum' => 'Fisik Umum (Jalan/Jembatan)',
                                    'bencana_alam' => 'Korban Bencana Alam',
                                    'pendidikan' => 'Beasiswa Pendidikan',
                                    'lainnya' => 'Lainnya'
                                ];

                                foreach ($allCats as $key => $label) {
                                    if (in_array($key, $enabledCats)) {
                                        echo "<option value=\"$key\">$label</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Deskripsi Kebutuhan</label>
                            <textarea name="deskripsi" id="deskripsiEditor" class="form-control rounded-3" rows="3" required
                                placeholder="Jelaskan detail kondisi dan kebutuhan..."></textarea>
                            
                            <!-- Summernote Editor (Free, No API Key) -->
                            <!-- jQuery first (required for Summernote) -->
                            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                            <!-- Summernote CSS/JS -->
                            <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
                            <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
                            
                            <script>
                                $(document).ready(function() {
                                    $('#deskripsiEditor').summernote({
                                        placeholder: 'Jelaskan detail kondisi dan kebutuhan...',
                                        tabsize: 2,
                                        height: 200,
                                        toolbar: [
                                          ['style', ['style']],
                                          ['font', ['bold', 'underline', 'clear']],
                                          ['color', ['color']],
                                          ['para', ['ul', 'ol', 'paragraph']],
                                          ['table', ['table']],
                                          ['insert', ['link']],
                                          ['view', ['fullscreen', 'codeview', 'help']]
                                        ]
                                    });
                                });
                            </script>
                        </div>
                    </div>

                    <h5 class="mb-3 mt-5 text-secondary border-bottom pb-2">3. Lokasi Rumah (GPS)</h5>
                    <div class="alert alert-warning py-2 small">
                        <i class="fas fa-map-marker-alt me-1"></i> Silakan klik pada peta tepat di lokasi rumah Anda untuk memudahkan verifikasi lapangan.
                    </div>
                    
                    <?php
                    // Fetch Village Center for default view
                    $stmtDesa = $pdo->query('SELECT latitude, longitude FROM ' . DB_PREFIX . 'desa_info LIMIT 1');
                    $desaLoc = $stmtDesa->fetch(PDO::FETCH_ASSOC);
                    $defLat = !empty($desaLoc['latitude']) ? $desaLoc['latitude'] : '-6.2088';
                    $defLng = !empty($desaLoc['longitude']) ? $desaLoc['longitude'] : '106.8456';
                    ?>
                    
                    <!-- Leaflet Map Dependencies -->
                    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
                    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
                    
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <small class="text-muted">Geser pin untuk akurasi lebih baik.</small>
                        <button type="button" id="btn-locate-me" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-crosshairs me-1"></i> Lokasi Saya
                        </button>
                    </div>
                    
                    <div id="map-picker" class="border rounded-4 mb-3" style="height: 350px; width: 100%; background: #e0e0e0;"></div>
                    
                    <!-- Initialize Map IMMEDIATELY After Container -->
                    <script>
                    (function() {
                        console.log('[USULAN-MAP] Script started');
                        
                        // Wait short moment for CSS to apply
                        setTimeout(function() {
                            try {
                                console.log('[USULAN-MAP] Checking Leaflet...', typeof L);
                                
                                if (typeof L === 'undefined') {
                                    console.error('[USULAN-MAP] Leaflet not loaded!');
                                    document.getElementById('map-picker').innerHTML = '<div class="d-flex align-items-center justify-content-center h-100 text-danger"><i class="fas fa-exclamation-triangle me-2"></i> Gagal memuat peta. Refresh halaman.</div>';
                                    return;
                                }
                                
                                // Fix Leaflet icon paths
                                delete L.Icon.Default.prototype._getIconUrl;
                                L.Icon.Default.mergeOptions({
                                    iconRetinaUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon-2x.png',
                                    iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
                                    shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
                                });
                                
                                console.log('[USULAN-MAP] Initializing map...');
                                
                                // Create map
                                window.usulanMap = L.map('map-picker').setView([<?php echo $defLat; ?>, <?php echo $defLng; ?>], 15);
                                window.usulanMarker = null;
                                
                                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                    attribution: '&copy; OpenStreetMap',
                                    maxZoom: 19
                                }).addTo(window.usulanMap);
                                
                                console.log('[USULAN-MAP] Map created successfully!');
                                
                                // Click handler
                                window.usulanMap.on('click', function(e) {
                                    console.log('[USULAN-MAP] Map clicked:', e.latlng);
                                    updateMapCoords(e.latlng.lat, e.latlng.lng);
                                });
                                
                                // Function to update coordinates
                                window.updateMapCoords = function(lat, lng) {
                                    document.getElementById('lat').value = parseFloat(lat).toFixed(7);
                                    document.getElementById('lng').value = parseFloat(lng).toFixed(7);
                                    
                                    if (window.usulanMarker) {
                                        window.usulanMarker.setLatLng([lat, lng]);
                                    } else {
                                        window.usulanMarker = L.marker([lat, lng], {draggable: true}).addTo(window.usulanMap);
                                        window.usulanMarker.on('dragend', function(e) {
                                            var pos = window.usulanMarker.getLatLng();
                                            window.updateMapCoords(pos.lat, pos.lng);
                                        });
                                    }
                                    window.usulanMap.setView([lat, lng], 17);
                                };
                                
                                // GPS Button Handler
                                document.getElementById('btn-locate-me').addEventListener('click', function() {
                                    console.log('[USULAN-MAP] GPS button clicked');
                                    if (navigator.geolocation) {
                                        console.log('[USULAN-MAP] Requesting geolocation...');
                                        navigator.geolocation.getCurrentPosition(
                                            function(pos) {
                                                console.log('[USULAN-MAP] GPS Success:', pos.coords.latitude, pos.coords.longitude);
                                                window.updateMapCoords(pos.coords.latitude, pos.coords.longitude);
                                            },
                                            function(err) {
                                                console.error('[USULAN-MAP] GPS Error:', err);
                                                alert('Tidak dapat mengakses GPS.\n\nPastikan:\n1. Izin lokasi diberikan\n2. GPS aktif\n\nError: ' + err.message);
                                            },
                                            { enableHighAccuracy: true, timeout: 10000 }
                                        );
                                    } else {
                                        alert('Browser tidak mendukung GPS!');
                                    }
                                });
                                
                            } catch(e) {
                                console.error('[USULAN-MAP] Error:', e);
                                document.getElementById('map-picker').innerHTML = '<div class="d-flex align-items-center justify-content-center h-100 text-danger"><i class="fas fa-exclamation-triangle me-2"></i> Error: ' + e.message + '</div>';
                            }
                        }, 200);
                    })();
                    </script>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Latitude</label>
                            <input type="text" name="latitude" id="lat" class="form-control bg-light" readonly required placeholder="Klik pada peta...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Longitude</label>
                            <input type="text" name="longitude" id="lng" class="form-control bg-light" readonly required placeholder="Klik pada peta...">
                        </div>
                    </div>

                    <h5 class="mb-3 mt-5 text-secondary border-bottom pb-2">4. Upload Dokumen</h5>
                    <div class="alert alert-info py-2 d-flex align-items-center">
                        <i class="fas fa-mobile-alt me-3 fa-2x text-primary"></i>
                        <small>Fitur Android Aktif: Foto akan <b>dikompres</b>, <b>Geotagging</b> (GPS) otomatis, dan <b>OCR Scanner</b> untuk membaca NIK KTP.</small>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Foto KTP (Wajib)</label>
                            <input type="file" id="inputKTP" class="form-control rounded-3" accept="image/*" required>
                            <input type="hidden" name="file_ktp_base64" id="base64KTP">
                            
                            <!-- OCR Progress -->
                            <div id="ocrStatus" class="mt-2 d-none">
                                <div class="progress" style="height: 10px;">
                                    <div id="ocrBar" class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: 0%"></div>
                                </div>
                                <small id="ocrText" class="text-muted" style="font-size: 10px;">Menscan KTP (OCR)...</small>
                            </div>

                            <div class="preview-container mt-2 d-none">
                                <img src="" id="prevKTP" class="img-thumbnail shadow-sm" style="max-height: 120px;">
                                <div id="ocrResult" class="mt-1 small fw-bold text-success d-none">
                                    <i class="fas fa-check-circle"></i> NIK Terdeteksi: <span id="detectedNIK"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Foto Kartu Keluarga (Wajib)</label>
                            <input type="file" name="file_kk" class="form-control rounded-3" accept="image/*,application/pdf" required>
                            <div class="form-text">Bisa berupa Gambar atau PDF.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Foto Rumah Tampak Depan</label>
                            <input type="file" id="inputDepan" class="form-control rounded-3" accept="image/*" required>
                            <input type="hidden" name="foto_depan_base64" id="base64Depan">
                            <div class="preview-container mt-2 d-none">
                                <img src="" id="prevDepan" class="img-thumbnail" style="max-height: 120px;">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Foto Rumah Tampak Dalam</label>
                            <input type="file" id="inputDalam" class="form-control rounded-3" accept="image/*">
                            <input type="hidden" name="foto_dalam_base64" id="base64Dalam">
                            <div class="preview-container mt-2 d-none">
                                <img src="" id="prevDalam" class="img-thumbnail" style="max-height: 120px;">
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 text-end">
                        <button type="submit" class="btn btn-primary btn-lg px-5 rounded-pill shadow">
                            <i class="fas fa-paper-plane me-2"></i> KIRIM USULAN
                        </button>
                    </div>

                </form>

                <!-- Photo Editor Modal -->
                <div class="modal fade" id="editorModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title"><i class="fas fa-crop-alt me-2"></i> Sesuaikan Foto</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body p-0">
                                <div class="img-container" style="max-height: 500px; overflow: hidden; background: #eee;">
                                    <img id="editorImage" src="" style="width: 100%;">
                                </div>
                            </div>
                            <div class="modal-footer justify-content-between">
                                <div class="btn-group">
                                    <button type="button" class="btn btn-outline-secondary" onclick="cropper.rotate(-90)" title="Putar Kiri"><i class="fas fa-undo"></i></button>
                                    <button type="button" class="btn btn-outline-secondary" onclick="cropper.rotate(90)" title="Putar Kanan"><i class="fas fa-redo"></i></button>
                                    <button type="button" class="btn btn-outline-secondary" onclick="flipPhoto('h')" title="Balik Horizontal"><i class="fas fa-arrows-alt-h"></i></button>
                                    <button type="button" class="btn btn-outline-secondary" onclick="flipPhoto('v')" title="Balik Vertikal"><i class="fas fa-arrows-alt-v"></i></button>
                                </div>
                                <div>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="button" class="btn btn-primary px-4" id="saveCrop">Gunakan Foto Ini</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php
                // PHP block was already moved up, this is now in the JavaScript section
                ?>

                <script>
                    let cropper;
                    let currentInputId, currentPreviewId, currentHiddenId;
                    const editorModal = new bootstrap.Modal(document.getElementById('editorModal'));
                    const editorImage = document.getElementById('editorImage');
                    let map, marker; // Global for MobileBridge

                    // Helper to update Inputs and Map Marker
                    function updateInputs(lat, lng) {
                        console.log('updateInputs called:', lat, lng);
                        document.getElementById('lat').value = parseFloat(lat).toFixed(7);
                        document.getElementById('lng').value = parseFloat(lng).toFixed(7);
                        if (map) {
                            const newLatLng = [lat, lng];
                            if (marker) {
                                marker.setLatLng(newLatLng);
                            } else {
                                marker = L.marker(newLatLng, {draggable: true}).addTo(map);
                                marker.on('dragend', function(event) {
                                    var position = marker.getLatLng();
                                    document.getElementById('lat').value = position.lat.toFixed(7);
                                    document.getElementById('lng').value = position.lng.toFixed(7);
                                });
                            }
                            map.setView(newLatLng, 17);
                        } else {
                            console.warn('Map not initialized yet');
                        }
                    }

                    // --- POLYFILL FOR WEB (GPS & OCR) ---
                    if (typeof MobileBridge === 'undefined') {
                        window.MobileBridge = {
                            autoFillGPS: function(latId, lngId) {
                                console.log('autoFillGPS called');
                                if (navigator.geolocation) {
                                     console.log('Requesting geolocation...');
                                     navigator.geolocation.getCurrentPosition(
                                         function(pos) {
                                             console.log('GPS Success:', pos.coords.latitude, pos.coords.longitude);
                                             updateInputs(pos.coords.latitude, pos.coords.longitude);
                                         }, 
                                         function(err) {
                                             console.error('GPS Error:', err.message, err.code);
                                             alert('Tidak dapat mengakses lokasi GPS.\n\nPastikan:\n1. Anda memberikan izin lokasi ke browser\n2. GPS/Location aktif di perangkat\n3. Menggunakan HTTPS atau localhost\n\nError: ' + err.message);
                                         }, 
                                         { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
                                     );
                                } else {
                                    alert('Browser Anda tidak mendukung Geolocation.');
                                }
                            },
                            scanKTP: async function(base64, progressCallback) {
                                if (typeof Tesseract === 'undefined') {
                                    console.error("Tesseract not loaded");
                                    return null;
                                }
                                const worker = Tesseract.createWorker({
                                    logger: m => {
                                        if (progressCallback) progressCallback({
                                            status: (m.status==='recognizing text'?'recognizing text':'init'),
                                            progress: m.progress
                                        });
                                    }
                                });
                                try {
                                    await worker.load();
                                    await worker.loadLanguage('ind');
                                    await worker.initialize('ind');
                                    const { data: { text } } = await worker.recognize(base64);
                                    await worker.terminate();
                                    
                                    const match = text.match(/\b\d{16}\b/);
                                    return { nik: match ? match[0] : null, raw: text };
                                } catch (e) {
                                    console.error('OCR Error:', e);
                                    return null;
                                }
                            }
                        };
                    }

                    function initCropper(inputId, previewId, hiddenId) {
                        const input = document.getElementById(inputId);
                        if (!input) return;
                        input.addEventListener('change', function(e) {
                            if (e.target.files && e.target.files[0]) {
                                currentInputId = inputId;
                                currentPreviewId = previewId;
                                currentHiddenId = hiddenId;

                                const reader = new FileReader();
                                reader.onload = function(event) {
                                    editorImage.src = event.target.result;
                                    editorModal.show();
                                };
                                reader.readAsDataURL(e.target.files[0]);
                            }
                        });
                    }

                    document.getElementById('editorModal').addEventListener('shown.bs.modal', function() {
                        cropper = new Cropper(editorImage, {
                            viewMode: 2,
                            dragMode: 'move',
                            autoCropArea: 1,
                            restore: false,
                            guides: true,
                            center: true,
                            highlight: false,
                            cropBoxMovable: true,
                            cropBoxResizable: true,
                            toggleDragModeOnDblclick: false,
                        });
                    });

                    let fH = 1, fV = 1;
                    function flipPhoto(dir) {
                        if (dir === 'h') {
                            fH = fH === 1 ? -1 : 1;
                            cropper.scaleX(fH);
                        } else {
                            fV = fV === 1 ? -1 : 1;
                            cropper.scaleY(fV);
                        }
                    }

                    document.getElementById('editorModal').addEventListener('hidden.bs.modal', function() {
                        if(cropper) cropper.destroy();
                        fH = 1; fV = 1;
                        document.getElementById(currentInputId).value = ""; 
                    });

                    document.getElementById('saveCrop').addEventListener('click', async function() {
                        if(!cropper) return;
                        const canvas = cropper.getCroppedCanvas({ maxWidth: 1600, maxHeight: 1600 });
                        const base64 = canvas.toDataURL('image/jpeg', 0.8);
                        
                        document.getElementById(currentHiddenId).value = base64;
                        const preview = document.getElementById(currentPreviewId);
                        preview.src = base64;
                        preview.parentElement.classList.remove('d-none');
                        
                        editorModal.hide();

                        // TRIGGER: Geotagging (Now uses Polyfill on web)
                        if (window.MobileBridge) {
                            MobileBridge.autoFillGPS('lat', 'lng');
                        }

                        // TRIGGER: OCR if KTP
                        if (currentInputId === 'inputKTP') {
                            const ocrStatus = document.getElementById('ocrStatus');
                            const ocrBar = document.getElementById('ocrBar');
                            const ocrText = document.getElementById('ocrText');
                            const ocrResult = document.getElementById('ocrResult');
                            const detectedNIK = document.getElementById('detectedNIK');
                            const inputNik = document.getElementsByName('nik')[0];

                            ocrStatus.classList.remove('d-none');
                            ocrResult.classList.add('d-none');

                            const result = await MobileBridge.scanKTP(base64, (progress) => {
                                if (progress.status === 'recognizing text') {
                                    const p = Math.round(progress.progress * 100);
                                    ocrBar.style.width = p + '%';
                                    ocrText.innerText = `Menscan NIK (${p}%)...`;
                                }
                            });

                            ocrStatus.classList.add('d-none');
                            if (result && result.nik) {
                                ocrResult.classList.remove('d-none');
                                detectedNIK.innerText = result.nik;
                                if (!inputNik.value) inputNik.value = result.nik;
                            }
                        }
                    });

                    // Initialize Croppers
                    initCropper('inputKTP', 'prevKTP', 'base64KTP');
                    initCropper('inputDepan', 'prevDepan', 'base64Depan');
                    initCropper('inputDalam', 'prevDalam', 'base64Dalam');

                    // ========== MAP INITIALIZATION ==========
                    function initializeMap() {
                        console.log('[MAP] Starting initialization...');
                        
                        // Check if Leaflet is loaded
                        if (typeof L === 'undefined') {
                            console.error('[MAP] Leaflet (L) is not defined! Script may not have loaded.');
                            document.getElementById('map-picker').innerHTML = '<div class="d-flex align-items-center justify-content-center h-100 text-danger"><i class="fas fa-exclamation-triangle me-2"></i> Gagal memuat library peta. Refresh halaman.</div>';
                            return;
                        }

                        // Check if container exists
                        const container = document.getElementById('map-picker');
                        if (!container) {
                            console.error('[MAP] Container #map-picker not found!');
                            return;
                        }

                        try {
                            console.log('[MAP] Leaflet loaded, container found. Initializing...');
                            
                            // Fix Leaflet icon paths
                            delete L.Icon.Default.prototype._getIconUrl;
                            L.Icon.Default.mergeOptions({
                                iconRetinaUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon-2x.png',
                                iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
                                shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
                            });

                            // Initialize map
                            map = L.map('map-picker').setView([<?php echo $defLat; ?>, <?php echo $defLng; ?>], 15);
                            
                            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                attribution: '&copy; OpenStreetMap contributors',
                                maxZoom: 19
                            }).addTo(map);

                            console.log('[MAP] Map initialized successfully!');

                            // Map click event
                            map.on('click', function(e) {
                                console.log('[MAP] Clicked at:', e.latlng);
                                updateInputs(e.latlng.lat, e.latlng.lng);
                            });

                            // Auto-locate on load
                            setTimeout(function() {
                                if (navigator.geolocation) {
                                    console.log('[MAP] Attempting auto-locate...');
                                    navigator.geolocation.getCurrentPosition(
                                        function(pos) {
                                            console.log('[MAP] Auto-locate success:', pos.coords.latitude, pos.coords.longitude);
                                            map.setView([pos.coords.latitude, pos.coords.longitude], 17);
                                        },
                                        function(err) {
                                            console.warn('[MAP] Auto-locate failed:', err.message);
                                        },
                                        { timeout: 5000 }
                                    );
                                }
                            }, 500);

                        } catch(e) {
                            console.error('[MAP] Initialization error:', e);
                            container.innerHTML = '<div class="d-flex align-items-center justify-content-center h-100 text-danger"><i class="fas fa-exclamation-triangle me-2"></i> Error: ' + e.message + '</div>';
                        }
                    }

                    // Wait for everything to be ready
                    function waitForLeafletAndInit() {
                        if (typeof L !== 'undefined' && document.getElementById('map-picker')) {
                            console.log('[MAP] Leaflet and container ready, initializing...');
                            initializeMap();
                        } else {
                            console.log('[MAP] Waiting for Leaflet or container...');
                            setTimeout(waitForLeafletAndInit, 100);
                        }
                    }

                    // Start waiting process
                    if (document.readyState === 'loading') {
                        document.addEventListener('DOMContentLoaded', waitForLeafletAndInit);
                    } else {
                        waitForLeafletAndInit();
                    }

                    // Validation on submit
                    document.getElementById('usulanForm').onsubmit = function(e) {
                        const ktp = document.getElementById('base64KTP').value;
                        const depan = document.getElementById('base64Depan').value;
                        
                        if (!ktp) {
                            alert('Silakan pilih dan sesuaikan Foto KTP terlebih dahulu.');
                            return false;
                        }
                        if (!depan) {
                            alert('Silakan pilih dan sesuaikan Foto Rumah (Depan) terlebih dahulu.');
                            return false;
                        }
                    };
                </script>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/layout_footer.php'; ?>
