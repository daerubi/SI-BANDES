<?php
require_once __DIR__ . '/../Controllers/galeri_controller.php';
include __DIR__ . '/layout_header.php';
?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2><i class="fas fa-images me-2"></i>Galeri & Dokumentasi</h2>
            <p class="text-muted">Kelola foto dokumentasi kegiatan dan infrastruktur desa</p>
        </div>
        <div class="col-md-4 text-end">
            <?php if (in_array($userRole, ['super_admin', 'admin', 'operator'])): ?>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#galeriModal">
                    <i class="fas fa-plus me-2"></i>Tambah Foto
                </button>
            <?php endif; ?>
        </div>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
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

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <input type="hidden" name="page" value="galeri">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Cari judul, deskripsi, lokasi..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="col-md-3">
                    <select name="kategori" class="form-select">
                        <option value="">Semua Kategori</option>
                        <option value="kegiatan" <?php echo $kategori_filter === 'kegiatan' ? 'selected' : ''; ?>>Kegiatan</option>
                        <option value="infrastruktur" <?php echo $kategori_filter === 'infrastruktur' ? 'selected' : ''; ?>>Infrastruktur</option>
                        <option value="bantuan" <?php echo $kategori_filter === 'bantuan' ? 'selected' : ''; ?>>Bantuan</option>
                        <option value="lainnya" <?php echo $kategori_filter === 'lainnya' ? 'selected' : ''; ?>>Lainnya</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search me-2"></i>Cari</button>
                </div>
                <div class="col-md-3">
                    <a href="?page=galeri" class="btn btn-secondary w-100"><i class="fas fa-redo me-2"></i>Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Gallery Grid -->
    <div class="row g-4">
        <?php if (empty($galeriItems)): ?>
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle fa-3x mb-3"></i>
                    <h5>Belum ada foto di galeri</h5>
                    <p class="mb-0">Klik tombol "Tambah Foto" untuk menambahkan dokumentasi</p>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($galeriItems as $item): ?>
                <div class="col-md-4 col-lg-3">
                    <div class="card h-100 shadow-sm hover-shadow">
                        <div class="position-relative">
                            <img src="storage/uploads/galeri/<?php echo htmlspecialchars($item['foto']); ?>" 
                                 class="card-img-top" 
                                 alt="<?php echo htmlspecialchars($item['judul']); ?>"
                                 style="height: 200px; object-fit: cover; cursor: pointer;"
                                 data-bs-toggle="modal"
                                 data-bs-target="#viewModal<?php echo $item['id']; ?>">
                            <span class="badge bg-<?php
        echo $item['kategori'] === 'kegiatan'
            ? 'primary'
            : ($item['kategori'] === 'infrastruktur'
                ? 'success'
                : ($item['kategori'] === 'bantuan' ? 'warning' : 'secondary'));
        ?> position-absolute top-0 start-0 m-2">
                                <?php echo ucfirst($item['kategori']); ?>
                            </span>
                            <?php if ($item['status'] === 'draft'): ?>
                                <span class="badge bg-danger position-absolute top-0 end-0 m-2">Draft</span>
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <h6 class="card-title"><?php echo htmlspecialchars($item['judul']); ?></h6>
                            <p class="card-text small text-muted">
                                <?php echo htmlspecialchars(substr($item['deskripsi'], 0, 80)); ?>
                                <?php echo strlen($item['deskripsi']) > 80 ? '...' : ''; ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="fas fa-eye me-1"></i><?php echo $item['views']; ?>
                                </small>
                                <small class="text-muted">
                                    <?php echo date('d/m/Y', strtotime($item['tanggal_foto'] ?? $item['created_at'])); ?>
                                </small>
                            </div>
                        </div>
                        <?php if (in_array($userRole, ['super_admin', 'admin', 'operator'])): ?>
                            <div class="card-footer bg-transparent border-top-0">
                                <div class="btn-group w-100">
                                    <a href="?page=galeri&edit=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="?page=galeri&action=delete&id=<?php echo $item['id']; ?>" 
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Yakin ingin menghapus foto ini?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- View Modal -->
                <div class="modal fade" id="viewModal<?php echo $item['id']; ?>" tabindex="-1">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title"><?php echo htmlspecialchars($item['judul']); ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <img src="storage/uploads/galeri/<?php echo htmlspecialchars($item['foto']); ?>" 
                                     class="img-fluid mb-3" 
                                     alt="<?php echo htmlspecialchars($item['judul']); ?>">
                                <p><?php echo nl2br(htmlspecialchars($item['deskripsi'])); ?></p>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <strong>Kategori:</strong> <?php echo ucfirst($item['kategori']); ?>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Lokasi:</strong> <?php echo htmlspecialchars($item['lokasi']); ?>
                                    </div>
                                    <div class="col-md-6 mt-2">
                                        <strong>Tanggal:</strong> <?php echo date('d F Y', strtotime($item['tanggal_foto'] ?? $item['created_at'])); ?>
                                    </div>
                                    <div class="col-md-6 mt-2">
                                        <strong>Diupload oleh:</strong> <?php echo htmlspecialchars($item['uploader_name']); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
        <nav class="mt-4">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?php echo $i === $page_num ? 'active' : ''; ?>">
                        <a class="page-link" href="?page=galeri&p=<?php echo $i; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?><?php echo $kategori_filter ? '&kategori=' . $kategori_filter : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="galeriModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title"><?php echo $editData ? 'Edit' : 'Tambah'; ?> Foto Galeri</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <?php if ($editData): ?>
                        <input type="hidden" name="id" value="<?php echo $editData['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Judul <span class="text-danger">*</span></label>
                        <input type="text" name="judul" class="form-control" required 
                               value="<?php echo $editData ? htmlspecialchars($editData['judul']) : ''; ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3"><?php echo $editData ? htmlspecialchars($editData['deskripsi']) : ''; ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Foto <?php echo $editData ? '' : '<span class="text-danger">*</span>'; ?></label>
                        <input type="file" name="foto" class="form-control" accept="image/*" <?php echo $editData ? '' : 'required'; ?>>
                        <small class="text-muted">Format: JPG, PNG, GIF. Maksimal 5MB</small>
                        <?php if ($editData && $editData['foto']): ?>
                            <div class="mt-2">
                                <img src="storage/uploads/galeri/<?php echo htmlspecialchars($editData['foto']); ?>" 
                                     class="img-thumbnail" style="max-height: 150px;">
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="kategori" class="form-select">
                                <option value="kegiatan" <?php echo ($editData && $editData['kategori'] === 'kegiatan') ? 'selected' : ''; ?>>Kegiatan</option>
                                <option value="infrastruktur" <?php echo ($editData && $editData['kategori'] === 'infrastruktur') ? 'selected' : ''; ?>>Infrastruktur</option>
                                <option value="bantuan" <?php echo ($editData && $editData['kategori'] === 'bantuan') ? 'selected' : ''; ?>>Bantuan</option>
                                <option value="lainnya" <?php echo ($editData && $editData['kategori'] === 'lainnya') ? 'selected' : ''; ?>>Lainnya</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Foto</label>
                            <input type="date" name="tanggal_foto" class="form-control" 
                                   value="<?php echo $editData ? $editData['tanggal_foto'] : date('Y-m-d'); ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Lokasi</label>
                        <input type="text" name="lokasi" class="form-control" 
                               value="<?php echo $editData ? htmlspecialchars($editData['lokasi']) : ''; ?>"
                               placeholder="Contoh: Balai Desa, RT 02 RW 03">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="published" <?php echo ($editData && $editData['status'] === 'published') ? 'selected' : ''; ?>>Published</option>
                            <option value="draft" <?php echo ($editData && $editData['status'] === 'draft') ? 'selected' : ''; ?>>Draft</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i><?php echo $editData ? 'Update' : 'Simpan'; ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if ($editData): ?>
<script>
    // Auto open modal if editing
    window.addEventListener('DOMContentLoaded', function() {
        new bootstrap.Modal(document.getElementById('galeriModal')).show();
    });
</script>
<?php endif; ?>

<style>
.hover-shadow {
    transition: all 0.3s ease;
}
.hover-shadow:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.15) !important;
}
</style>

<?php include __DIR__ . '/layout_footer.php'; ?>
