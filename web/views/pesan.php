<?php
require_once __DIR__ . '/../helpers/whatsapp_helper.php';

// Handle Send
$msgSuccess = '';
$msgError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $target_id = $_POST['target_id'] ?? '';
    $message = $_POST['message'] ?? '';

    if ($target_id && $message) {
        // Fetch User WA
        $stmt = $pdo->prepare("SELECT nomor_wa, nama_lengkap FROM " . DB_PREFIX . "users WHERE id = ?");
        $stmt->execute([$target_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && !empty($user['nomor_wa'])) {
            $result = WhatsAppHelper::sendMessage($user['nomor_wa'], $message);
            if ($result) {
                $msgSuccess = "Pesan berhasil dikirim ke " . htmlspecialchars($user['nama_lengkap']) . " (" . $user['nomor_wa'] . ")";
            } else {
                $msgError = "Gagal mengirim pesan.";
            }
        } else {
            $msgError = "User tidak valid atau tidak memiliki nomor WA.";
        }
    } else {
        $msgError = "Harap pilih user dan isi pesan.";
    }
}

// Fetch Users with WA
$stmt = $pdo->query("SELECT id, nama_lengkap, nomor_wa FROM " . DB_PREFIX . "users WHERE status = 'active' AND nomor_wa IS NOT NULL AND nomor_wa != '' ORDER BY nama_lengkap ASC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/layout_header.php';
?>

<div class="row mb-4 animate__animated animate__fadeIn">
    <div class="col-md-12">
        <h3 class="fw-bold text-dark ls-tight">Kirim Pesan WhatsApp</h3>
        <p class="text-muted">Kirim notifikasi atau informasi kepada pengguna terverifikasi.</p>
    </div>
</div>

<?php if ($msgSuccess): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle me-2"></i> <?php echo $msgSuccess; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if ($msgError): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="fas fa-exclamation-circle me-2"></i> <?php echo $msgError; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="row g-4 animate__animated animate__fadeInUp">
    <!-- Form Send -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="mb-0 fw-bold text-success"><i class="fab fa-whatsapp me-2"></i> Tulis Pesan</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small text-muted text-uppercase fw-bold">Penerima</label>
                        <select name="target_id" id="targetSelect" class="form-select" required>
                            <option value="">-- Pilih User --</option>
                            <?php foreach ($users as $u): ?>
                                <option value="<?php echo $u['id']; ?>">
                                    <?php echo htmlspecialchars($u['nama_lengkap']); ?> (<?php echo $u['nomor_wa']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label small text-muted text-uppercase fw-bold">Isi Pesan</label>
                        <textarea name="message" class="form-control" rows="6" placeholder="Ketik pesan Anda disini..." required></textarea>
                        <div class="form-text">Fitur ini menggunakan simulasi API Helper (dapat dikonfigurasi).</div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-success btn-lg shadow-sm">
                            <i class="fas fa-paper-plane me-2"></i> Kirim Pesan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Receiver List -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-users me-2"></i> Daftar Pengguna Verified</h5>
                <span class="badge bg-light text-primary border rounded-pill"><?php echo count($users); ?> Users</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light sticky-top">
                            <tr>
                                <th class="ps-4">Nama Lengkap</th>
                                <th>Nomor WhatsApp</th>
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                            <tr>
                                <td class="ps-4 fw-bold"><?php echo htmlspecialchars($u['nama_lengkap']); ?></td>
                                <td class="font-monospace text-muted"><?php echo $u['nomor_wa']; ?></td>
                                <td class="text-end pe-4">
                                    <button type="button" onclick="selectUser('<?php echo $u['id']; ?>')" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        Pilih
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($users)): ?>
                                <tr><td colspan="3" class="text-center py-4 text-muted">Tidak ada user verified.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function selectUser(id) {
    document.getElementById('targetSelect').value = id;
}
</script>

<?php include __DIR__ . '/layout_footer.php'; ?>
