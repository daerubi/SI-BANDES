<?php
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

    .welcome-banner {
        background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('assets/img/dashboard_bg_main.jpg');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 40px;
        border-radius: 20px;
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
</style>

<!-- Welcome Banner -->
<div class="welcome-banner">
    <h2>Selamat Datang, <?php echo htmlspecialchars($_SESSION['user']['nama_lengkap'] ?? 'Admin'); ?>! 👋</h2>
    <p class="mb-0 opacity-75">Berikut adalah ringkasan data bantuan sosial di desa Anda hari ini.</p>
</div>

<!-- Stats Grid -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card stat-card h-100 p-4">
            <div class="stat-icon bg-primary">
                <i class="fas fa-users"></i>
            </div>
            <h3 class="fw-bold mb-1"><?php echo number_format($totalPenduduk); ?></h3>
            <div class="text-muted">Total Penduduk Terdata</div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card stat-card h-100 p-4">
            <div class="stat-icon bg-success">
                <i class="fas fa-hand-holding-usd"></i>
            </div>
            <h3 class="fw-bold mb-1"><?php echo number_format($totalUsulan); ?></h3>
            <div class="text-muted">Usulan Bantuan Masuk</div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card stat-card h-100 p-4">
            <div class="stat-icon bg-warning">
                <i class="fas fa-user-shield"></i>
            </div>
            <h3 class="fw-bold mb-1"><?php echo number_format($totalUsers); ?></h3>
            <div class="text-muted">Pengguna Sistem</div>
        </div>
    </div>
</div>

<!-- Recent Activity Placeholder -->
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-0 py-3">
        <h5 class="mb-0 fw-bold">Aktivitas Terbaru</h5>
    </div>
    <div class="card-body">
        <div class="text-center py-5 text-muted">
            <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-state-2130362-1800926.png" alt="Empty"
                style="width: 150px; opacity: 0.5;">
            <p class="mt-3">Belum ada aktivitas terbaru yang tercatat.</p>
        </div>
    </div>
</div>

<?php include __DIR__ . '/layout_footer.php'; ?>
