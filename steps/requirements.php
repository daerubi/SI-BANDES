<?php
$requirements = checkRequirements();
$allPassed = true;

foreach ($requirements as $req) {
    if (!$req['passed'] && $req['required']) {
        $allPassed = false;
        break;
    }
}
?>

<div class="glass-card" data-aos="fade-up">
    <h2 class="text-white text-center mb-4">Pengecekan Requirements</h2>
    <p class="text-white text-center mb-4">
        Sistem akan memeriksa apakah server Anda memenuhi semua requirements yang diperlukan.
    </p>

    <div class="requirements-table">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th width="35%">Komponen</th>
                    <th width="15%">Status</th>
                    <th width="15%">Saat Ini</th>
                    <th width="15%">Dibutuhkan</th>
                    <th width="20%">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($requirements as $req):
                    $badgeClass = $req['passed'] ? 'badge-success' : ($req['required'] ? 'badge-danger' : 'badge-warning');
                    $icon = $req['passed'] ? 'fa-check' : 'fa-times';
                    ?>
                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars($req['name']); ?></strong>
                            <?php if ($req['required']): ?>
                                <span class="badge bg-danger ms-2" style="font-size: 0.7rem;">Wajib</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="<?php echo $badgeClass; ?>">
                                <i class="fas <?php echo $icon; ?>"></i>
                                <?php echo $req['passed'] ? 'OK' : 'Gagal'; ?>
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars($req['current']); ?></td>
                        <td><?php echo htmlspecialchars($req['expected']); ?></td>
                        <td><small><?php echo htmlspecialchars($req['message']); ?></small></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if (!$allPassed): ?>
        <div class="alert alert-danger alert-custom mt-4">
            <h5 class="text-white"><i class="fas fa-exclamation-triangle me-2"></i> Requirements Tidak Terpenuhi</h5>
            <p class="text-white mb-0">
                Beberapa komponen wajib belum terpenuhi. Silakan hubungi administrator server untuk menginstall komponen
                yang diperlukan.
            </p>
        </div>
    <?php else: ?>
        <div class="alert alert-success alert-custom mt-4">
            <h5 class="text-white"><i class="fas fa-check-circle me-2"></i> Semua Requirements Terpenuhi</h5>
            <p class="text-white mb-0">
                Server Anda memenuhi semua requirements yang diperlukan. Anda dapat melanjutkan instalasi.
            </p>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between mt-4">
        <a href="?step=welcome" class="btn btn-secondary-custom">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
        <?php if ($allPassed): ?>
            <a href="?step=database" class="btn btn-custom">
                Lanjut <i class="fas fa-arrow-right ms-2"></i>
            </a>
        <?php else: ?>
            <button class="btn btn-custom" disabled>
                <i class="fas fa-ban me-2"></i> Tidak Dapat Melanjutkan
            </button>
        <?php endif; ?>
    </div>
</div>