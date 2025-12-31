<?php include __DIR__ . '/layout_header.php'; ?>

<div class="row mb-4 animate__animated animate__fadeIn">
    <div class="col-md-12">
        <h3 class="fw-bold text-dark ls-tight">Profil Saya</h3>
        <p class="text-muted">Kelola informasi akun dan pengaturan profil Anda.</p>
    </div>
</div>

<div class="row g-4 animate__animated animate__fadeInUp">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 text-center p-4">
            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 100px; font-size: 3rem;">
                <?php echo strtoupper(substr($_SESSION['user']['nama_lengkap'] ?? 'A', 0, 1)); ?>
            </div>
            <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($_SESSION['user']['nama_lengkap'] ?? 'User'); ?></h5>
            <p class="text-muted small mb-3"><?php echo ucfirst($_SESSION['user']['role'] ?? 'guest'); ?></p>
            <span class="badge bg-success rounded-pill px-3 py-2">Akun Aktif</span>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">Informasi Akun</h5>
                <form>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Username</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($_SESSION['user']['username'] ?? ''); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Nomor WhatsApp</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($_SESSION['user']['nomor_wa'] ?? ''); ?>" readonly>
                    </div>
                    <div class="mt-4">
                        <button type="button" class="btn btn-outline-primary rounded-pill px-4" onclick="alert('Fitur ubah profil akan segera hadir')">Ubah Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/layout_footer.php'; ?>
