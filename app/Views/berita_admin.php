<?php
require_once __DIR__ . '/../Controllers/berita_controller.php';
checkRole(['super_admin', 'admin', 'operator']);
include __DIR__ . '/layout_header.php';
?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2><i class="fas fa-newspaper me-2"></i>Kelola Berita</h2>
            <p class="text-muted">Manajemen berita dan informasi desa</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="?page=berita" class="btn btn-outline-secondary me-2">
                <i class="fas fa-eye me-2"></i>Lihat Publik
            </a>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#beritaModal">
                <i class="fas fa-plus me-2"></i>Tambah Berita
            </button>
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
                <input type="hidden" name="page" value="berita_admin">
                <div class="col-md-5">
                    <input type="text" name="search" class="form-control" placeholder="Cari berita..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="col-md-3">
                    <select name="kategori" class="form-select">
                        <option value="">Semua Kategori</option>
                        <option value="pengumuman" <?php echo $kategori_filter === 'pengumuman' ? 'selected' : ''; ?>>Pengumuman</option>
                        <option value="kegiatan" <?php echo $kategori_filter === 'kegiatan' ? 'selected' : ''; ?>>Kegiatan</option>
                        <option value="informasi" <?php echo $kategori_filter === 'informasi' ? 'selected' : ''; ?>>Informasi</option>
                        <option value="bantuan" <?php echo $kategori_filter === 'bantuan' ? 'selected' : ''; ?>>Bantuan</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search me-2"></i>Cari</button>
                </div>
                <div class="col-md-2">
                    <a href="?page=berita_admin" class="btn btn-secondary w-100"><i class="fas fa-redo me-2"></i>Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- News Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="40%">Judul</th>
                            <th width="15%">Kategori</th>
                            <th width="10%">Status</th>
                            <th width="10%">Views</th>
                            <th width="15%">Tanggal</th>
                            <th width="5%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($beritaItems)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="fas fa-info-circle fa-2x text-muted mb-2"></i>
                                    <p class="text-muted mb-0">Belum ada berita</p>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($beritaItems as $idx => $item): ?>
                                <tr>
                                    <td><?php echo $offset + $idx + 1; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($item['judul']); ?></strong>
                                        <?php if ($item['is_featured']): ?>
                                            <span class="badge bg-success ms-2">Featured</span>
                                        <?php endif; ?>
                                        <br>
                                        <small class="text-muted">oleh <?php echo htmlspecialchars($item['penulis_name']); ?></small>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php
        echo $item['kategori'] === 'pengumuman'
            ? 'danger'
            : ($item['kategori'] === 'kegiatan'
                ? 'primary'
                : ($item['kategori'] === 'bantuan' ? 'warning' : 'info'));
        ?>">
                                            <?php echo ucfirst($item['kategori']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo $item['status'] === 'published' ? 'success' : ($item['status'] === 'draft' ? 'warning' : 'secondary'); ?>">
                                            <?php echo ucfirst($item['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo number_format($item['views']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($item['published_at'] ?? $item['created_at'])); ?></td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="?page=berita_admin&edit=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="?page=berita_admin&action=delete&id=<?php echo $item['id']; ?>" 
                                               class="btn btn-sm btn-outline-danger"
                                               onclick="return confirm('Yakin ingin menghapus berita ini?')"
                                               title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <nav class="mt-3">
                    <ul class="pagination justify-content-center">
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?php echo $i === $page_num ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=berita_admin&p=<?php echo $i; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?><?php echo $kategori_filter ? '&kategori=' . $kategori_filter : ''; ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="beritaModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title"><?php echo $editData ? 'Edit' : 'Tambah'; ?> Berita</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <?php if ($editData): ?>
                        <input type="hidden" name="id" value="<?php echo $editData['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label">Judul <span class="text-danger">*</span></label>
                                <input type="text" name="judul" class="form-control" required 
                                       value="<?php echo $editData ? htmlspecialchars($editData['judul']) : ''; ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Ringkasan</label>
                                <textarea name="ringkasan" class="form-control" rows="2" maxlength="500"><?php echo $editData ? htmlspecialchars($editData['ringkasan']) : ''; ?></textarea>
                                <small class="text-muted">Maksimal 500 karakter</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Konten <span class="text-danger">*</span></label>
                                <textarea name="konten" class="form-control" rows="10" required><?php echo $editData ? htmlspecialchars($editData['konten']) : ''; ?></textarea>
                                <small class="text-muted">Gunakan HTML untuk formatting</small>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Gambar Utama</label>
                                <input type="file" name="gambar_utama" class="form-control" accept="image/*">
                                <small class="text-muted">Format: JPG, PNG, GIF. Maks 5MB</small>
                                <?php if ($editData && $editData['gambar_utama']): ?>
                                    <div class="mt-2">
                                        <img src="storage/uploads/berita/<?php echo htmlspecialchars($editData['gambar_utama']); ?>" 
                                             class="img-thumbnail" style="max-height: 150px;">
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Kategori</label>
                                <select name="kategori" class="form-select">
                                    <option value="pengumuman" <?php echo ($editData && $editData['kategori'] === 'pengumuman') ? 'selected' : ''; ?>>Pengumuman</option>
                                    <option value="kegiatan" <?php echo ($editData && $editData['kategori'] === 'kegiatan') ? 'selected' : ''; ?>>Kegiatan</option>
                                    <option value="informasi" <?php echo ($editData && $editData['kategori'] === 'informasi') ? 'selected' : ''; ?>>Informasi</option>
                                    <option value="bantuan" <?php echo ($editData && $editData['kategori'] === 'bantuan') ? 'selected' : ''; ?>>Bantuan</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="draft" <?php echo ($editData && $editData['status'] === 'draft') ? 'selected' : ''; ?>>Draft</option>
                                    <option value="published" <?php echo ($editData && $editData['status'] === 'published') ? 'selected' : ''; ?>>Published</option>
                                    <option value="archived" <?php echo ($editData && $editData['status'] === 'archived') ? 'selected' : ''; ?>>Archived</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_featured" id="isFeatured" 
                                           <?php echo ($editData && $editData['is_featured']) ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="isFeatured">
                                        Tampilkan sebagai Featured
                                    </label>
                                </div>
                            </div>
                        </div>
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
    window.addEventListener('DOMContentLoaded', function() {
        new bootstrap.Modal(document.getElementById('beritaModal')).show();
    });
</script>
<?php endif; ?>

<?php include __DIR__ . '/layout_footer.php'; ?>
