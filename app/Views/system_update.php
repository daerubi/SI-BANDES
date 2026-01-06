<?php

/**
 * app/Views/system_update.php
 * System Update & Database Patch Management
 *
 * Enhanced version with:
 * - Local change detection
 * - Robust Git execution
 * - Database multi-query patch support
 */
$message = '';
$output = '';
$currentBranch = 'main';
$currentCommit = 'N/A';
$lastCommitMsg = '-';
$localChanges = [];

// 1. Detect Git Availability & Metadata
$isGitAvailable = false;
$gitVersion = '';

if (function_exists('shell_exec')) {
    $gitVersion = @shell_exec('git --version');
    $isGitAvailable = (bool) $gitVersion;

    if ($isGitAvailable) {
        // Get Metadata
        $currentBranch = trim(@shell_exec('git rev-parse --abbrev-ref HEAD') ?: 'main');
        $currentCommit = trim(@shell_exec('git rev-parse --short HEAD') ?: 'N/A');
        $lastCommitMsg = trim(@shell_exec('git log -1 --pretty=%B') ?: '-');

        // Check for local modifications
        $statusPorcelain = @shell_exec('git status --porcelain');
        if ($statusPorcelain) {
            $lines = explode("\n", trim($statusPorcelain));
            foreach ($lines as $line) {
                if (!empty($line))
                    $localChanges[] = $line;
            }
        }
    }
}

// 2. Scan for Database Patches (.sql files in root)
$patchDir = __DIR__ . '/../../';
$patches = glob($patchDir . '*.sql');
$patchFiles = array_map('basename', $patches);

// Action: Check Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'check_update') {
    if (!$isGitAvailable) {
        $message = '<div class="alert alert-danger border-0 shadow-sm"><i class="fas fa-exclamation-triangle me-2"></i> Git tidak terdeteksi atau fungsi eksekusi dinonaktifkan di server.</div>';
    } else {
        $fetch = shell_exec('git fetch --all 2>&1');
        $status = shell_exec('git status -uno 2>&1');

        $remoteBranch = "origin/$currentBranch";
        $aheadCount = trim(shell_exec("git rev-list --count $currentBranch..$remoteBranch 2>&1") ?: '0');

        $outputRaw = "PERIKSA PEMBARUAN:\n------------------\n$fetch\n\nSTATUS SAAT INI:\n$status";
        $output = "<pre class='bg-dark text-white p-3 rounded-4 mt-3 small' style='max-height: 300px; overflow: auto;'>" . htmlspecialchars($outputRaw) . '</pre>';

        if (is_numeric($aheadCount) && (int) $aheadCount > 0) {
            $message = '<div class="alert alert-warning border-0 shadow-sm animate__animated animate__flash"><i class="fas fa-cloud-download-alt me-2"></i> Terdeteksi <b>' . $aheadCount . '</b> update baru di GitHub!</div>';
        } else {
            $message = '<div class="alert alert-success border-0 shadow-sm"><i class="fas fa-check-circle me-2"></i> Sistem sudah menggunakan versi terbaru pada branch <b>' . $currentBranch . '</b>.</div>';
        }
    }
}

// Action: Update Now (Git Sync)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_now') {
    if ($isGitAvailable) {
        $commands = [
            'git fetch --all 2>&1',
            "git reset --hard origin/$currentBranch 2>&1",
            "git pull origin $currentBranch 2>&1",
            'git gc --prune=now 2>&1'
        ];

        $outputRaw = "MEMULAI PROSES UPDATE (HARD RESET)...\n\n";
        foreach ($commands as $cmd) {
            $outputRaw .= "Executing: $cmd\n";
            $res = shell_exec($cmd);
            $outputRaw .= ($res ?: 'Done.') . "\n\n";
        }

        $output = "<pre class='bg-dark text-white p-3 rounded-4 mt-3 small' style='max-height: 400px; overflow: auto;'>" . htmlspecialchars($outputRaw) . '</pre>';

        if (strpos($outputRaw, 'HEAD is now at') !== false || strpos($outputRaw, 'Updating') !== false || strpos($outputRaw, 'Already up to date') !== false) {
            $message = '<div class="alert alert-success border-0 shadow-sm"><i class="fas fa-check-circle me-2"></i> Update Berhasil! File sistem telah diperbaharui sesuai repositori GitHub.</div>';
            // Refresh metadata
            $currentCommit = trim(@shell_exec('git rev-parse --short HEAD') ?: 'N/A');
        } else {
            $message = '<div class="alert alert-danger border-0 shadow-sm"><i class="fas fa-times-circle me-2"></i> Update Gagal. Periksa output terminal untuk detail kesalahan.</div>';
        }
    }
}

// Action: Run SQL Patch
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'run_patch') {
    $file = $_POST['patch_file'] ?? '';
    if ($file && in_array($file, $patchFiles)) {
        try {
            if (!isset($pdo))
                throw new Exception('Koneksi database (PDO) tidak tersedia.');

            $sql = file_get_contents($patchDir . $file);
            if ($sql === false)
                throw new Exception('Gagal membaca file SQL.');

            $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, 1);
            $pdo->exec($sql);

            $message = '<div class="alert alert-success border-0 shadow-sm"><i class="fas fa-check-circle me-2"></i> Patch <b>' . htmlspecialchars($file) . '</b> berhasil diterapkan ke database!</div>';
        } catch (Exception $e) {
            $message = '<div class="alert alert-danger border-0 shadow-sm"><i class="fas fa-bug me-2"></i> Gagal menjalankan patch: ' . $e->getMessage() . '</div>';
        }
    }
}

include __DIR__ . '/layout_header.php';
?>

<div class="row justify-content-center animate__animated animate__fadeIn">
    <div class="col-md-10">
        <!-- Header Section -->
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden mb-4">
            <div class="card-header bg-white border-bottom py-4">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3 me-3">
                        <i class="fas fa-sync-alt fa-2x animate__animated animate__rotateIn"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold">Pusat Pemeliharaan Sistem</h4>
                        <p class="text-muted small mb-0">Kelola pembaruan kode sumber dan patch database secara terpusat.</p>
                    </div>
                </div>
            </div>
            
            <div class="card-body p-4">
                <?php if ($message) echo $message; ?>

                <!-- Metadata Row -->
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 bg-light h-100">
                            <label class="x-small text-muted text-uppercase fw-bold mb-1 d-block">Versi Saat Ini</label>
                            <span class="badge bg-dark rounded-pill px-3">#<?php echo $currentCommit; ?></span>
                            <span class="small ms-1 fw-bold text-primary"><?php echo $currentBranch; ?></span>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="p-3 border rounded-3 bg-light h-100">
                            <label class="x-small text-muted text-uppercase fw-bold mb-1 d-block">Commit Terakhir</label>
                            <div class="small text-truncate fw-medium" title="<?php echo htmlspecialchars($lastCommitMsg); ?>">
                                <i class="fas fa-quote-left me-2 opacity-50"></i><?php echo htmlspecialchars($lastCommitMsg); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <!-- Update Files -->
                    <div class="col-lg-7">
                        <div class="p-4 border rounded-4 h-100 bg-white shadow-sm">
                            <h5 class="fw-bold mb-3 d-flex align-items-center">
                                <i class="fab fa-github me-2 text-dark"></i> Update Kode (GitHub)
                            </h5>
                            
                            <?php if (!empty($localChanges)): ?>
                                <div class="alert alert-danger py-2 px-3 small border-0 bg-opacity-10 bg-danger mb-3">
                                    <h6 class="fw-bold mb-1" style="font-size: 0.8rem;"><i class="fas fa-exclamation-circle me-1"></i> Perubahan Lokal Terdeteksi:</h6>
                                    <div style="max-height: 80px; overflow-y: auto;">
                                        <?php foreach ($localChanges as $change): ?>
                                            <div class="text-nowrap opacity-75" style="font-size: 0.7rem;">• <?php echo htmlspecialchars($change); ?></div>
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="mt-1 fw-bold" style="font-size: 0.7rem;">Semua file di atas akan TERHAPUS jika Anda melakukan "Update Sekarang".</div>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-success py-2 px-3 small border-0 bg-opacity-10 bg-success mb-3">
                                    <i class="fas fa-check-circle me-1"></i> File sistem bersih. Tidak ada modifikasi lokal.
                                </div>
                            <?php endif; ?>

                            <div class="d-grid gap-2">
                                <form method="POST">
                                    <input type="hidden" name="action" value="check_update">
                                    <button type="submit" class="btn btn-outline-primary w-100 rounded-pill py-2">
                                        <i class="fas fa-search me-2"></i> Periksa Update Baru
                                    </button>
                                </form>
                                <form method="POST" id="mainUpdateForm">
                                    <input type="hidden" name="action" value="update_now">
                                    <button type="button" class="btn btn-primary w-100 rounded-pill py-2 shadow-sm fw-bold" onclick="confirmGitUpdate(event)">
                                        <i class="fas fa-cloud-download-alt me-2"></i> Update Sekarang
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Database Patches -->
                    <div class="col-lg-5">
                        <div class="p-4 border rounded-4 h-100 bg-white shadow-sm">
                            <h5 class="fw-bold mb-3 d-flex align-items-center">
                                <i class="fas fa-database me-2 text-success"></i> Database Patch
                            </h5>
                            <p class="text-muted small">Terapkan struktur tabel terbaru dari file SQL yang Anda unggah ke direktori root.</p>
                            
                            <?php if (empty($patchFiles)): ?>
                                <div class="text-center py-5 bg-light rounded-3 border-dashed">
                                    <i class="fas fa-check-circle text-success fa-3x mb-3 opacity-25"></i>
                                    <div class="small text-muted">Struktur Database Sinkron</div>
                                    <div class="x-small text-muted">(Tidak ada file .sql baru)</div>
                                </div>
                            <?php else: ?>
                                <div class="list-group list-group-flush small">
                                    <?php foreach ($patchFiles as $file): ?>
                                        <div class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent border-dashed">
                                            <span class="text-truncate fw-medium" title="<?php echo htmlspecialchars($file); ?>" style="max-width: 160px;">
                                                <i class="fas fa-file-code text-primary me-2"></i><?php echo $file; ?>
                                            </span>
                                            <form method="POST" onsubmit="return confirm('Terapkan patch database ini?')">
                                                <input type="hidden" name="action" value="run_patch">
                                                <input type="hidden" name="patch_file" value="<?php echo $file; ?>">
                                                <button type="submit" class="btn btn-sm btn-success rounded-pill py-0 px-3" style="font-size: 0.7rem;">Run</button>
                                            </form>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Console Output -->
                <?php if ($output): ?>
                    <div class="mt-5 animate__animated animate__fadeIn">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                             <h6 class="fw-bold mb-0 small text-muted text-uppercase letter-spacing-1">Terminal Activity Log:</h6>
                             <span class="badge bg-secondary rounded-pill x-small"><?php echo date('H:i:s'); ?></span>
                        </div>
                        <?php echo $output; ?>
                    </div>
                <?php endif; ?>

            </div>

            <!-- Footer Action -->
            <div class="card-footer bg-light border-top-0 p-4">
                <div class="row align-items-center text-center text-md-start">
                    <div class="col-md-7 mb-3 mb-md-0">
                        <h6 class="fw-bold mb-1 small">Langkah Penyelamatan Data (Rekomendasi)</h6>
                        <p class="x-small text-muted mb-0">Klik tombol di samping untuk mengamankan data sebelum memulai pembaruan besar.</p>
                    </div>
                    <div class="col-md-5 text-md-end d-flex gap-2 justify-content-center justify-content-md-end">
                        <a href="app/Controllers/backup.php?action=create" class="btn btn-dark rounded-pill px-3 btn-sm">
                            <i class="fas fa-database me-1"></i> Data SQL
                        </a>
                        <a href="app/Controllers/backup.php?action=full" class="btn btn-outline-dark rounded-pill px-3 btn-sm">
                             Full Archive
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center text-muted x-small opacity-75">
            Server: <?php echo $_SERVER['SERVER_SOFTWARE']; ?> | PHP Interface: <?php echo php_sapi_name(); ?> | Path: <?php echo getcwd(); ?>
        </div>
    </div>
</div>

<script>
function confirmGitUpdate(e) {
    if (confirm('KONFIRMASI TINDAKAN KRITIS:\n\nSistem akan menghapus paksa perubahan lokal (Hard Reset) dan menarik versi file terbaru dari GitHub.\n\nHarap pastikan Anda sudah membackup Database dan file Konfigurasi.\n\nLanjutkan?')) {
        const btn = e.target.closest('button');
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyelaraskan Sistem...';
        btn.disabled = true;
        document.getElementById('mainUpdateForm').submit();
    }
}
</script>

<style>
    .border-dashed { border: 1px dashed #dee2e6 !important; }
    .x-small { font-size: 0.75rem; }
    .letter-spacing-1 { letter-spacing: 1px; }
    .border-dashed { border-bottom: 2px dashed #f8f9fa; }
    pre { border: 1px solid #343a40; }
</style>

<?php include __DIR__ . '/layout_footer.php'; ?>
