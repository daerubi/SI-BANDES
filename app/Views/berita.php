<?php include __DIR__ . '/layout_header.php'; ?>

<div class="row mb-4 animate__animated animate__fadeIn">
    <div class="col-md-12">
        <h3 class="fw-bold text-dark ls-tight">Berita Desa</h3>
        <p class="text-muted">Informasi terbaru seputar kegiatan dan pengumuman desa.</p>
    </div>
</div>

<div class="row g-4 animate__animated animate__fadeInUp">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-5 text-center">
                <i class="fas fa-newspaper fa-4x text-primary mb-4 opacity-50"></i>
                <h4 class="fw-bold">Belum Ada Berita</h4>
                <p class="text-muted">Saat ini belum ada berita atau pengumuman yang diterbitkan.</p>
                <a href="?page=dashboard" class="btn btn-primary rounded-pill px-4">Kembali ke Dashboard</a>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/layout_footer.php'; ?>
