<?php
require_once __DIR__ . '/../Controllers/berita_controller.php';
include __DIR__ . '/layout_header.php';
?>

<?php if ($beritaDetail): ?>
    <!-- Detail View -->
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <a href="?page=berita" class="btn btn-outline-primary mb-3">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Berita
                </a>
                
                <article class="card shadow-sm">
                    <?php if ($beritaDetail['gambar_utama']): ?>
                        <img src="storage/uploads/berita/<?php echo htmlspecialchars($beritaDetail['gambar_utama']); ?>" 
                             class="card-img-top" 
                             alt="<?php echo htmlspecialchars($beritaDetail['judul']); ?>"
                             style="max-height: 400px; object-fit: cover;">
                    <?php endif; ?>
                    
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <span class="badge bg-<?php
    echo $beritaDetail['kategori'] === 'pengumuman'
        ? 'danger'
        : ($beritaDetail['kategori'] === 'kegiatan'
            ? 'primary'
            : ($beritaDetail['kategori'] === 'bantuan' ? 'warning' : 'info'));
?> me-2">
                                <?php echo ucfirst($beritaDetail['kategori']); ?>
                            </span>
                            <?php if ($beritaDetail['is_featured']): ?>
                                <span class="badge bg-success">Featured</span>
                            <?php endif; ?>
                        </div>
                        
                        <h1 class="mb-3"><?php echo htmlspecialchars($beritaDetail['judul']); ?></h1>
                        
                        <div class="d-flex align-items-center text-muted mb-4">
                            <i class="fas fa-user me-2"></i>
                            <span class="me-3"><?php echo htmlspecialchars($beritaDetail['penulis_name']); ?></span>
                            <i class="fas fa-calendar me-2"></i>
                            <span class="me-3"><?php echo date('d F Y', strtotime($beritaDetail['published_at'])); ?></span>
                            <i class="fas fa-eye me-2"></i>
                            <span><?php echo number_format($beritaDetail['views']); ?> views</span>
                        </div>
                        
                        <div class="content">
                            <?php echo $beritaDetail['konten']; ?>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </div>
<?php else: ?>
    <!-- List View -->
    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-md-8">
                <h2><i class="fas fa-newspaper me-2"></i>Berita & Informasi</h2>
                <p class="text-muted">Informasi terbaru seputar kegiatan dan pengumuman desa</p>
            </div>
            <div class="col-md-4 text-end">
                <?php if ($isAdmin): ?>
                    <a href="?page=berita_admin" class="btn btn-primary">
                        <i class="fas fa-cog me-2"></i>Kelola Berita
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Filters -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <input type="hidden" name="page" value="berita">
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
                        <a href="?page=berita" class="btn btn-secondary w-100"><i class="fas fa-redo me-2"></i>Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- News List -->
        <?php if (empty($beritaItems)): ?>
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle fa-3x mb-3"></i>
                <h5>Belum ada berita</h5>
                <p class="mb-0">Saat ini belum ada berita yang dipublikasikan</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($beritaItems as $item): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm hover-shadow">
                            <?php if ($item['gambar_utama']): ?>
                                <img src="storage/uploads/berita/<?php echo htmlspecialchars($item['gambar_utama']); ?>" 
                                     class="card-img-top" 
                                     alt="<?php echo htmlspecialchars($item['judul']); ?>"
                                     style="height: 200px; object-fit: cover;">
                            <?php else: ?>
                                <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="fas fa-newspaper fa-4x text-muted"></i>
                                </div>
                            <?php endif; ?>
                            
                            <div class="card-body">
                                <div class="mb-2">
                                    <span class="badge bg-<?php
            echo $item['kategori'] === 'pengumuman'
                ? 'danger'
                : ($item['kategori'] === 'kegiatan'
                    ? 'primary'
                    : ($item['kategori'] === 'bantuan' ? 'warning' : 'info'));
?>">
                                        <?php echo ucfirst($item['kategori']); ?>
                                    </span>
                                    <?php if ($item['is_featured']): ?>
                                        <span class="badge bg-success">Featured</span>
                                    <?php endif; ?>
                                </div>
                                
                                <h5 class="card-title"><?php echo htmlspecialchars($item['judul']); ?></h5>
                                <p class="card-text text-muted small">
                                    <?php echo htmlspecialchars(substr($item['ringkasan'] ?? strip_tags($item['konten']), 0, 120)); ?>...
                                </p>
                                
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>
                                        <?php echo date('d/m/Y', strtotime($item['published_at'] ?? $item['created_at'])); ?>
                                    </small>
                                    <a href="?page=berita&slug=<?php echo $item['slug']; ?>" class="btn btn-sm btn-outline-primary">
                                        Baca Selengkapnya
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <nav class="mt-4">
                    <ul class="pagination justify-content-center">
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?php echo $i === $page_num ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=berita&p=<?php echo $i; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?><?php echo $kategori_filter ? '&kategori=' . $kategori_filter : ''; ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
<?php endif; ?>

<style>
.hover-shadow {
    transition: all 0.3s ease;
}
.hover-shadow:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.15) !important;
}
.content {
    line-height: 1.8;
}
.content img {
    max-width: 100%;
    height: auto;
}
</style>

<?php include __DIR__ . '/layout_footer.php'; ?>
