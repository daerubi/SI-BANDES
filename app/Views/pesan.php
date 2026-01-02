<?php
require_once __DIR__ . '/../helpers/whatsapp_helper.php';

// Handle Send
$msgSuccess = '';
$msgError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $target_id = $_POST['target_id'] ?? '';
    $message = $_POST['message'] ?? '';
    $is_blast = isset($_POST['is_blast']) && $_POST['is_blast'] == '1';

    if ($message) {
        if ($is_blast) {
            // Blast All Verified Users
            $stmt = $pdo->query('SELECT nomor_wa, nama_lengkap FROM ' . DB_PREFIX . "users WHERE status = 'active' AND nomor_wa IS NOT NULL AND nomor_wa != ''");
            $targets = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $count = 0;
            foreach ($targets as $t) {
                $res = WhatsAppHelper::send($t['nomor_wa'], $message);
                if ($res['status'])
                    $count++;
            }
            $msgSuccess = "Broadcast selesai! Berhasil mengirim ke $count dari " . count($targets) . ' penerima.';
        } elseif ($target_id) {
            // Single Send
            $stmt = $pdo->prepare('SELECT nomor_wa, nama_lengkap FROM ' . DB_PREFIX . 'users WHERE id = ?');
            $stmt->execute([$target_id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && !empty($user['nomor_wa'])) {
                $res = WhatsAppHelper::send($user['nomor_wa'], $message);
                if ($res['status']) {
                    $msgSuccess = 'Pesan berhasil dikirim ke ' . htmlspecialchars($user['nama_lengkap']) . ' (' . $user['nomor_wa'] . ')';
                } else {
                    $msgError = 'Gagal: ' . ($res['message'] ?? 'Kesalahan API');
                }
            } else {
                $msgError = 'User tidak valid atau tidak memiliki nomor WA.';
            }
        } else {
            $msgError = 'Harap pilih penerima.';
        }
    } else {
        $msgError = 'Harap isi pesan.';
    }
}

// Fetch Users with WA
$stmt = $pdo->query('SELECT id, nama_lengkap, nomor_wa, role FROM ' . DB_PREFIX . "users WHERE status = 'active' AND nomor_wa IS NOT NULL AND nomor_wa != '' ORDER BY nama_lengkap ASC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/layout_header.php';
?>

<div class="row mb-4 animate__animated animate__fadeIn">
    <div class="col-md-12">
        <div class="d-flex align-items-center mb-2">
            <div class="bg-success text-white rounded-3 p-3 me-3">
                <i class="fab fa-whatsapp fa-2x"></i>
            </div>
            <div>
                <h3 class="fw-bold text-dark mb-0">Broadcast & Blast WhatsApp</h3>
                <p class="text-muted mb-0">Kirim pengumuman atau notifikasi masal kepada warga melalui WhatsApp Gateway.</p>
            </div>
        </div>
    </div>
</div>

<?php if ($msgSuccess): ?>
<div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
    <i class="fas fa-check-circle me-2"></i> <?php echo $msgSuccess; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if ($msgError): ?>
<div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
    <i class="fas fa-exclamation-circle me-2"></i> <?php echo $msgError; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="row g-4 animate__animated animate__fadeInUp">
    <!-- Form Send -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="mb-0 fw-bold"><i class="fas fa-paper-plane me-2 text-success"></i> Konfigurasi Pesan</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" id="msgForm">
                    <input type="hidden" name="is_blast" id="isBlastInput" value="0">
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted text-uppercase">Tipe Pengiriman</label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="send_type" id="typeSingle" checked onchange="toggleBlast(false)">
                            <label class="btn btn-outline-primary" for="typeSingle"><i class="fas fa-user me-2"></i>Per Orang</label>

                            <input type="radio" class="btn-check" name="send_type" id="typeBlast" onchange="toggleBlast(true)">
                            <label class="btn btn-outline-success" for="typeBlast"><i class="fas fa-bullhorn me-2"></i>Broadcast Semua</label>
                        </div>
                    </div>

                    <div class="mb-3" id="singleTargetWrapper">
                        <label class="form-label fw-bold small text-muted text-uppercase">Pilih Penerima</label>
                        <select name="target_id" id="targetSelect" class="form-select select2">
                            <option value="">-- Cari Nama Pengguna --</option>
                            <?php foreach ($users as $u): ?>
                                <option value="<?php echo $u['id']; ?>">
                                    <?php echo htmlspecialchars($u['nama_lengkap']); ?> (<?php echo $u['nomor_wa']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div id="blastAlert" class="alert alert-info py-2 d-none">
                        <i class="fas fa-info-circle me-2"></i> Pesan akan dikirim ke <strong><?php echo count($users); ?></strong> pengguna yang memiliki nomor WA aktif.
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted text-uppercase">Isi Pesan</label>
                        <textarea name="message" class="form-control" rows="8" placeholder="Contoh: Pemberitahuan penyaluran bantuan sosial tahap 2 akan dilaksanakan besok..." required></textarea>
                        <div class="form-text mt-2">
                             <span class="badge bg-light text-dark text-wrap fw-normal border">
                                <i class="fas fa-magic me-1"></i> Tips: Gunakan pesan yang singkat dan jelas untuk menghindari spam filter.
                             </span>
                        </div>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-success btn-lg shadow-sm rounded-pill py-3">
                            <i class="fas fa-paper-plane me-2"></i> Kirim Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Receiver List -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold"><i class="fas fa-address-book me-2 text-primary"></i> Kontak Pengguna Terdaftar</h5>
                <span class="badge bg-primary rounded-pill px-3"><?php echo count($users); ?> Kontak Terverifikasi</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive" style="max-height: 550px; overflow-y: auto;">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light sticky-top">
                            <tr>
                                <th class="ps-4 py-3">Nama Lengkap</th>
                                <th>Role</th>
                                <th>WhatsApp</th>
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($u['nama_lengkap']); ?></div>
                                    <small class="text-muted">ID: #<?php echo $u['id']; ?></small>
                                </td>
                                <td>
                                    <?php
                                    $role_badge = ($u['role'] == 'super_admin' ? 'bg-danger' : ($u['role'] == 'admin' ? 'bg-primary' : ($u['role'] == 'operator' ? 'bg-info' : 'bg-secondary')));
                                    ?>
                                    <span class="badge <?php echo $role_badge; ?> opacity-75 small text-uppercase">
                                        <?php echo str_replace('_', ' ', $u['role']); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $u['nomor_wa']); ?>" target="_blank" class="text-decoration-none text-success font-monospace">
                                        <i class="fab fa-whatsapp me-1"></i><?php echo $u['nomor_wa']; ?>
                                    </a>
                                </td>
                                <td class="text-end pe-4">
                                    <button type="button" onclick="selectUser('<?php echo $u['id']; ?>')" class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-none">
                                        Pilih
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($users)): ?>
                                <tr><td colspan="4" class="text-center py-5">
                                    <i class="fas fa-users-slash fa-3x text-light mb-3"></i>
                                    <p class="text-muted">Tidak ada pengguna yang memiliki nomor WhatsApp.</p>
                                </td></tr>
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
    toggleBlast(false);
    document.getElementById('typeSingle').checked = true;
    document.getElementById('targetSelect').value = id;
    
    // Smooth scroll to form on mobile
    if (window.innerWidth < 992) {
        document.getElementById('msgForm').scrollIntoView({ behavior: 'smooth' });
    }
}

function toggleBlast(isBlast) {
    const wrapper = document.getElementById('singleTargetWrapper');
    const alert = document.getElementById('blastAlert');
    const input = document.getElementById('isBlastInput');
    
    if (isBlast) {
        wrapper.classList.add('d-none');
        alert.classList.remove('d-none');
        input.value = '1';
        document.getElementById('targetSelect').removeAttribute('required');
    } else {
        wrapper.classList.remove('d-none');
        alert.classList.add('d-none');
        input.value = '0';
        document.getElementById('targetSelect').setAttribute('required', 'required');
    }
}
</script>

<?php include __DIR__ . '/layout_footer.php'; ?>

<?php include __DIR__ . '/layout_footer.php'; ?>
