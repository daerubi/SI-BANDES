<?php
// app/Views/system_update.php
// System Update Feature from GitHub

$message = '';
$output = '';

// Handle Update Request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_now') {
    // 1. Check if git is available
    $gitVersion = shell_exec('git --version');

    if (!$gitVersion) {
        $message = '<div class="alert alert-danger">Git tidak terdeteksi di server ini. Pastikan git terinstall.</div>';
    } else {
        // 2. Perform Robust Git Update (Fetch and Reset to match remote)
        // This ensures the local copy perfectly matches the repository
        $commands = [
            'git fetch --all 2>&1',
            'git reset --hard origin/master 2>&1',
            'git pull origin master 2>&1'
        ];

        $outputRaw = '';
        foreach ($commands as $cmd) {
            $outputRaw .= "Executing: $cmd\n";
            $outputRaw .= shell_exec($cmd) . "\n\n";
        }

        $output = "<pre class='bg-dark text-white p-3 rounded mt-3' style='max-height: 400px; overflow: auto;'>" . htmlspecialchars($outputRaw) . '</pre>';

        if (strpos($outputRaw, 'HEAD is now at') !== false || strpos($outputRaw, 'Already up to date') !== false) {
            $message = '<div class="alert alert-success"><i class="fas fa-check-circle me-2"></i> Update berhasil disinkronkan! Sistem sekarang sesuai dengan versi GitHub terbaru.</div>';
        } elseif (strpos($outputRaw, 'error') !== false || strpos($outputRaw, 'fatal') !== false) {
            $message = '<div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i> Terjadi kendala saat sinkronisasi. Cek output terminal di bawah.</div>';
        } else {
            $message = '<div class="alert alert-warning">Update selesai dijalankan, silakan periksa status di bawah.</div>';
        }

        // Log activity (optional)
        // $pdo->prepare("INSERT INTO activity_logs ...")->execute([...]);
    }
}

include __DIR__ . '/layout_header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-lg rounded-4">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="mb-0 fw-bold text-primary">
                    <i class="fas fa-sync-alt me-2"></i> Update Sistem Otomatis
                </h5>
            </div>
            <div class="card-body p-4">
                
                <?php if ($message) echo $message; ?>

                <div class="text-center mb-4">
                    <img src="https://github.githubassets.com/images/modules/logos_page/GitHub-Mark.png" alt="GitHub Logo" style="width: 80px; opacity: 0.8;" class="mb-3">
                    <h4>Sinkronisasi GitHub</h4>
                    <p class="text-muted">Fitur ini akan mengambil pembaruan kode terbaru (Source Code) dari repositori GitHub resmi.</p>
                    <p class="small text-danger"><i class="fas fa-exclamation-triangle"></i> Perhatian: Pastikan Anda telah membackup database atau file konfigurasi kustom sebelum melakukan update.</p>
                </div>

                <div class="alert alert-info">
                    <strong>Repositori:</strong> https://github.com/daerubi/si-bandes.git<br>
                    <strong>Branch:</strong> master
                </div>

                <form method="POST" action="" onsubmit="return confirm('Apakah Anda yakin ingin memperbarui sistem? Proses ini akan menimpa file sistem yang ada.');">
                    <input type="hidden" name="action" value="update_now">
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill shadow-sm">
                            <i class="fas fa-cloud-download-alt me-2"></i> Cek & Download Update Terbaru
                        </button>
                    </div>
                </form>
                
                <?php if ($output): ?>
                    <div class="mt-4">
                        <h6 class="fw-bold">Terminal Output:</h6>
                        <?php echo $output; ?>
                    </div>
                <?php endif; ?>

            </div>
            <div class="card-footer bg-light text-center small text-muted py-3">
                 Sistem Versi v1.0 | &copy; <?php echo date('Y'); ?> SI-BANDES
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/layout_footer.php'; ?>
