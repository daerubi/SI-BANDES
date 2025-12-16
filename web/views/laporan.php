<?php include __DIR__ . '/layout_header.php'; ?>

<div class="row mb-4 animate__animated animate__fadeIn">
    <div class="col-md-12">
        <h3 class="fw-bold text-dark ls-tight">Laporan & Rekapitulasi</h3>
        <p class="text-muted">Ringkasan data bantuan sosial desa.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4 text-center">
                <i class="fas fa-file-excel fa-3x text-success mb-3"></i>
                <h5 class="fw-bold">Export Data Usulan</h5>
                <p class="text-muted small">Unduh semua data usulan bantuan dalam format Excel (.csv).</p>
                <a href="?page=bantuan&action=export" class="btn btn-outline-success rounded-pill px-4">Download Excel</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4 text-center">
                <i class="fas fa-print fa-3x text-primary mb-3"></i>
                <h5 class="fw-bold">Cetak Laporan Bulanan</h5>
                <p class="text-muted small">Cetak laporan rekapitulasi bantuan untuk arsip desa.</p>
                <button class="btn btn-outline-primary rounded-pill px-4" disabled>Segera Hadir</button>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/layout_footer.php'; ?>
