<div class="glass-card" data-aos="fade-up">
    <h2 class="text-white text-center mb-4">Informasi Desa</h2>
    <p class="text-white text-center mb-4">
        Masukkan informasi lengkap tentang desa Anda.
    </p>

    <form method="POST">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Kode Desa *</label>
                <input type="text" name="kode_desa" class="form-control" required>
                <div class="form-text text-white-50">Kode unik desa</div>
            </div>

            <div class="col-md-6">
                <label class="form-label">Nama Desa *</label>
                <input type="text" name="nama_desa" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Kecamatan *</label>
                <input type="text" name="kecamatan" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Kabupaten/Kota *</label>
                <input type="text" name="kabupaten" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Provinsi *</label>
                <input type="text" name="provinsi" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Kode Pos</label>
                <input type="text" name="kode_pos" class="form-control">
            </div>

            <div class="col-12">
                <label class="form-label">Alamat Kantor Desa</label>
                <textarea name="alamat_kantor" class="form-control" rows="2"></textarea>
            </div>

            <div class="col-md-4">
                <label class="form-label">Telepon</label>
                <input type="text" name="telepon" class="form-control">
            </div>

            <div class="col-md-4">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control">
            </div>

            <div class="col-md-4">
                <label class="form-label">Website</label>
                <input type="url" name="website" class="form-control">
            </div>
        </div>

        <div class="d-flex justify-content-between mt-4">
            <a href="?step=admin" class="btn btn-secondary-custom">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
            <button type="submit" class="btn btn-custom">
                Lanjut <i class="fas fa-arrow-right ms-2"></i>
            </button>
        </div>
    </form>
</div>