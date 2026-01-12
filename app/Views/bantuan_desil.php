<?php
// app/Views/bantuan_desil.php - Admin view for Desil updates

if (isset($_GET['action'])) {
    if (!isset($_GET['csrf']) && !isset($_POST['csrf']))
        die('Invalid CSRF');
    $token = $_GET['csrf'] ?? $_POST['csrf'];
    if ($token !== $_SESSION['csrf_token'])
        die('CSRF Mismatch');

    $id = $_GET['id'] ?? null;
    if ($id) {
        if ($_GET['action'] === 'approve') {
            $pdo->prepare('UPDATE ' . DB_PREFIX . 'usulan_desil SET status = "disetujui" WHERE id = ?')->execute([$id]);
        } elseif ($_GET['action'] === 'reject') {
            $pdo->prepare('UPDATE ' . DB_PREFIX . 'usulan_desil SET status = "ditolak" WHERE id = ?')->execute([$id]);
        } elseif ($_GET['action'] === 'delete' && in_array($userRole, ['super_admin', 'admin'])) {
            $pdo->prepare('DELETE FROM ' . DB_PREFIX . 'usulan_desil WHERE id = ?')->execute([$id]);
        }
    }
    header('Location: ?page=bantuan_desil');
    exit;
}

// Main List
$stmt = $pdo->query('SELECT ud.*, u.nomor_wa FROM ' . DB_PREFIX . 'usulan_desil ud LEFT JOIN ' . DB_PREFIX . 'users u ON ud.user_id = u.id ORDER BY ud.created_at DESC');
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/layout_header.php';
?>

<div class="row align-items-center mb-4">
    <div class="col">
        <h3 class="fw-bold text-dark"><i class="fas fa-home-user me-2 text-primary"></i> Usulan Update Desil</h3>
        <p class="text-muted mb-0">Antrian verifikasi data survey mandiri masyarakat.</p>
    </div>
</div>

<div class="row g-4">
    <?php if (empty($data)): ?>
        <div class="col-12 text-center py-5">
            <i class="fas fa-inbox fa-3x text-light mb-3"></i>
            <p class="text-muted">Belum ada usulan update desil.</p>
        </div>
    <?php else: ?>
        <?php
        foreach ($data as $row):
            $statusColor = $row['status'] == 'disetujui' ? 'success' : ($row['status'] == 'ditolak' ? 'danger' : 'warning');
            ?>
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden border-start border-4 border-<?php echo $statusColor; ?>">
                <div class="card-body p-0">
                    <div class="row g-0">
                        <div class="col-md-3 p-4 bg-light-subtle">
                             <div class="badge bg-<?php echo $statusColor; ?> mb-2 rounded-pill"><?php echo strtoupper($row['status']); ?></div>
                             <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($row['nama']); ?></h5>
                             <div class="small text-muted mb-3 font-monospace">NIK: <?php echo $row['nik']; ?></div>
                             
                             <div class="d-flex gap-2">
                                <a href="uploads/<?php echo $row['foto_kk']; ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3">Scan KK</a>
                                <a href="https://wa.me/<?php echo $row['nomor_wa']; ?>" target="_blank" class="btn btn-sm btn-success rounded-pill px-3"><i class="fab fa-whatsapp"></i></a>
                             </div>
                        </div>
                        <div class="col-md-6 p-4">
                            <div class="row g-3">
                                <div class="col-6">
                                    <small class="text-muted d-block text-uppercase fw-bold ls-1" style="font-size: 0.65rem;">Alamat & Wilayah</small>
                                    <div class="small fw-semibold mt-1"><?php echo htmlspecialchars($row['alamat']); ?> (RT <?php echo $row['rt']; ?> / RW <?php echo $row['rw']; ?>)</div>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block text-uppercase fw-bold ls-1" style="font-size: 0.65rem;">Kondisi Rumah</small>
                                    <div class="small mt-1">Bangunan: <?php echo $row['status_bangunan']; ?><br>Air: <?php echo $row['sumber_air_minum']; ?></div>
                                </div>
                                <div class="col-12">
                                    <small class="text-muted d-block text-uppercase fw-bold ls-1" style="font-size: 0.65rem;">Aset Terdata</small>
                                    <div class="small mt-1 text-primary italic"><?php echo $row['aset'] ?: '-'; ?></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 p-3 d-flex flex-column justify-content-center bg-light border-start">
                             <div class="row g-2 mb-2">
                                <div class="col-6">
                                    <img src="uploads/<?php echo $row['foto_rumah_depan']; ?>" class="img-fluid rounded border shadow-sm" style="height: 60px; width: 100%; object-fit: cover;">
                                    <small class="d-block text-center x-small text-muted">Depan</small>
                                </div>
                                <div class="col-6">
                                    <img src="uploads/<?php echo $row['foto_rumah_dalam']; ?>" class="img-fluid rounded border shadow-sm" style="height: 60px; width: 100%; object-fit: cover;">
                                    <small class="d-block text-center x-small text-muted">Dalam</small>
                                </div>
                             </div>
                             
                             <?php if ($row['status'] == 'pending'): ?>
                             <div class="d-grid gap-2">
                                <a href="?page=bantuan_desil&action=approve&id=<?php echo $row['id']; ?>&csrf=<?php echo $csrf_token; ?>" class="btn btn-sm btn-success rounded-pill" onclick="return confirm('Setujui data ini?')">Verifikasi Benar</a>
                                <a href="?page=bantuan_desil&action=reject&id=<?php echo $row['id']; ?>&csrf=<?php echo $csrf_token; ?>" class="btn btn-sm btn-outline-danger rounded-pill">Tolak</a>
                             </div>
                             <?php else: ?>
                                <button class="btn btn-sm btn-light rounded-pill mb-1" disabled>Selesai Diproses</button>
                                <a href="?page=bantuan_desil&action=delete&id=<?php echo $row['id']; ?>&csrf=<?php echo $csrf_token; ?>" class="btn btn-sm btn-link text-danger x-small" onclick="return confirm('Hapus permanen?')">Hapus</a>
                             <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<style>
    .bg-light-subtle { background-color: #f8f9fa; }
    .ls-1 { letter-spacing: 1px; }
    .x-small { font-size: 0.75rem; }
    .italic { font-style: italic; }
</style>

<?php include __DIR__ . '/layout_footer.php'; ?>
