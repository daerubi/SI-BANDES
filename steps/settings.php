<div class="glass-card" data-aos="fade-up">
    <h2 class="text-white text-center mb-4">Pengaturan Sistem</h2>
    <p class="text-white text-center mb-4">
        Konfigurasi pengaturan awal sistem.
    </p>

    <form method="POST">
        <h5 class="text-white mb-3"><i class="fas fa-shield-alt me-2"></i> Keamanan</h5>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label">Panjang Minimum Password</label>
                <input type="number" name="password_min_length" class="form-control" value="8" min="6" max="20">
            </div>

            <div class="col-md-6">
                <label class="form-label">Maksimum Percobaan Login</label>
                <input type="number" name="max_login_attempts" class="form-control" value="5" min="3" max="10">
            </div>

            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="captcha_enabled" id="captchaEnabled" checked>
                    <label class="form-check-label text-white" for="captchaEnabled">
                        Aktifkan CAPTCHA untuk login
                    </label>
                </div>
            </div>
        </div>

        <h5 class="text-white mb-3"><i class="fas fa-file-upload me-2"></i> Upload File</h5>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label">Ukuran Maksimum File (MB)</label>
                <input type="number" name="file_max_size_mb" class="form-control" value="5" min="1" max="50">
            </div>

            <div class="col-md-6">
                <label class="form-label">Kualitas Kompresi Gambar (%)</label>
                <input type="number" name="compression_quality" class="form-control" value="85" min="50" max="100">
            </div>
        </div>

        <h5 class="text-white mb-3"><i class="fas fa-bell me-2"></i> Notifikasi</h5>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="whatsapp_enabled" id="whatsappEnabled">
                    <label class="form-check-label text-white" for="whatsappEnabled">
                        Aktifkan Notifikasi WhatsApp
                    </label>
                    <div class="form-text text-white-50">Konfigurasi API WhatsApp di pengaturan</div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="email_enabled" id="emailEnabled">
                    <label class="form-check-label text-white" for="emailEnabled">
                        Aktifkan Notifikasi Email
                    </label>
                    <div class="form-text text-white-50">Konfigurasi SMTP di pengaturan</div>
                </div>
            </div>
        </div>

        <div class="alert-custom mt-4">
            <h6 class="text-white"><i class="fas fa-info-circle me-2"></i> Informasi</h6>
            <p class="text-white mb-0">
                Pengaturan ini dapat diubah nanti melalui dashboard admin.
            </p>
        </div>

        <div class="d-flex justify-content-between mt-4">
            <a href="?step=desa" class="btn btn-secondary-custom">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
            <button type="submit" class="btn btn-custom">
                <i class="fas fa-check me-2"></i> Selesaikan Instalasi
            </button>
        </div>
    </form>
</div>