<?php
// Fasilitas / Infrastruktur Desa View
// Handles: Rumah Ibadah, Pendidikan, Kesehatan, etc.

// Ensure Table Exists
try {
    $pdo->query("SELECT 1 FROM " . DB_PREFIX . "fasilitas_desa LIMIT 1");
} catch (Exception $e) {
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS " . DB_PREFIX . "fasilitas_desa (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nama_fasilitas VARCHAR(100) NOT NULL,
            kategori VARCHAR(50) NOT NULL,
            kondisi VARCHAR(50) DEFAULT 'Baik',
            alamat TEXT,
            keterangan TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
    } catch (Exception $ex) {
        die("Gagal membuat tabel fasilitas: " . $ex->getMessage());
    }
}

$message = '';
$error = '';

// Handle Add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    try {
        $stmt = $pdo->prepare("INSERT INTO " . DB_PREFIX . "fasilitas_desa (nama_fasilitas, kategori, kondisi, alamat, keterangan) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['nama_fasilitas'],
            $_POST['kategori'],
            $_POST['kondisi'],
            $_POST['alamat'],
            $_POST['keterangan']
        ]);
        $message = "Fasilitas berhasil ditambahkan.";
    } catch (Exception $e) {
        $error = "Gagal menambah: " . $e->getMessage();
    }
}

// Handle Delete
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM " . DB_PREFIX . "fasilitas_desa WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $message = "Fasilitas berhasil dihapus.";
}

include __DIR__ . '/layout_header.php';

// Fetch Data
$stmt = $pdo->query("SELECT * FROM " . DB_PREFIX . "fasilitas_desa ORDER BY created_at DESC");
$fasilitas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="section-title">Data Fasilitas Desa</h2>
        <p class="text-muted">Inventaris Rumah Ibadah, Pendidikan, dan Infrastruktur.</p>
    </div>
    <div class="col-md-6 text-end">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addFasilitasModal">
            <i class="fas fa-plus me-2"></i> Tambah Fasilitas
        </button>
    </div>
</div>

<?php if ($message): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle me-2"></i> <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Nama Fasilitas</th>
                        <th>Kategori</th>
                        <th>Kondisi</th>
                        <th>Alamat</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($fasilitas)): ?>
                        <tr><td colspan="5" class="text-center py-5 text-muted">Belum ada data fasilitas.</td></tr>
                    <?php else: ?>
                        <?php foreach ($fasilitas as $row): ?>
                        <tr>
                            <td class="ps-4 fw-bold"><?php echo htmlspecialchars($row['nama_fasilitas']); ?></td>
                            <td><span class="badge bg-info text-dark"><?php echo $row['kategori']; ?></span></td>
                            <td>
                                <?php 
                                $badge = 'success';
                                if($row['kondisi'] == 'Rusak Ringan') $badge = 'warning';
                                if($row['kondisi'] == 'Rusak Berat') $badge = 'danger';
                                ?>
                                <span class="badge bg-<?php echo $badge; ?>"><?php echo $row['kondisi']; ?></span>
                            </td>
                            <td><?php echo htmlspecialchars($row['alamat']); ?></td>
                            <td class="text-end pe-4">
                                <a href="?page=fasilitas&action=delete&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-light text-danger" onclick="return confirm('Hapus item ini?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addFasilitasModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Fasilitas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    <div class="mb-3">
                        <label class="form-label">Nama Fasilitas</label>
                        <input type="text" name="nama_fasilitas" class="form-control" placeholder="Contoh: Masjid Al-Ikhlas" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="kategori" class="form-select" required>
                                <option value="Rumah Ibadah">Rumah Ibadah</option>
                                <option value="Pendidikan">Pendidikan (Sekolah/Madrasah)</option>
                                <option value="Kesehatan">Kesehatan (Posyandu/Puskesmas)</option>
                                <option value="Fisik Umum">Fisik Umum (Jalan/Jembatan)</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kondisi</label>
                            <select name="kondisi" class="form-select">
                                <option value="Baik">Baik</option>
                                <option value="Rusak Ringan">Rusak Ringan</option>
                                <option value="Rusak Berat">Rusak Berat</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat / Lokasi</label>
                        <textarea name="alamat" class="form-control" rows="2" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan Tambahan</label>
                        <textarea name="keterangan" class="form-control" rows="2"></textarea>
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

<?php include __DIR__ . '/layout_footer.php'; ?>
