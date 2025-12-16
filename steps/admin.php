<div class="glass-card" data-aos="fade-up">
    <h2 class="text-white text-center mb-4">Buat Akun Administrator</h2>
    <p class="text-white text-center mb-4">
        Buat akun Super Admin yang akan digunakan untuk mengelola sistem.
    </p>

    <form method="POST">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nama Lengkap *</label>
                <input type="text" name="nama_lengkap" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Username *</label>
                <input type="text" name="username" class="form-control" minlength="4" required>
                <div class="form-text text-white-50">Minimal 4 karakter</div>
            </div>

            <div class="col-md-6">
                <label class="form-label">Nomor WhatsApp *</label>
                <input type="text" name="nomor_wa" class="form-control" placeholder="628123456789" required>
                <div class="form-text text-white-50">Format: 628xxx (tanpa +)</div>
            </div>

            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control">
                <div class="form-text text-white-50">Opsional</div>
            </div>

            <div class="col-md-6">
                <label class="form-label">Password *</label>
                <input type="password" name="password" class="form-control" minlength="8" id="password" required>
                <div class="form-text text-white-50">Minimal 8 karakter</div>
            </div>

            <div class="col-md-6">
                <label class="form-label">Konfirmasi Password *</label>
                <input type="password" name="password_confirm" class="form-control" minlength="8" id="password_confirm"
                    required>
            </div>
        </div>

        <div class="alert-custom mt-4">
            <h6 class="text-white"><i class="fas fa-shield-alt me-2"></i> Keamanan Password</h6>
            <ul class="text-white mb-0">
                <li>Gunakan kombinasi huruf besar, huruf kecil, angka, dan simbol</li>
                <li>Jangan gunakan password yang mudah ditebak</li>
                <li>Simpan password dengan aman</li>
            </ul>
        </div>

        <div class="d-flex justify-content-between mt-4">
            <a href="?step=database" class="btn btn-secondary-custom">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
            <button type="submit" class="btn btn-custom">
                Lanjut <i class="fas fa-arrow-right ms-2"></i>
            </button>
        </div>
    </form>
</div>

<script>
    document.querySelector('form').addEventListener('submit', function (e) {
        const password = document.getElementById('password').value;
        const confirm = document.getElementById('password_confirm').value;

        if (password !== confirm) {
            e.preventDefault();
            alert('Password dan konfirmasi password tidak sama!');
        }
    });
</script>