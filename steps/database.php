<div class="glass-card" data-aos="fade-up">
    <h2 class="text-white text-center mb-4">Konfigurasi Database</h2>
    <p class="text-white text-center mb-4">
        Masukkan informasi database MySQL Anda. Pastikan database sudah dibuat terlebih dahulu.
    </p>

    <form method="POST" id="databaseForm">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Database Host *</label>
                <input type="text" name="db_host" class="form-control" value="localhost" required>
                <div class="form-text text-white-50">Biasanya localhost atau 127.0.0.1</div>
            </div>

            <div class="col-md-6">
                <label class="form-label">Port Database</label>
                <input type="number" name="db_port" class="form-control" value="3306">
                <div class="form-text text-white-50">Default: 3306 untuk MySQL</div>
            </div>

            <div class="col-md-6">
                <label class="form-label">Nama Database *</label>
                <input type="text" name="db_name" class="form-control" value="bansos_desa" required>
                <div class="form-text text-white-50">Nama database yang akan digunakan</div>
            </div>

            <div class="col-md-6">
                <label class="form-label">Prefix Tabel</label>
                <input type="text" name="db_prefix" class="form-control" value="">
                <div class="form-text text-white-50">Opsional, untuk multiple instalasi</div>
            </div>

            <div class="col-md-6">
                <label class="form-label">Username Database *</label>
                <input type="text" name="db_user" class="form-control" value="root" required>
                <div class="form-text text-white-50">Username untuk akses database</div>
            </div>

            <div class="col-md-6">
                <label class="form-label">Password Database</label>
                <input type="password" name="db_pass" class="form-control">
                <div class="form-text text-white-50">Password database (kosongkan jika tidak ada)</div>
            </div>
        </div>

        <div class="alert-custom mt-4">
            <h6 class="text-white"><i class="fas fa-info-circle me-2"></i> Informasi Database</h6>
            <p class="text-white mb-2">
                Pastikan Anda telah membuat database terlebih dahulu melalui phpMyAdmin atau command line.
            </p>
            <p class="text-white mb-0">
                <strong>Contoh membuat database:</strong><br>
                <code
                    style="background: rgba(0,0,0,0.3); padding: 0.5rem; border-radius: 5px; display: inline-block; margin-top: 0.5rem;">
                    CREATE DATABASE bansos_desa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
                </code>
            </p>
        </div>

        <div class="form-check mt-3">
            <input class="form-check-input" type="checkbox" name="create_tables" id="createTables" checked>
            <label class="form-check-label text-white" for="createTables">
                <strong>Buat tabel database otomatis</strong>
                <div class="form-text text-white-50">Sistem akan mengimport schema database secara otomatis</div>
            </label>
        </div>

        <div class="d-flex justify-content-between mt-4">
            <a href="?step=requirements" class="btn btn-secondary-custom">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
            <button type="submit" class="btn btn-custom" id="testDbBtn">
                <i class="fas fa-database me-2"></i> Test & Lanjut
            </button>
        </div>
    </form>
</div>

<script>
    document.getElementById('databaseForm').addEventListener('submit', function (e) {
        const btn = document.getElementById('testDbBtn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Testing Connection...';
    });
</script>