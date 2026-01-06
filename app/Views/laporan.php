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
                <p class="text-muted small">Unduh semua data usulan bantuan dalam format Excel (.xls).</p>
                <a href="?page=bantuan&action=export" class="btn btn-outline-success rounded-pill px-4">Download Excel</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4 text-center">
                <i class="fas fa-print fa-3x text-primary mb-3"></i>
                <h5 class="fw-bold">Cetak Laporan Bulanan (PDF)</h5>
                <p class="text-muted small">Generate rekapitulasi usulan berdasarkan bulan dan tahun tertentu.</p>
                
                <form action="index.php" method="GET" target="_blank" class="row g-2 justify-content-center mb-0">
                    <input type="hidden" name="page" value="laporan_usulan">
                    <div class="col-6">
                        <select name="month" class="form-select form-select-sm" required>
                            <option value="">Pilih Bulan</option>
                            <?php
                            $months = [
                                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
                                7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                            ];
                            foreach ($months as $m => $name):
                                ?>
                                <option value="<?php echo $m; ?>" <?php echo (int) date('m') == $m ? 'selected' : ''; ?>><?php echo $name; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-6">
                        <select name="year" class="form-select form-select-sm" required>
                            <?php for ($y = date('Y'); $y >= 2020; $y--): ?>
                                <option value="<?php echo $y; ?>"><?php echo $y; ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-12 mt-2">
                        <button type="submit" class="btn btn-primary rounded-pill px-4 w-100">
                            <i class="fas fa-file-pdf me-2"></i>Cetak Laporan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/layout_footer.php'; ?>
