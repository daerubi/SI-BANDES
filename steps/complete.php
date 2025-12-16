<?php
// Clear session
$adminUsername = $_SESSION['admin_data']['username'] ?? 'admin';
session_destroy();
?>

<div class="glass-card" data-aos="fade-up">
    <div class="text-center">
        <div class="install-logo mx-auto mb-4" style="width: 120px; height: 120px;">
            <i class="fas fa-check" style="font-size: 4rem;"></i>
        </div>

        <h2 class="text-white mb-3">Instalasi Berhasil!</h2>
        <p class="text-white mb-4">
            CMS Bansos Desa telah berhasil diinstall di server Anda.
        </p>
    </div>

    <div class="alert-custom mb-4">
        <h5 class="text-white"><i class="fas fa-user-shield me-2"></i> Informasi Login</h5>
        <div class="row">
            <div class="col-md-6">
                <p class="text-white mb-1"><strong>Username:</strong></p>
                <p class="text-white"><?php echo htmlspecialchars($adminUsername); ?></p>
            </div>
            <div class="col-md-6">
                <p class="text-white mb-1"><strong>Password:</strong></p>
                <p class="text-white">Sesuai yang Anda buat</p>
            </div>
        </div>
    </div>

    <div class="alert alert-danger alert-custom mb-4">
        <h5 class="text-white"><i class="fas fa-exclamation-triangle me-2"></i> PENTING - Langkah Keamanan</h5>
        <p class="text-white mb-2">
            <strong>Untuk keamanan sistem, segera hapus folder installer:</strong>
        </p>
        <code style="background: rgba(0,0,0,0.3); padding: 0.5rem; border-radius: 5px; display: block; color: white;">
            rm -rf <?php echo __DIR__; ?>
        </code>
        <p class="text-white mt-2 mb-0">
            Atau hapus manual folder <code>install/</code> dari file manager.
        </p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="alert-custom">
                <h6 class="text-white"><i class="fas fa-desktop me-2"></i> Dashboard Web</h6>
                <p class="text-white mb-2">Akses dashboard admin:</p>
                <a href="../" class="btn btn-light btn-sm">
                    <i class="fas fa-external-link-alt me-2"></i> Buka Dashboard
                </a>
            </div>
        </div>

        <div class="col-md-6">
            <div class="alert-custom">
                <h6 class="text-white"><i class="fas fa-mobile-alt me-2"></i> Android App</h6>
                <p class="text-white mb-2">Download aplikasi Android:</p>
                <a href="../downloads/app-release.apk" class="btn btn-light btn-sm">
                    <i class="fas fa-download me-2"></i> Download APK
                </a>
            </div>
        </div>
    </div>

    <div class="alert-custom">
        <h6 class="text-white"><i class="fas fa-book me-2"></i> Langkah Selanjutnya</h6>
        <ol class="text-white mb-0">
            <li>Hapus folder installer untuk keamanan</li>
            <li>Login ke dashboard dengan akun admin yang telah dibuat</li>
            <li>Lengkapi konfigurasi sistem di menu Pengaturan</li>
            <li>Konfigurasi WhatsApp API untuk notifikasi OTP</li>
            <li>Konfigurasi Cloud Storage (opsional)</li>
            <li>Mulai input data penduduk dan usulan bantuan</li>
        </ol>
    </div>

    <div class="text-center mt-4">
        <a href="../" class="btn btn-custom btn-lg">
            <i class="fas fa-sign-in-alt me-2"></i> Login ke Dashboard
        </a>
    </div>

    <div class="text-center mt-4">
        <p class="text-white">
            <small>
                Butuh bantuan? Baca <a href="../README.md" class="text-white"><u>dokumentasi lengkap</u></a>
                atau <a href="../QUICK_START.md" class="text-white"><u>quick start guide</u></a>
            </small>
        </p>
    </div>
</div>