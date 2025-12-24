<?php foreach ($usulan as $row): 
$statusColor = $row['status'] == 'disetujui' ? 'success' : ($row['status'] == 'ditolak' ? 'danger' : 'warning');
?>
<div class="col-md-12 mb-3">
<div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
    <div class="card-body p-0">
        <div class="row g-0">
            <!-- Left Side: Status & ID -->
            <div class="col-md-2 bg-light d-flex flex-column align-items-center justify-content-center p-3 text-center border-end-md border-bottom border-bottom-md-0">
                <span class="badge bg-<?php echo $statusColor; ?> mb-2 px-3 py-2 rounded-pill"><?php echo strtoupper($row['status']); ?></span>
                <div class="d-flex d-md-block gap-3 align-items-center justify-content-center">
                    <div>
                        <div class="small text-muted mb-0 mb-md-1">Kode</div>
                        <div class="fw-bold font-monospace"><?php echo $row['kode_usulan']; ?></div>
                    </div>
                </div>
            </div>
            
            <!-- Middle: Main Information -->
            <div class="col-md-7 p-3 p-md-4">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start mb-2">
                    <h5 class="fw-bold mb-1 text-dark text-truncate w-100"><?php echo htmlspecialchars($row['nama_lengkap']); ?></h5>
                    <span class="badge bg-white border text-dark mt-1 mt-md-0">
                        <?php echo ucfirst(str_replace('_', ' ', $row['kategori_bantuan'])); ?>
                    </span>
                </div>
                
                <div class="row g-2 mb-2 small">
                    <div class="col-6">
                        <small class="text-muted">NIK: <?php echo $row['nik']; ?></small>
                    </div>
                    <div class="col-6">
                        <small class="text-muted">KK: <?php echo $row['no_kk']; ?></small>
                    </div>
                </div>

                <p class="mb-0 small text-secondary" style="display: -webkit-box; -webkit-line-clamp: 2; line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                    <?php echo htmlspecialchars($row['deskripsi_kebutuhan']); ?>
                </p>
            </div>

            <!-- Right: Actions -->
            <div class="col-md-3 bg-light border-start-md p-3 d-flex align-items-center justify-content-center border-top border-top-md-0">
                <div class="d-grid gap-2 w-100">
                    <a href="?page=bantuan&action=detail&id=<?php echo $row['id']; ?>" class="btn btn-primary rounded-pill btn-sm ajax-link">
                        Lihat Detail <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<?php endforeach; ?>
<?php if (empty($usulan)): ?>
<div class="col-12 text-center py-5">
<i class="fas fa-inbox fa-3x text-muted opacity-25 mb-3"></i>
<p class="text-muted">Tidak ada data usulan.</p>
</div>
<?php endif; ?>
