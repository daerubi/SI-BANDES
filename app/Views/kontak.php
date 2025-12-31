<?php
require_once __DIR__ . '/../Controllers/kontak_controller.php';
include __DIR__ . '/layout_header.php';
?>

<?php if ($isAdmin && isset($_GET['admin'])): ?>
    <!-- Admin View -->
    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-md-8">
                <h2><i class="fas fa-comments me-2"></i>Kelola Kontak & Saran</h2>
                <p class="text-muted">Pesan dan saran dari warga</p>
            </div>
            <div class="col-md-4 text-end">
                <a href="?page=kontak" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Form
                </a>
            </div>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php echo $_SESSION['success'];
                unset($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Filters -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <input type="hidden" name="page" value="kontak">
                    <input type="hidden" name="admin" value="1">
                    <div class="col-md-4">
                        <select name="jenis" class="form-select">
                            <option value="">Semua Jenis</option>
                            <option value="saran" <?php echo $jenis_filter === 'saran' ? 'selected' : ''; ?>>Saran</option>
                            <option value="kritik" <?php echo $jenis_filter === 'kritik' ? 'selected' : ''; ?>>Kritik</option>
                            <option value="pertanyaan" <?php echo $jenis_filter === 'pertanyaan' ? 'selected' : ''; ?>>Pertanyaan</option>
                            <option value="pengaduan" <?php echo $jenis_filter === 'pengaduan' ? 'selected' : ''; ?>>Pengaduan</option>
                            <option value="lainnya" <?php echo $jenis_filter === 'lainnya' ? 'selected' : ''; ?>>Lainnya</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="baru" <?php echo $status_filter === 'baru' ? 'selected' : ''; ?>>Baru</option>
                            <option value="dibaca" <?php echo $status_filter === 'dibaca' ? 'selected' : ''; ?>>Dibaca</option>
                            <option value="diproses" <?php echo $status_filter === 'diproses' ? 'selected' : ''; ?>>Diproses</option>
                            <option value="selesai" <?php echo $status_filter === 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter me-2"></i>Filter</button>
                    </div>
                    <div class="col-md-2">
                        <a href="?page=kontak&admin=1" class="btn btn-secondary w-100"><i class="fas fa-redo me-2"></i>Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Messages Table -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th width="20%">Nama</th>
                                <th width="30%">Subjek</th>
                                <th width="15%">Jenis</th>
                                <th width="10%">Status</th>
                                <th width="15%">Tanggal</th>
                                <th width="5%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($kontakItems)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                                        <p class="text-muted mb-0">Belum ada pesan</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($kontakItems as $idx => $item): ?>
                                    <tr class="<?php echo $item['status'] === 'baru' ? 'table-warning' : ''; ?>">
                                        <td><?php echo $idx + 1; ?></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($item['nama']); ?></strong>
                                            <?php if ($item['nomor_hp']): ?>
                                                <br><small class="text-muted"><?php echo htmlspecialchars($item['nomor_hp']); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($item['subjek']); ?></td>
                                        <td>
                                            <span class="badge bg-<?php
            echo $item['jenis'] === 'pengaduan'
                ? 'danger'
                : ($item['jenis'] === 'kritik'
                    ? 'warning'
                    : ($item['jenis'] === 'saran' ? 'success' : 'info'));
            ?>">
                                                <?php echo ucfirst($item['jenis']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?php
            echo $item['status'] === 'baru'
                ? 'warning'
                : ($item['status'] === 'dibaca'
                    ? 'info'
                    : ($item['status'] === 'diproses' ? 'primary' : 'success'));
            ?>">
                                                <?php echo ucfirst($item['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($item['created_at'])); ?></td>
                                        <td>
                                            <a href="?page=kontak&admin=1&view=<?php echo $item['id']; ?>" 
                                               class="btn btn-sm btn-outline-primary" title="Lihat & Balas">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Modal -->
    <?php if ($detailData): ?>
        <div class="modal fade show" id="detailModal" tabindex="-1" style="display: block;" data-bs-backdrop="static">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Detail Pesan</h5>
                        <a href="?page=kontak&admin=1" class="btn-close"></a>
                    </div>
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Nama:</strong> <?php echo htmlspecialchars($detailData['nama']); ?>
                            </div>
                            <div class="col-md-6">
                                <strong>Email:</strong> <?php echo htmlspecialchars($detailData['email'] ?? '-'); ?>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>No. HP:</strong> <?php echo htmlspecialchars($detailData['nomor_hp'] ?? '-'); ?>
                            </div>
                            <div class="col-md-6">
                                <strong>Jenis:</strong> 
                                <span class="badge bg-info"><?php echo ucfirst($detailData['jenis']); ?></span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <strong>Subjek:</strong><br>
                            <?php echo htmlspecialchars($detailData['subjek']); ?>
                        </div>
                        <div class="mb-3">
                            <strong>Pesan:</strong><br>
                            <div class="border p-3 bg-light rounded">
                                <?php echo nl2br(htmlspecialchars($detailData['pesan'])); ?>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <form method="POST">
                            <input type="hidden" name="id" value="<?php echo $detailData['id']; ?>">
                            
                            <div class="mb-3">
                                <label class="form-label">Balasan</label>
                                <textarea name="balasan" class="form-control" rows="4"><?php echo htmlspecialchars($detailData['balasan'] ?? ''); ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="baru" <?php echo $detailData['status'] === 'baru' ? 'selected' : ''; ?>>Baru</option>
                                    <option value="dibaca" <?php echo $detailData['status'] === 'dibaca' ? 'selected' : ''; ?>>Dibaca</option>
                                    <option value="diproses" <?php echo $detailData['status'] === 'diproses' ? 'selected' : ''; ?>>Diproses</option>
                                    <option value="selesai" <?php echo $detailData['status'] === 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                                </select>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <a href="?page=kontak&admin=1" class="btn btn-secondary">Kembali</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Simpan Balasan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-backdrop fade show"></div>
    <?php endif; ?>

<?php else: ?>
    <!-- Public Contact Form -->
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <i class="fas fa-envelope fa-3x text-primary mb-3"></i>
                            <h2>Kontak & Saran</h2>
                            <p class="text-muted">Sampaikan saran, kritik, atau pertanyaan Anda kepada kami</p>
                        </div>

                        <?php if (isset($_SESSION['success'])): ?>
                            <div class="alert alert-success alert-dismissible fade show">
                                <i class="fas fa-check-circle me-2"></i>
                                <?php echo $_SESSION['success'];
                                unset($_SESSION['success']); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($_SESSION['errors'])): ?>
                            <div class="alert alert-danger alert-dismissible fade show">
                                <ul class="mb-0">
                                    <?php foreach ($_SESSION['errors'] as $error): ?>
                                        <li><?php echo $error; ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                            <?php unset($_SESSION['errors']); ?>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" name="nama" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nomor HP/WhatsApp</label>
                                    <input type="text" name="nomor_hp" class="form-control" placeholder="08xxxxxxxxxx">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Jenis Pesan</label>
                                    <select name="jenis" class="form-select">
                                        <option value="saran">Saran</option>
                                        <option value="kritik">Kritik</option>
                                        <option value="pertanyaan">Pertanyaan</option>
                                        <option value="pengaduan">Pengaduan</option>
                                        <option value="lainnya">Lainnya</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Subjek <span class="text-danger">*</span></label>
                                <input type="text" name="subjek" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Pesan <span class="text-danger">*</span></label>
                                <textarea name="pesan" class="form-control" rows="5" required></textarea>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
                                </button>
                            </div>
                        </form>

                        <?php if ($isAdmin): ?>
                            <div class="text-center mt-4">
                                <a href="?page=kontak&admin=1" class="btn btn-outline-secondary">
                                    <i class="fas fa-cog me-2"></i>Kelola Pesan (Admin)
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="row mt-4 g-4">
                    <div class="col-md-4">
                        <div class="card text-center h-100 shadow-sm border-0">
                            <div class="card-body">
                                <i class="fas fa-map-marker-alt fa-2x text-primary mb-3"></i>
                                <h6 class="fw-bold">Alamat</h6>
                                <p class="text-muted small mb-0">
                                    <?php
                                    $stmt = $pdo->query('SELECT * FROM ' . DB_PREFIX . 'desa_info LIMIT 1');
                                    $desa = $stmt->fetch(PDO::FETCH_ASSOC);
                                    echo htmlspecialchars($desa['alamat_kantor'] ?? 'Kantor Desa');
                                    ?><br>
                                    <?php echo htmlspecialchars($desa['kecamatan'] ?? ''); ?>, <?php echo htmlspecialchars($desa['kabupaten'] ?? ''); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center h-100 shadow-sm border-0">
                            <div class="card-body">
                                <i class="fas fa-envelope fa-2x text-primary mb-3"></i>
                                <h6 class="fw-bold">Email</h6>
                                <p class="text-muted small mb-0"><?php echo htmlspecialchars($desa['email'] ?? 'support@desa.go.id'); ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center h-100 shadow-sm border-0">
                            <div class="card-body">
                                <i class="fas fa-clock fa-2x text-primary mb-3"></i>
                                <h6 class="fw-bold">Jam Layanan</h6>
                                <p class="text-muted small mb-0">Senin - Jumat<br>08:00 - 15:00 WIB</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- GPS Map -->
                <?php if (!empty($desa['latitude']) && !empty($desa['longitude'])): ?>
                    <div class="card mt-4 shadow-sm border-0 overflow-hidden">
                        <div class="card-body p-0">
                            <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
                            <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
                            <div id="contact-map" style="height: 300px;"></div>
                        </div>
                        <div class="card-footer bg-white text-center py-2">
                             <a href="https://www.google.com/maps?q=<?php echo $desa['latitude']; ?>,<?php echo $desa['longitude']; ?>" target="_blank" class="btn btn-sm btn-link text-decoration-none">
                                <i class="fab fa-google me-1"></i> Petunjuk Arah di Google Maps
                             </a>
                        </div>
                    </div>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            var map = L.map('contact-map').setView([<?php echo $desa['latitude']; ?>, <?php echo $desa['longitude']; ?>], 15);
                            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                            }).addTo(map);
                            L.marker([<?php echo $desa['latitude']; ?>, <?php echo $desa['longitude']; ?>]).addTo(map)
                                .bindPopup('<b>Kantor Desa <?php echo htmlspecialchars($desa['nama_desa'] ?? ''); ?></b>')
                                .openPopup();
                        });
                    </script>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/layout_footer.php'; ?>
