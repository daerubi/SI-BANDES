<?php
// Usulan Form View
$msg = '';
if (isset($_GET['success']))
    $msg = "Usulan berhasil dikirim!";
?>
<?php include __DIR__ . '/layout_header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card border-0 shadow-lg rounded-4">
            <div class="card-header bg-white border-0 py-4">
                <h3 class="fw-bold mb-0 text-primary"><i class="fas fa-hand-holding-heart me-2"></i> Form Usulan Bantuan
                    Sosial</h3>
                <p class="text-muted mb-0">Silakan isi data diri dan upload dokumen yang diperlukan.</p>
            </div>
            <div class="card-body p-4">

                <?php if ($msg): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle me-2"></i> <?php echo $msg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form action="?page=usulan" method="POST" enctype="multipart/form-data">
                    <h5 class="mb-3 text-secondary border-bottom pb-2">1. Data Diri Pengusul</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control rounded-3" required
                                value="<?php echo $_SESSION['user']['nama_lengkap'] ?? ''; ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">NIK (16 Digit)</label>
                            <input type="number" name="nik" class="form-control rounded-3" required maxlength="16">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No. KK (16 Digit)</label>
                            <input type="number" name="no_kk" class="form-control rounded-3" required maxlength="16">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select rounded-3" required>
                                <option value="">- Pilih -</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control rounded-3" rows="3" required
                                placeholder="Jalan, RT/RW, Dusun..."></textarea>
                        </div>
                    </div>

                    <h5 class="mb-3 mt-5 text-secondary border-bottom pb-2">2. Jenis Bantuan</h5>
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Kategori Usulan</label>
                            <select name="kategori" class="form-select rounded-3" required>
                                <option value="ekonomi">Bantuan Ekonomi / Sembako</option>
                                <option value="kesehatan">Bantuan Kesehatan</option>
                                <option value="disabilitas">Disabilitas</option>
                                <option value="lansia">Lansia</option>
                                <option value="rentan">Rentan (Kurang Mampu)</option>
                                <option value="stunting">Stunting (Balita)</option>
                                <option value="rumah_ibadah">Renovasi Rumah Ibadah</option>
                                <option value="guru_ngaji">Insentif Guru Ngaji</option>
                                <option value="fisik_umum">Fisik Umum (Jalan/Jembatan)</option>
                                <option value="bencana_alam">Korban Bencana Alam</option>
                                <option value="pendidikan">Beasiswa Pendidikan</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Deskripsi Kebutuhan</label>
                            <textarea name="deskripsi" class="form-control rounded-3" rows="3" required
                                placeholder="Jelaskan detail kondisi dan kebutuhan..."></textarea>
                        </div>
                    </div>

                    <h5 class="mb-3 mt-5 text-secondary border-bottom pb-2">3. Upload Dokumen</h5>
                    <div class="alert alert-info py-2">
                        <small><i class="fas fa-info-circle"></i> File foto akan otomatis dikompresi agar ukuran
                            kecil.</small>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Foto KTP (Wajib)</label>
                            <input type="file" name="file_ktp" class="form-control rounded-3" accept="image/*" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Foto Kartu Keluarga (Wajib)</label>
                            <input type="file" name="file_kk" class="form-control rounded-3" accept="image/*" required>
                            <div class="form-text">Akan dikonversi ke PDF otomatis oleh sistem.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Foto Rumah Tampak Depan</label>
                            <input type="file" name="foto_depan" class="form-control rounded-3" accept="image/*"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Foto Rumah Tampak Dalam</label>
                            <input type="file" name="foto_dalam" class="form-control rounded-3" accept="image/*">
                        </div>
                    </div>

                    <div class="mt-5 text-end">
                        <button type="submit" class="btn btn-primary btn-lg px-5 rounded-pill shadow">
                            <i class="fas fa-paper-plane me-2"></i> KIRIM USULAN
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/layout_footer.php'; ?>
