<?php
// Handle Logic First
$tab = $_GET['tab'] ?? 'general';
$message = '';
$error = '';

// 1. Handle General Settings Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_general') {
    try {
        $configs = [
            'app_name' => $_POST['app_name'],
            'password_min_length' => $_POST['password_min_length'],
            'max_login_attempts' => $_POST['max_login_attempts'],
            'app_theme' => $_POST['app_theme'] ?? 'default'
        ];

        foreach ($configs as $key => $val) {
            $stmt = $pdo->prepare('INSERT INTO ' . DB_PREFIX . 'system_config (config_key, config_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE config_value = VALUES(config_value)');
            $stmt->execute([$key, $val]);
        }
        $message = 'Pengaturan berhasil disimpan.';
    } catch (Exception $e) {
        $error = 'Gagal menyimpan: ' . $e->getMessage();
    }
}

// 1.b Handle Module Status (Enable/Disable Usulan/Pendataan)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_modules') {
    try {
        $modules = [
            'enable_usulan' => isset($_POST['enable_usulan']) ? '1' : '0',
            'enable_pendataan' => isset($_POST['enable_pendataan']) ? '1' : '0',
            'pendataan_start' => $_POST['pendataan_start'] ?? '',
            'pendataan_end' => $_POST['pendataan_end'] ?? '',
            'usulan_custom_fields' => $_POST['usulan_custom_fields'] ?? '',  // JSON format string
            'usulan_categories' => json_encode($_POST['usulan_categories'] ?? [])
        ];

        foreach ($modules as $key => $val) {
            $stmt = $pdo->prepare('INSERT INTO ' . DB_PREFIX . 'system_config (config_key, config_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE config_value = VALUES(config_value)');
            $stmt->execute([$key, $val]);
        }
        $message = 'Pengaturan Modul & Waktu berhasil disimpan.';
    } catch (Exception $e) {
        $error = 'Gagal menyimpan modul: ' . $error = $e->getMessage();
    }
}

// 1.c Handle API & OTP Settings Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_api') {
    try {
        $apiConfigs = [
            'enable_otp' => isset($_POST['enable_otp']) ? '1' : '0',
            'enable_otp_wa' => isset($_POST['enable_otp_wa']) ? '1' : '0',
            'enable_otp_sms' => isset($_POST['enable_otp_sms']) ? '1' : '0',
            'otp_provider' => $_POST['otp_provider'] ?? 'fonnte',
            'whatsapp_api_token' => $_POST['whatsapp_api_token'] ?? '',
            'sms_api_key' => $_POST['sms_api_key'] ?? '',
            'zenziva_userkey' => $_POST['zenziva_userkey'] ?? '',
            'zenziva_passkey' => $_POST['zenziva_passkey'] ?? '',
            'nusagateway_token' => $_POST['nusagateway_token'] ?? '',
            'nusagateway_device' => $_POST['nusagateway_device'] ?? '',
            'pabbly_webhook_url' => $_POST['pabbly_webhook_url'] ?? ''
        ];

        foreach ($apiConfigs as $key => $val) {
            $stmt = $pdo->prepare('INSERT INTO ' . DB_PREFIX . 'system_config (config_key, config_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE config_value = VALUES(config_value)');
            $stmt->execute([$key, $val]);
        }
        $message = 'Pengaturan API & OTP berhasil disimpan.';
    } catch (Exception $e) {
        $error = 'Gagal menyimpan API: ' . $e->getMessage();
    }
}

// Handle Update Desa Info
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_desa') {
    try {
        $stmt = $pdo->prepare('UPDATE ' . DB_PREFIX . 'desa_info SET nama_desa = ?, kode_desa = ?, kecamatan = ?, kabupaten = ?, provinsi = ?, alamat_kantor = ?, kode_pos = ?, email = ?, latitude = ?, longitude = ?, map_zoom = ? WHERE id = 1');
        $stmt->execute([
            $_POST['nama_desa'],
            $_POST['kode_desa'],
            $_POST['kecamatan'],
            $_POST['kabupaten'],
            $_POST['provinsi'],
            $_POST['alamat_kantor'],
            $_POST['kode_pos'],
            $_POST['email'],
            $_POST['latitude'],
            $_POST['longitude'],
            $_POST['map_zoom'] ?? 15
        ]);
        $message = 'Info Desa berhasil diperbaharui.';
    } catch (Exception $e) {
        $error = 'Gagal menyimpan info desa: ' . $e->getMessage();
    }
}

// Handle Add User
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_user') {
    try {
        if ($_POST['password'] !== $_POST['password_confirm']) {
            throw new Exception('Password konfirmasi tidak cocok.');
        }
        $stmt = $pdo->prepare('INSERT INTO ' . DB_PREFIX . "users (username, password_hash, nama_lengkap, nomor_wa, role, status, desa_id) VALUES (?, ?, ?, ?, ?, 'active', 1)");
        $stmt->execute([
            $_POST['username'],
            password_hash($_POST['password'], PASSWORD_DEFAULT),
            $_POST['nama_lengkap'],
            $_POST['nomor_wa'],
            $_POST['role']
        ]);
        $message = 'User berhasil ditambahkan.';
    } catch (Exception $e) {
        $error = 'Gagal menambah user: ' . $e->getMessage();
    }
}

// Handle Edit User
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit_user') {
    try {
        $sql = 'UPDATE ' . DB_PREFIX . 'users SET nama_lengkap = ?, nomor_wa = ?, role = ? WHERE id = ?';
        $params = [$_POST['nama_lengkap'], $_POST['nomor_wa'], $_POST['role'], $_POST['user_id']];

        // Update Password if filled
        if (!empty($_POST['password'])) {
            if ($_POST['password'] !== $_POST['password_confirm']) {
                throw new Exception('Password konfirmasi tidak cocok.');
            }
            $sql = 'UPDATE ' . DB_PREFIX . 'users SET nama_lengkap = ?, nomor_wa = ?, role = ?, password_hash = ? WHERE id = ?';
            $params = [$_POST['nama_lengkap'], $_POST['nomor_wa'], $_POST['role'], password_hash($_POST['password'], PASSWORD_DEFAULT), $_POST['user_id']];
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $message = 'User berhasil diperbaharui.';
    } catch (Exception $e) {
        $error = 'Gagal update user: ' . $e->getMessage();
    }
}

// Handle Delete User
if (isset($_GET['action']) && $_GET['action'] === 'delete_user' && isset($_GET['id'])) {
    if ($_GET['id'] == $_SESSION['user']['id']) {
        $error = 'Tidak dapat menghapus akun sendiri.';
    } else {
        try {
            $stmt = $pdo->prepare('DELETE FROM ' . DB_PREFIX . 'users WHERE id = ?');
            $stmt->execute([$_GET['id']]);
            $message = 'User berhasil dihapus.';
        } catch (Exception $e) {
            $error = 'Gagal menghapus user: ' . $e->getMessage();
        }
    }
}

include __DIR__ . '/layout_header.php';
?>

<h2 class="section-title mb-4">Pengaturan Sistem</h2>

<?php if ($message): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i> <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-md-3">
        <div class="list-group rounded-4 shadow-sm border-0 overflow-hidden">
            <a href="?page=settings&tab=general"
                class="list-group-item list-group-item-action <?php echo $tab === 'general' ? 'active' : ''; ?> border-0 p-3">
                <i class="fas fa-cog me-2"></i> Umum & Tampilan
            </a>
            <a href="?page=settings&tab=desa"
                class="list-group-item list-group-item-action <?php echo $tab === 'desa' ? 'active' : ''; ?> border-0 p-3">
                <i class="fas fa-landmark me-2"></i> Profil Desa
            </a>
            <a href="?page=settings&tab=modules"
                class="list-group-item list-group-item-action <?php echo $tab === 'modules' ? 'active' : ''; ?> border-0 p-3">
                <i class="fas fa-toggle-on me-2"></i> Modul & Waktu
            </a>
            <a href="?page=settings&tab=users"
                class="list-group-item list-group-item-action <?php echo $tab === 'users' ? 'active' : ''; ?> border-0 p-3">
                <i class="fas fa-user-friends me-2"></i> Manajemen User
            </a>
            <a href="?page=settings&tab=database"
                class="list-group-item list-group-item-action <?php echo $tab === 'database' ? 'active' : ''; ?> border-0 p-3">
                <i class="fas fa-database me-2"></i> Database & Backup
            </a>
            <a href="?page=settings&tab=api"
                class="list-group-item list-group-item-action <?php echo $tab === 'api' ? 'active' : ''; ?> border-0 p-3">
                <i class="fas fa-key me-2"></i> Integrasi API & OTP
            </a>
        </div>
    </div>

    <div class="col-md-9">

        <!-- GENERAL TAB -->
        <?php
        if ($tab === 'general'):
            // Gets current configs
            $stmt = $pdo->query('SELECT config_key, config_value FROM ' . DB_PREFIX . 'system_config');
            $currentConfigs = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
            ?>
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0">Pengaturan Umum</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="update_general">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label">Nama Aplikasi</label>
                                <input type="text" name="app_name" class="form-control"
                                    value="<?php echo htmlspecialchars($currentConfigs['app_name'] ?? 'CMS Bansos Desa'); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Min. Panjang Password</label>
                                <input type="number" name="password_min_length" class="form-control"
                                    value="<?php echo htmlspecialchars($currentConfigs['password_min_length'] ?? '8'); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Maks. Login Gagal</label>
                                <input type="number" name="max_login_attempts" class="form-control"
                                    value="<?php echo htmlspecialchars($currentConfigs['max_login_attempts'] ?? '5'); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tema Aplikasi</label>
                                <select name="app_theme" class="form-select">
                                    <option value="default" <?php echo ($currentConfigs['app_theme'] ?? '') == 'default' ? 'selected' : ''; ?>>Default (Blue-Purple)</option>
                                    <option value="dark" <?php echo ($currentConfigs['app_theme'] ?? '') == 'dark' ? 'selected' : ''; ?>>Dark Mode</option>
                                    <option value="nature" <?php echo ($currentConfigs['app_theme'] ?? '') == 'nature' ? 'selected' : ''; ?>>Nature (Green)</option>
                                </select>
                            </div>
                            <div class="col-12 text-end mt-4">
                                <button class="btn btn-primary">Simpan Perubahan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <!-- DESA INFO TAB -->
        <?php
        if ($tab === 'desa'):
            $stmt = $pdo->query('SELECT * FROM ' . DB_PREFIX . 'desa_info LIMIT 1');
            $desa = $stmt->fetch(PDO::FETCH_ASSOC);
            ?>
            <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
            <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
            <style>
                #map-picker { height: 350px; border-radius: 12px; margin-bottom: 20px; z-index: 1; border: 2px solid #eee; }
                .map-search-container { position: relative; margin-bottom: 15px; }
            </style>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Profil & Lokasi Desa</h5>
                    <span class="badge bg-soft-primary text-primary">Pin Point GPS</span>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="update_desa">
                        <div class="row g-3">
                            <div class="col-md-12 mb-2">
                                <label class="form-label fw-bold"><i class="fas fa-map-marker-alt me-2 text-danger"></i> Lokasi GPS (Pin Point)</label>
                                <div class="alert alert-light border small py-2 mb-3">
                                    <i class="fas fa-info-circle me-1"></i> Klik pada peta untuk menentukan lokasi kantor desa secara akurat.
                                </div>
                                <div id="map-picker"></div>
                                    <div class="col-md-5">
                                        <label class="form-label small">Latitude</label>
                                        <input type="text" name="latitude" id="lat" class="form-control" value="<?php echo htmlspecialchars($desa['latitude'] ?? ''); ?>" placeholder="-6.xxxx">
                                    </div>
                                    <div class="col-md-5">
                                        <label class="form-label small">Longitude</label>
                                        <input type="text" name="longitude" id="lng" class="form-control" value="<?php echo htmlspecialchars($desa['longitude'] ?? ''); ?>" placeholder="106.xxxx">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label small">Map Zoom</label>
                                        <input type="number" name="map_zoom" id="map_zoom" class="form-control" value="<?php echo htmlspecialchars($desa['map_zoom'] ?? '15'); ?>" min="1" max="20">
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">
                            
                            <div class="col-md-6">
                                <label class="form-label">Nama Desa</label>
                                <input type="text" name="nama_desa" class="form-control" value="<?php echo htmlspecialchars($desa['nama_desa']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kode Desa</label>
                                <input type="text" name="kode_desa" class="form-control" value="<?php echo htmlspecialchars($desa['kode_desa']); ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Kecamatan</label>
                                <input type="text" name="kecamatan" class="form-control" value="<?php echo htmlspecialchars($desa['kecamatan']); ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Kabupaten</label>
                                <input type="text" name="kabupaten" class="form-control" value="<?php echo htmlspecialchars($desa['kabupaten']); ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Provinsi</label>
                                <input type="text" name="provinsi" class="form-control" value="<?php echo htmlspecialchars($desa['provinsi']); ?>">
                            </div>
                            <div class="col-md-9">
                                <label class="form-label">Alamat Kantor Desa</label>
                                <input type="text" name="alamat_kantor" class="form-control" value="<?php echo htmlspecialchars($desa['alamat_kantor']); ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Kode Pos</label>
                                <input type="text" name="kode_pos" class="form-control" value="<?php echo htmlspecialchars($desa['kode_pos']); ?>">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Email Desa</label>
                                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($desa['email']); ?>">
                            </div>
                            <div class="col-12 text-end mt-4">
                                <button class="btn btn-primary px-4">
                                    <i class="fas fa-save me-2"></i> Simpan Profil & Lokasi
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    var defaultLat = <?php echo !empty($desa['latitude']) ? $desa['latitude'] : '-6.076643'; ?>;
                    var defaultLng = <?php echo !empty($desa['longitude']) ? $desa['longitude'] : '106.4288088'; ?>;
                    var defaultZoom = <?php echo !empty($desa['map_zoom']) ? $desa['map_zoom'] : '15'; ?>;
                    
                    var map = L.map('map-picker').setView([defaultLat, defaultLng], defaultZoom);
                    
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                    }).addTo(map);

                    var marker = L.marker([defaultLat, defaultLng], {draggable: true}).addTo(map);

                    function updateFields(lat, lng) {
                        document.getElementById('lat').value = lat.toFixed(6);
                        document.getElementById('lng').value = lng.toFixed(6);
                    }

                    map.on('click', function(e) {
                        marker.setLatLng(e.latlng);
                        updateFields(e.latlng.lat, e.latlng.lng);
                    });

                    marker.on('dragend', function(e) {
                        var pos = marker.getLatLng();
                        updateFields(pos.lat, pos.lng);
                    });
                });
            </script>
        <?php endif; ?>

        <!-- MODULES TAB -->
        <?php
        if ($tab === 'modules'):
            $stmt = $pdo->query('SELECT config_key, config_value FROM ' . DB_PREFIX . 'system_config');
            $currentConfigs = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
            $enabledCategories = json_decode($currentConfigs['usulan_categories'] ?? '[]', true);
            if (empty($enabledCategories)) {
                // Default all enabled if not set
                $enabledCategories = ['ekonomi', 'kesehatan', 'disabilitas', 'lansia', 'rentan', 'stunting', 'rumah_ibadah', 'guru_ngaji', 'fisik_umum', 'bencana_alam', 'pendidikan', 'lainnya'];
            }

            $availableCategories = [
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
            ?>
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0">Pengaturan Modul & Waktu Pendataan</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="update_modules">
                        
                        <div class="mb-4">
                            <h6 class="fw-bold text-primary mb-3">Status Menu / Modul</h6>
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" id="enable_usulan" name="enable_usulan" 
                                    <?php echo ($currentConfigs['enable_usulan'] ?? '1') == '1' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="enable_usulan">Aktifkan Menu "Usulan Bantuan" (Masyarakat)</label>
                                <div class="form-text small">Jika dinonaktifkan, masyarakat tidak bisa mengirim usulan baru.</div>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="enable_pendataan" name="enable_pendataan"
                                    <?php echo ($currentConfigs['enable_pendataan'] ?? '1') == '1' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="enable_pendataan">Aktifkan Menu "Pendataan Penduduk"</label>
                                <div class="form-text small">Jika dinonaktifkan, operator tidak bisa menambah data penduduk.</div>
                            </div>
                        </div>

                        <hr>

                        <div class="mb-4">
                            <h6 class="fw-bold text-primary mb-3">Kategori Usulan Tersedia</h6>
                            <p class="text-muted small">Pilih kategori usulan yang dapat dilihat dan dipilih oleh masyarakat.</p>
                            <div class="row g-2">
                                <?php foreach ($availableCategories as $key => $label): ?>
                                    <div class="col-md-6 col-lg-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="usulan_categories[]" value="<?php echo $key; ?>" id="cat_<?php echo $key; ?>" 
                                                <?php echo in_array($key, $enabledCategories) ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="cat_<?php echo $key; ?>">
                                                <?php echo $label; ?>
                                            </label>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <hr>

                        <div class="mb-4">
                            <h6 class="fw-bold text-primary mb-3">Jadwal / Waktu Pendataan</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Tanggal Mulai</label>
                                    <input type="date" name="pendataan_start" class="form-control" 
                                        value="<?php echo htmlspecialchars($currentConfigs['pendataan_start'] ?? ''); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Tanggal Selesai</label>
                                    <input type="date" name="pendataan_end" class="form-control"
                                        value="<?php echo htmlspecialchars($currentConfigs['pendataan_end'] ?? ''); ?>">
                                </div>
                                <div class="col-12">
                                    <div class="alert alert-info py-2">
                                        <i class="fas fa-info-circle me-2"></i> Sistem akan otomatis menolak input data di luar rentang tanggal ini (Jika diisi).
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="mb-4">
                            <h6 class="fw-bold text-primary mb-3">Custom Format Usulan</h6>
                            <p class="text-muted small">Tambahkan kolom/field tambahan untuk formulir usulan (Format JSON).</p>
                            
                            <label class="form-label fw-bold">Konfigurasi Field Tambahan (JSON)</label>
                            <textarea name="usulan_custom_fields" class="form-control font-monospace" rows="4" 
                                placeholder='[{"label":"Pekerjaan Ayah","type":"text"},{"label":"Foto KTP","type":"file"}]'><?php echo htmlspecialchars($currentConfigs['usulan_custom_fields'] ?? ''); ?></textarea>
                            <div class="form-text">
                                Contoh format: <code>[{"label":"Penghasilan","type":"number"}, {"label":"Kondisi Atap","type":"text"}]</code>
                            </div>
                        </div>

                        <div class="text-end">
                            <button class="btn btn-primary" type="submit"><i class="fas fa-save me-2"></i> Simpan Konfigurasi</button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <!-- USERS TAB -->
        <?php
        if ($tab === 'users'):
            $stmt = $pdo->query('SELECT * FROM ' . DB_PREFIX . 'users ORDER BY created_at DESC');
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ?>
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Manajemen Pengguna</h5>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addUserModal"><i
                            class="fas fa-plus"></i> Tambah User</button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Username</th>
                                    <th>Nama Lengkap</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th class="text-end pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $u): ?>
                                    <tr>
                                        <td class="ps-4 fw-bold"><?php echo htmlspecialchars($u['username']); ?></td>
                                        <td><?php echo htmlspecialchars($u['nama_lengkap']); ?></td>
                                        <td><span
                                                class="badge bg-info text-dark"><?php echo htmlspecialchars($u['role']); ?></span>
                                        </td>
                                        <td>
                                            <?php if ($u['status'] == 'active'): ?>
                                                <span class="badge bg-success">Active</span>
                                            <?php else: ?>
                                                <span
                                                    class="badge bg-secondary"><?php echo htmlspecialchars($u['status']); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end pe-4">
                                            <button class="btn btn-sm btn-light text-primary me-1" 
                                                onclick="editUser(<?php echo htmlspecialchars(json_encode($u)); ?>)">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            
                                            <?php if ($u['id'] != $_SESSION['user']['id']): ?>
                                                <a href="?page=settings&tab=users&action=delete_user&id=<?php echo $u['id']; ?>"
                                                    class="btn btn-sm btn-light text-danger"
                                                    onclick="return confirm('Hapus user ini?')"><i class="fas fa-trash"></i></a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Modal Add User -->
            <div class="modal fade" id="addUserModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Tambah User Baru</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form method="POST">
                            <div class="modal-body">
                                <input type="hidden" name="action" value="add_user">
                                <div class="mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text" name="username" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" name="nama_lengkap" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Nomor WhatsApp</label>
                                    <input type="text" name="nomor_wa" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Role</label>
                                    <select name="role" class="form-select">
                                        <option value="user">User</option>
                                        <option value="operator">Operator</option>
                                        <option value="admin">Admin</option>
                                        <option value="super_admin">Super Admin</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Password</label>
                                    <input type="password" name="password" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Konfirmasi Password</label>
                                    <input type="password" name="password_confirm" class="form-control" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal Edit User -->
            <div class="modal fade" id="editUserModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit User</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form method="POST">
                            <div class="modal-body">
                                <input type="hidden" name="action" value="edit_user">
                                <input type="hidden" name="user_id" id="edit_user_id">
                                <div class="mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text" id="edit_username" class="form-control" disabled>
                                    <div class="form-text">Username tidak dapat diubah.</div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" name="nama_lengkap" id="edit_nama_lengkap" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Nomor WhatsApp</label>
                                    <input type="text" name="nomor_wa" id="edit_nomor_wa" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Role</label>
                                    <select name="role" id="edit_role" class="form-select">
                                        <option value="user">User</option>
                                        <option value="operator">Operator</option>
                                        <option value="admin">Admin</option>
                                        <option value="super_admin">Super Admin</option>
                                    </select>
                                </div>
                                <hr>
                                <div class="mb-3">
                                    <label class="form-label">Ubah Password (Opsional)</label>
                                    <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Konfirmasi Password Baru</label>
                                    <input type="password" name="password_confirm" class="form-control">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Update User</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <script>
            function editUser(user) {
                document.getElementById('edit_user_id').value = user.id;
                document.getElementById('edit_username').value = user.username;
                document.getElementById('edit_nama_lengkap').value = user.nama_lengkap;
                document.getElementById('edit_nomor_wa').value = user.nomor_wa;
                document.getElementById('edit_role').value = user.role;
                
                var myModal = new bootstrap.Modal(document.getElementById('editUserModal'));
                myModal.show();
            }
            </script>
        <?php endif; ?>

        <!-- DATABASE TAB -->
        <?php
        if ($tab === 'database'):
            $backupDir = __DIR__ . '/../../backups/';
            $backups = [];
            if (is_dir($backupDir)) {
                $files = scandir($backupDir);
                foreach ($files as $file) {
                    $ext = pathinfo($file, PATHINFO_EXTENSION);
                    if ($ext === 'sql' || $ext === 'zip') {
                        $backups[] = [
                            'name' => $file,
                            'ext' => $ext,
                            'size' => round(filesize($backupDir . $file) / 1024, 2) . ' KB',
                            'date' => date('d M Y H:i', filemtime($backupDir . $file))
                        ];
                    }
                }
            }
            // Sort new first
            usort($backups, function ($a, $b) {
                return filemtime(__DIR__ . '/../../backups/' . $b['name']) - filemtime(__DIR__ . '/../../backups/' . $a['name']);
            });
            ?>
            <div class="row">
                <!-- Backup & Restore -->
                <div class="col-md-12 mb-4">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Backup & Restore Sistem</h5>
                            <div class="d-flex gap-2">
                                <a href="app/Controllers/fix_uploads.php" class="btn btn-outline-danger btn-sm" onclick="return confirm('Jalankan perbaikan struktur folder upload?')"><i class="fas fa-tools me-2"></i> Fix Upload Folders</a>
                                <a href="app/Controllers/backup.php?action=create" class="btn btn-outline-primary btn-sm"><i class="fas fa-database me-2"></i> Backup DB (.sql)</a>
                                <a href="app/Controllers/backup.php?action=full" class="btn btn-primary btn-sm"><i class="fas fa-file-archive me-2"></i> Full Backup (.zip)</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php if (isset($_GET['msg'])): ?>
                                <div class="alert alert-success">
                                    <?php
                                    if ($_GET['msg'] == 'created')
                                        echo 'Backup database berhasil dibuat!';
                                    if ($_GET['msg'] == 'full_created')
                                        echo 'Full Backup (Folder & Database) berhasil dibuat dalam format ZIP!';
                                    if ($_GET['msg'] == 'deleted')
                                        echo 'Backup berhasil dihapus!';
                                    if ($_GET['msg'] == 'restored')
                                        echo 'Database berhasil dipulihkan!';
                                    ?>
                                </div>
                            <?php endif; ?>

                            <div class="alert alert-warning small">
                                <i class="fas fa-exclamation-triangle me-2"></i> <b>Penting:</b> Disarankan untuk mendownload file backup secara berkala dan menyimpannya di tempat aman (Cloud Storage).
                            </div>

                            <table class="table table-hover align-middle">
                                <thead className="bg-light">
                                    <tr>
                                        <th>Nama File Backup</th>
                                        <th>Ukuran</th>
                                        <th>Tanggal Dibuat</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($backups)): ?>
                                        <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada file backup.</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($backups as $b): ?>
                                            <tr>
                                                <td class="fw-bold">
                                                    <?php if ($b['ext'] === 'zip'): ?>
                                                        <i class="fas fa-file-archive me-2 text-warning"></i> 
                                                    <?php else: ?>
                                                        <i class="fas fa-file-code me-2 text-primary"></i> 
                                                    <?php endif; ?>
                                                    <?php echo $b['name']; ?>
                                                </td>
                                                <td><?php echo $b['size']; ?></td>
                                                <td><?php echo $b['date']; ?></td>
                                                <td class="text-end">
                                                    <a href="app/Controllers/backup.php?action=download&file=<?php echo $b['name']; ?>" class="btn btn-sm btn-outline-primary me-1" title="Download"><i class="fas fa-download"></i></a>
                                                    <a href="app/Controllers/backup.php?action=delete&file=<?php echo $b['name']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus backup ini?')" title="Hapus"><i class="fas fa-trash"></i></a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                            
                            <hr class="mt-4 mb-4">
                            
                            <h6 class="fw-bold mb-3"><i class="fas fa-history me-2"></i> Restore Database</h6>
                            <form action="app/Controllers/backup.php?action=restore" method="POST" enctype="multipart/form-data" class="row g-3 align-items-center" onsubmit="return confirm('PERINGATAN: Restore akan menimpa seluruh data saat ini! Lanjutkan?')">
                                <div class="col-auto">
                                    <label class="col-form-label">Upload File SQL:</label>
                                </div>
                                <div class="col-auto">
                                    <input type="file" name="sql_file" class="form-control" accept=".sql" required>
                                </div>
                                <div class="col-auto">
                                    <button type="submit" class="btn btn-danger">Restore Database</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Cloud Integration -->
                <div class="col-md-12">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-white border-0 py-3">
                            <h5 class="mb-0"><i class="fas fa-cloud-upload-alt me-2"></i> Integrasi Cloud Backup (Gratis)</h5>
                        </div>
                        <div class="card-body">
                            <p class="text-muted">Simpan file backup Anda ke layanan Cloud Storage gratis dengan mudah. Klik tombol di bawah untuk membuka layanan cloud pilihan Anda.</p>
                            
                            <div class="row g-3 text-center">
                                <div class="col-md-2 col-4">
                                    <a href="https://drive.google.com/" target="_blank" class="text-decoration-none text-dark">
                                        <div class="p-3 border rounded-3 hover-shadow">
                                            <i class="fab fa-google-drive fa-2x text-success mb-2"></i>
                                            <div class="small fw-bold">Google Drive</div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-md-2 col-4">
                                    <a href="https://mega.io/login" target="_blank" class="text-decoration-none text-dark">
                                        <div class="p-3 border rounded-3 hover-shadow">
                                            <i class="fas fa-cloud fa-2x text-danger mb-2"></i>
                                            <div class="small fw-bold">MEGA</div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-md-2 col-4">
                                    <a href="https://www.terabox.com/" target="_blank" class="text-decoration-none text-dark">
                                        <div class="p-3 border rounded-3 hover-shadow">
                                            <i class="fas fa-box fa-2x text-primary mb-2"></i>
                                            <div class="small fw-bold">TeraBox</div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-md-2 col-4">
                                    <a href="https://www.box.com/login" target="_blank" class="text-decoration-none text-dark">
                                        <div class="p-3 border rounded-3 hover-shadow">
                                            <i class="fas fa-cube fa-2x text-info mb-2"></i>
                                            <div class="small fw-bold">Box</div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-md-2 col-4">
                                    <a href="https://disk.yandex.com/" target="_blank" class="text-decoration-none text-dark">
                                        <div class="p-3 border rounded-3 hover-shadow">
                                            <i class="fab fa-yandex fa-2x text-warning mb-2"></i>
                                            <div class="small fw-bold">Yandex Disk</div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-md-2 col-4">
                                    <a href="https://www.dropbox.com/login" target="_blank" class="text-decoration-none text-dark">
                                        <div class="p-3 border rounded-3 hover-shadow">
                                            <i class="fab fa-dropbox fa-2x text-primary mb-2"></i>
                                            <div class="small fw-bold">Dropbox</div>
                                        </div>
                                    </a>
                                </div>
                            </div>

                            <div class="alert alert-info mt-4 mb-0">
                                <i class="fas fa-info-circle me-2"></i> <b>Tips:</b> Anda bisa menggunakan aplikasi sinkronisasi desktop (Google Drive for Desktop, Dropbox App) agar file di folder "<i>Downloads</i>" otomatis terupload ke cloud.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- API & OTP INTEGRATION TAB -->
        <?php
        if ($tab === 'api'):
            $stmt = $pdo->query('SELECT config_key, config_value FROM ' . DB_PREFIX . 'system_config');
            $currentConfigs = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
            ?>
             <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0">Integrasi API & Verifikasi OTP</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="update_api">
                        
                        <div class="mb-4">
                            <h6 class="fw-bold text-dark mb-3"><i class="fas fa-shield-alt me-2"></i> Pengaturan Global OTP</h6>
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="enable_otp" name="enable_otp" 
                                    <?php echo ($currentConfigs['enable_otp'] ?? '0') == '1' ? 'checked' : ''; ?>>
                                <label class="form-check-label fw-bold" for="enable_otp">Aktifkan Verifikasi OTP saat Registrasi</label>
                            </div>
                            
                            <div class="row g-3 ms-2">
                                <div class="col-md-6">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="enable_otp_wa" name="enable_otp_wa" 
                                            <?php echo ($currentConfigs['enable_otp_wa'] ?? '1') == '1' ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="enable_otp_wa">Izinkan OTP via <b>WhatsApp</b></label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="enable_otp_sms" name="enable_otp_sms" 
                                            <?php echo ($currentConfigs['enable_otp_sms'] ?? '1') == '1' ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="enable_otp_sms">Izinkan OTP via <b>SMS</b></label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold font-sm">Pilih Provider OTP Utama</label>
                            <select name="otp_provider" class="form-select mb-3" onchange="toggleProviderSettings(this.value)">
                                <option value="fonnte" <?php echo ($currentConfigs['otp_provider'] ?? 'fonnte') == 'fonnte' ? 'selected' : ''; ?>>Fonnte (WhatsApp)</option>
                                <option value="zenziva" <?php echo ($currentConfigs['otp_provider'] ?? 'fonnte') == 'zenziva' ? 'selected' : ''; ?>>Zenziva (WA/SMS)</option>
                                <option value="nusagateway" <?php echo ($currentConfigs['otp_provider'] ?? 'fonnte') == 'nusagateway' ? 'selected' : ''; ?>>Nusagateway (WhatsApp)</option>
                                <option value="pabbly" <?php echo ($currentConfigs['otp_provider'] ?? 'fonnte') == 'pabbly' ? 'selected' : ''; ?>>Pabbly Connect / Webhook</option>
                            </select>
                        </div>

                        <hr>

                        <div id="settings_fonnte" class="provider-settings mb-4">
                            <h6 class="fw-bold text-success mb-3"><i class="fab fa-whatsapp me-2"></i> WhatsApp Gateway (Fonnte)</h6>
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label">Fonnte API Token</label>
                                    <input type="password" name="whatsapp_api_token" class="form-control" 
                                        value="<?php echo htmlspecialchars($currentConfigs['whatsapp_api_token'] ?? ''); ?>" placeholder="Masukkan Token Fonnte">
                                    <div class="form-text small">Dapatkan token di <a href="https://fonnte.com" target="_blank">fonnte.com</a>. Kosongkan untuk menggunakan mode simulasi.</div>
                                </div>
                            </div>
                        </div>

                        <div id="settings_zenziva" class="provider-settings mb-4" style="display:none;">
                            <h6 class="fw-bold text-primary mb-3"><i class="fas fa-sms me-2"></i> Zenziva (WA & SMS)</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">User Key</label>
                                    <input type="text" name="zenziva_userkey" class="form-control" value="<?php echo htmlspecialchars($currentConfigs['zenziva_userkey'] ?? ''); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Pass Key</label>
                                    <input type="password" name="zenziva_passkey" class="form-control" value="<?php echo htmlspecialchars($currentConfigs['zenziva_passkey'] ?? ''); ?>">
                                </div>
                            </div>
                        </div>

                        <div id="settings_nusagateway" class="provider-settings mb-4" style="display:none;">
                            <h6 class="fw-bold text-info mb-3"><i class="fas fa-server me-2"></i> Nusagateway (WhatsApp)</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Token</label>
                                    <input type="text" name="nusagateway_token" class="form-control" value="<?php echo htmlspecialchars($currentConfigs['nusagateway_token'] ?? ''); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">ID Device</label>
                                    <input type="text" name="nusagateway_device" class="form-control" value="<?php echo htmlspecialchars($currentConfigs['nusagateway_device'] ?? ''); ?>">
                                </div>
                            </div>
                        </div>

                        <div id="settings_pabbly" class="provider-settings mb-4" style="display:none;">
                            <h6 class="fw-bold text-warning mb-3"><i class="fas fa-plug me-2"></i> Pabbly Connect Webhook</h6>
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label">Webhook URL</label>
                                    <input type="url" name="pabbly_webhook_url" class="form-control" value="<?php echo htmlspecialchars($currentConfigs['pabbly_webhook_url'] ?? ''); ?>" placeholder="https://connect.pabbly.com/workflow/sendwebhookdata/...">
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="mb-4">
                            <h6 class="fw-bold text-muted mb-3"><i class="fas fa-mobile-alt me-2"></i> Endpoint API Mobile (APK)</h6>
                            <div class="alert alert-info py-2">
                                <small>API Endpoint: <strong>http://<?php echo $_SERVER['HTTP_HOST']; ?>/api/v1/</strong></small>
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary px-5 rounded-pill shadow-sm">Simpan API & OTP</button>
                        </div>
                    </form>
                </div>
            </div>

            <script>
                function toggleProviderSettings(val) {
                    document.querySelectorAll('.provider-settings').forEach(el => el.style.display = 'none');
                    const target = document.getElementById('settings_' + val);
                    if (target) target.style.display = 'block';
                }
                // Initial trigger
                toggleProviderSettings('<?php echo $currentConfigs['otp_provider'] ?? 'fonnte'; ?>');
            </script>
        <?php endif; ?>

    </div>
</div>

<?php include __DIR__ . '/layout_footer.php'; ?>
