<?php
// dashboard_admin.php
// Specific Dashboard for "Admin" and "Super Admin"
// Features: Stats, Recent Activity, Config Shortcuts

// Statistics Logic
try {
    // Count Users
    $stmt = $pdo->query('SELECT COUNT(*) FROM ' . DB_PREFIX . 'users');
    $totalUsers = $stmt->fetchColumn();

    // Count Penduduk (if table exists)
    $totalPenduduk = 0;
    try {
        $stmt = $pdo->query('SELECT COUNT(*) FROM ' . DB_PREFIX . 'penduduk');
        $totalPenduduk = $stmt->fetchColumn();
    } catch (Exception $e) {  /* ignore if table missing */
    }

    // Count Usulan (if table exists)
    $totalUsulan = 0;
    try {
        $stmt = $pdo->query('SELECT COUNT(*) FROM ' . DB_PREFIX . 'usulan_bantuan');
        $totalUsulan = $stmt->fetchColumn();
    } catch (Exception $e) {  /* ignore */
    }

    // Pending Usulan Count
    $pendingUsulan = 0;
    try {
        $stmt = $pdo->query('SELECT COUNT(*) FROM ' . DB_PREFIX . "usulan_bantuan WHERE status = 'pending'");
        $pendingUsulan = $stmt->fetchColumn();
    } catch (Exception $e) {
    }
} catch (Exception $e) {
    // Silent fail for stats
}

include __DIR__ . '/layout_header.php';
?>

<style>
    .stat-card {
        background: white;
        border-radius: 15px;
        border: none;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s;
        overflow: hidden;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
        margin-bottom: 15px;
    }
</style>

<!-- Welcome Banner -->
<div class="welcome-banner" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('web/assets/img/dashboard_bg.jpg') no-repeat center center / cover; color: white; padding: 40px; border-radius: 20px; margin-bottom: 30px; position: relative;">
    <h2>Selamat Datang, <?php echo htmlspecialchars($_SESSION['user']['nama_lengkap'] ?? 'Admin'); ?>! 👋</h2>
    <p class="mb-0 opacity-75">Role: <span class="badge bg-info text-dark"><?php echo ucfirst($_SESSION['user']['role']); ?></span></p>
</div>

<!-- Stats Grid -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card stat-card h-100 p-4">
            <div class="stat-icon bg-primary">
                <i class="fas fa-users"></i>
            </div>
            <h3 class="fw-bold mb-1"><?php echo number_format($totalPenduduk); ?></h3>
            <div class="text-muted">Total Penduduk</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card h-100 p-4">
            <div class="stat-icon bg-success">
                <i class="fas fa-file-invoice"></i>
            </div>
            <h3 class="fw-bold mb-1"><?php echo number_format($totalUsulan); ?></h3>
            <div class="text-muted">Total Usulan</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card h-100 p-4">
            <div class="stat-icon bg-warning">
                <?php if ($pendingUsulan > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        <?php echo $pendingUsulan; ?>
                    </span>
                <?php endif; ?>
                <i class="fas fa-clock"></i>
            </div>
            <h3 class="fw-bold mb-1"><?php echo number_format($pendingUsulan); ?></h3>
            <div class="text-muted">Usulan Perlu Proses</div>
        </div>
    </div>

    <?php if ($_SESSION['user']['role'] === 'super_admin'): ?>
    <div class="col-md-3">
        <div class="card stat-card h-100 p-4">
             <div class="stat-icon bg-dark">
                <i class="fas fa-user-shield"></i>
            </div>
            <h3 class="fw-bold mb-1"><?php echo number_format($totalUsers); ?></h3>
            <div class="text-muted">Pengguna Sistem</div>
        </div>
    </div>
    <?php else: ?>
    <div class="col-md-3">
        <div class="card stat-card h-100 p-4 cursor-pointer" onclick="window.location='?page=settings'">
            <div class="stat-icon bg-info">
                <i class="fas fa-cogs"></i>
            </div>
            <h5 class="fw-bold mb-1">Konfigurasi</h5>
            <div class="text-muted">Pengaturan Sistem</div>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Recent Activity / Shortcuts -->
<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Usulan Terbaru</h5>
                <a href="?page=bantuan" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <?php
                // Fetch recent usulan
                try {
                    $stmt = $pdo->query('SELECT * FROM ' . DB_PREFIX . 'usulan_bantuan ORDER BY created_at DESC LIMIT 5');
                    $recentUsulan = $stmt->fetchAll(PDO::FETCH_ASSOC);
                } catch (Exception $e) {
                    $recentUsulan = [];
                }
                ?>
                
                <?php if (empty($recentUsulan)): ?>
                    <div class="text-center py-5 text-muted">
                        <p>Belum ada usulan masuk.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Pemohon</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentUsulan as $r): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold"><?php echo htmlspecialchars($r['nama_lengkap']); ?></div>
                                        <div class="small text-muted"><?php echo htmlspecialchars($r['nik']); ?></div>
                                    </td>
                                    <td><?php echo ucwords(str_replace('_', ' ', $r['kategori_bantuan'])); ?></td>
                                    <td><span class="badge bg-secondary"><?php echo ucfirst($r['status']); ?></span></td>
                                    <td><?php echo date('d/m/y', strtotime($r['created_at'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
             <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold">Menu Cepat</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="?page=penduduk" class="btn btn-outline-primary text-start p-3">
                        <i class="fas fa-users me-2"></i> Data Penduduk
                    </a>
                    <a href="?page=bantuan" class="btn btn-outline-success text-start p-3">
                        <i class="fas fa-check-circle me-2"></i> Verifikasi Usulan
                    </a>
                    <?php if ($_SESSION['user']['role'] === 'super_admin' || $_SESSION['user']['role'] === 'admin'): ?>
                    <a href="?page=settings" class="btn btn-outline-secondary text-start p-3">
                        <i class="fas fa-sliders-h me-2"></i> Konfigurasi Dasar
                    </a>
                    <?php endif; ?>
                    <?php if ($_SESSION['user']['role'] === 'super_admin'): ?>
                    <a href="?page=users" class="btn btn-outline-dark text-start p-3">
                        <i class="fas fa-user-cog me-2"></i> Manajemen User
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/layout_footer.php'; ?>
