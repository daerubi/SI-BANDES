<?php
// Update Desil Form View
$msg = '';
$errorMsg = '';
$currentDay = (int) date('d');
$canSubmit = ($currentDay >= 1 && $currentDay <= 8) || isset($_GET['force']);

if (isset($_GET['success'])) {
    $msg = 'Usulan Update Desil berhasil dikirim!';
} elseif (isset($_GET['error'])) {
    if ($_GET['error'] === 'duplicate') {
        $errorMsg = 'Gagal: Usulan update desil untuk NIK ini masih dalam proses peninjauan.';
    } elseif ($_GET['error'] === 'time_limit') {
        $errorMsg = 'Gagal: Pengajuan perubahan data hanya dapat dilakukan dari tanggal 1 sampai 8 setiap bulannya.';
    } elseif ($_GET['error'] === 'missing_files') {
        $errorMsg = 'Gagal: Anda harus mengupload Foto KK, Foto Rumah Depan, dan Foto Rumah Dalam.';
    } else {
        $errorMsg = 'Terjadi kesalahan saat mengirim usulan.';
    }
}

include __DIR__ . '/layout_header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="card-header bg-gradient-primary text-white py-4 px-4 position-relative" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="d-flex align-items-center">
                    <div class="bg-white text-primary rounded-circle p-3 me-3 shadow-sm">
                        <i class="fas fa-home-user fa-2x"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-0">USULAN PERUBAHAN DESIL</h3>
                        <p class="mb-0 opacity-75">Silakan Lengkapi Data Survey Mandiri Berikut</p>
                    </div>
                </div>
            </div>
            
            <div class="card-body p-4 p-lg-5">
                <?php if (!$canSubmit): ?>
                <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4 p-4 d-flex align-items-center">
                    <i class="fas fa-calendar-times fa-3x me-4 opacity-50"></i>
                    <div>
                        <h5 class="fw-bold text-dark mb-1">Periode Pengajuan Ditutup</h5>
                        <p class="mb-0 text-muted">Maaf, pengajuan perubahan data Desil hanya dapat dilakukan pada <strong>tanggal 1 s/d 8</strong> setiap bulannya. Saat ini adalah tanggal <?php echo $currentDay; ?>.</p>
                    </div>
                </div>
                <?php endif; ?>

                <?php if ($msg): ?>
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4">
                        <i class="fas fa-check-circle me-2"></i> <?php echo $msg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if ($errorMsg): ?>
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4">
                        <i class="fas fa-exclamation-triangle me-2"></i> <?php echo $errorMsg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form id="desilForm" action="?page=update_desil_process" method="POST" enctype="multipart/form-data">
                    <?php if (isset($_GET['force'])): ?>
                    <input type="hidden" name="bypass_time" value="1">
                    <?php endif; ?>
                    
                    <div class="section-title mb-4 d-flex align-items-center">
                        <span class="badge bg-primary rounded-pill me-2">1</span>
                        <h5 class="fw-bold mb-0 text-dark">Informasi Dasar Keluarga</h5>
                    </div>

                    <div class="row g-4 mb-5">
                        <div class="col-md-6 text-start">
                            <label class="form-label fw-semibold">Nama Lengkap *</label>
                            <input type="text" name="nama" class="form-control form-control-lg rounded-3 border-light shadow-sm bg-light" required placeholder="Masukkan nama sesuai KTP" value="<?php echo $_SESSION['user']['nama_lengkap'] ?? ''; ?>">
                        </div>
                        <div class="col-md-6 text-start">
                            <label class="form-label fw-semibold">No NIK *</label>
                            <input type="number" name="nik" class="form-control form-control-lg rounded-3 border-light shadow-sm bg-light" required placeholder="16 digit NIK">
                        </div>
                        <div class="col-md-6 text-start">
                            <label class="form-label fw-semibold">No KK *</label>
                            <input type="number" name="no_kk" class="form-control form-control-lg rounded-3 border-light shadow-sm bg-light" required placeholder="16 digit No Kartu Keluarga">
                        </div>
                        <div class="col-md-6 text-start">
                            <label class="form-label fw-semibold">Alamat Sesuai KTP/KK *</label>
                            <textarea name="alamat" class="form-control rounded-3 border-light shadow-sm bg-light" rows="1" required placeholder="Alamat lengkap..."></textarea>
                        </div>
                        <div class="col-md-3 text-start">
                            <label class="form-label fw-semibold">RT *</label>
                            <select name="rt" class="form-select form-select-lg rounded-3 border-light shadow-sm bg-light" required>
                                <option value="">- Pilih -</option>
                                <?php for ($i = 1; $i <= 8; $i++):
                                    $v = str_pad($i, 3, '0', STR_PAD_LEFT); ?>
                                <option value="<?php echo $v; ?>"><?php echo $v; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-md-3 text-start">
                            <label class="form-label fw-semibold">RW *</label>
                            <select name="rw" class="form-select form-select-lg rounded-3 border-light shadow-sm bg-light" required>
                                <option value="">- Pilih -</option>
                                <?php for ($i = 1; $i <= 4; $i++):
                                    $v = str_pad($i, 3, '0', STR_PAD_LEFT); ?>
                                <option value="<?php echo $v; ?>"><?php echo $v; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>

                    <div class="section-title mb-4 d-flex align-items-center">
                        <span class="badge bg-primary rounded-pill me-2">2</span>
                        <h5 class="fw-bold mb-0 text-dark">Kondisi Hunian & Fasilitas</h5>
                    </div>

                    <div class="row g-4 mb-5">
                        <div class="col-md-6 text-start">
                            <label class="form-label fw-semibold">Status Kepemilikan Bangunan Tempat Tinggal *</label>
                            <select name="status_bangunan" class="form-select rounded-3 border-light shadow-sm bg-light" required>
                                <option value="">- Pilih -</option>
                                <option value="Milik sendiri">Milik sendiri</option>
                                <option value="Kontrak/sewa">Kontrak/sewa</option>
                                <option value="Bebas sewa">Bebas sewa</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-6 text-start">
                            <label class="form-label fw-semibold">Kepemilikan Fasilitas BAB *</label>
                            <div class="d-flex gap-4 mt-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="fasilitas_bab" id="bab_ada" value="Ada" required>
                                    <label class="form-check-label" for="bab_ada">Ada</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="fasilitas_bab" id="bab_tidak" value="Tidak Ada">
                                    <label class="form-check-label" for="bab_tidak">Tidak Ada</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 text-start">
                            <label class="form-label fw-semibold">Bahan Bakar Utama Memasak *</label>
                            <select name="bahan_bakar_masak" class="form-select rounded-3 border-light shadow-sm bg-light" required onchange="toggleLainnya(this, 'masak_lainnya')">
                                <option value="">- Pilih -</option>
                                <option value="Gas elpiji 3 kg">Gas elpiji 3 kg</option>
                                <option value="Gas elpiji 12 kg">Gas elpiji 12 kg</option>
                                <option value="Minyak tanah">Minyak tanah</option>
                                <option value="Kayu bakar">Kayu bakar</option>
                                <option value="Lainnya">Yang lain</option>
                            </select>
                            <input type="text" name="masak_lainnya" id="masak_lainnya" class="form-control rounded-3 mt-2 d-none" placeholder="Sebutkan lainnya...">
                        </div>
                        <div class="col-md-6 text-start">
                            <label class="form-label fw-semibold">Sumber Air Minum *</label>
                            <select name="sumber_air" class="form-select rounded-3 border-light shadow-sm bg-light" required onchange="toggleLainnya(this, 'air_lainnya')">
                                <option value="">- Pilih -</option>
                                <option value="Air kemasan bermerk">Air kemasan bermerk</option>
                                <option value="Air isi ulang">Air isi ulang</option>
                                <option value="Leding">Leding</option>
                                <option value="Sumur bor/pompa">Sumur bor/pompa</option>
                                <option value="Lainnya">Yang lain</option>
                            </select>
                            <input type="text" name="air_lainnya" id="air_lainnya" class="form-control rounded-3 mt-2 d-none" placeholder="Sebutkan lainnya...">
                        </div>
                        <div class="col-md-8 text-start">
                            <label class="form-label fw-semibold">Jarak sumber air minum utama ke tempat penampungan limbah/kotaran/tinja terdekat? *</label>
                            <select name="jarak_limbah" class="form-select rounded-3 border-light shadow-sm bg-light" required>
                                <option value="">- Pilih -</option>
                                <option value="< 10 meter">&lt; 10 meter</option>
                                <option value=">= 10 meter">&gt;= 10 meter</option>
                                <option value="Tidak tahu">Tidak tahu</option>
                            </select>
                        </div>
                        <div class="col-md-4 text-start">
                            <label class="form-label fw-semibold">Sumber Penerangan Utama *</label>
                            <select name="sumber_lighting" class="form-select rounded-3 border-light shadow-sm bg-light" required>
                                <option value="">- Pilih -</option>
                                <option value="Listrik PLN dengan meteran">Listrik PLN dengan meteran</option>
                                <option value="Listrik PLN tanpa meteran">Listrik PLN tanpa meteran</option>
                                <option value="Bukan listrik">Bukan listrik</option>
                            </select>
                        </div>
                    </div>

                    <div class="section-title mb-4 d-flex align-items-center">
                        <span class="badge bg-primary rounded-pill me-2">3</span>
                        <h5 class="fw-bold mb-0 text-dark">Kepemilikan Aset (Centang jika memiliki)</h5>
                    </div>

                    <div class="row g-3 mb-5 px-lg-4">
                        <?php
                        $assets = [
                            'Lemari es/kulkas', 'Air Conditioner (AC)', 'Televisi layar datar (min. 30 inci)',
                            'Komputer/Laptop/Tablet', 'Sepeda Motor', 'Mobil', 'Smartphone'
                        ];
                        foreach ($assets as $idx => $asset):
                            ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="form-check card-select p-3 rounded-3 border bg-light-subtle h-100 transition-all hover-translate-y">
                                <input class="form-check-input" type="checkbox" name="aset[]" value="<?php echo $asset; ?>" id="asset_<?php echo $idx; ?>">
                                <label class="form-check-label fw-medium ms-2 w-100 cursor-pointer" for="asset_<?php echo $idx; ?>">
                                    <?php echo $asset; ?>
                                </label>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="section-title mb-4 d-flex align-items-center">
                        <span class="badge bg-primary rounded-pill me-2">4</span>
                        <h5 class="fw-bold mb-0 text-dark">Dokumentasi Foto</h5>
                    </div>

                    <div class="row g-4 mb-5">
                        <div class="col-md-4 text-start">
                            <label class="form-label fw-semibold">Foto KK *</label>
                            <div class="upload-area rounded-4 border-2 border-dashed p-4 text-center cursor-pointer bg-light transition-all hover-bg-white" onclick="document.getElementById('inputKK').click()">
                                <i class="fas fa-file-invoice fa-3x text-primary mb-3 opacity-50"></i>
                                <p class="small text-muted mb-0">Klik untuk upload Foto Kartu Keluarga</p>
                                <input type="file" id="inputKK" class="d-none" accept="image/*">
                                <input type="hidden" name="foto_kk_base64" id="base64KK">
                                <img id="prevKK" class="img-fluid rounded mt-3 d-none shadow-sm" style="max-height: 150px;">
                            </div>
                        </div>
                        <div class="col-md-4 text-start">
                            <label class="form-label fw-semibold">Foto Rumah Tampak Depan *</label>
                            <div class="upload-area rounded-4 border-2 border-dashed p-4 text-center cursor-pointer bg-light transition-all hover-bg-white" onclick="document.getElementById('inputDepan').click()">
                                <i class="fas fa-home fa-3x text-primary mb-3 opacity-50"></i>
                                <p class="small text-muted mb-0">Klik untuk upload Foto Tampak Depan</p>
                                <input type="file" id="inputDepan" class="d-none" accept="image/*">
                                <input type="hidden" name="foto_depan_base64" id="base64Depan">
                                <img id="prevDepan" class="img-fluid rounded mt-3 d-none shadow-sm" style="max-height: 150px;">
                            </div>
                        </div>
                        <div class="col-md-4 text-start">
                            <label class="form-label fw-semibold">Foto Rumah Tampak Dalam *</label>
                            <div class="upload-area rounded-4 border-2 border-dashed p-4 text-center cursor-pointer bg-light transition-all hover-bg-white" onclick="document.getElementById('inputDalam').click()">
                                <i class="fas fa-couch fa-3x text-primary mb-3 opacity-50"></i>
                                <p class="small text-muted mb-0">Klik untuk upload Foto Tampak Dalam</p>
                                <input type="file" id="inputDalam" class="d-none" accept="image/*">
                                <input type="hidden" name="foto_dalam_base64" id="base64Dalam">
                                <img id="prevDalam" class="img-fluid rounded mt-3 d-none shadow-sm" style="max-height: 150px;">
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-5">
                        <button type="submit" class="btn btn-primary btn-lg px-5 py-3 rounded-pill shadow-lg hover-scale" <?php echo !$canSubmit ? 'disabled' : ''; ?>>
                            <i class="fas fa-paper-plane me-2"></i> KIRIM USULAN UPDATE DESIL
                        </button>
                        <p class="text-muted small mt-3">Data yang dikirim akan diverifikasi oleh petugas lapangan.</p>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<!-- Photo Editor Modal -->
<div class="modal fade" id="editorModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-dark text-white border-0">
                <h5 class="modal-title fw-bold"><i class="fas fa-crop-alt me-2"></i> Sesuaikan & Kompres Foto</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0 bg-light">
                <div class="img-container" style="height: 500px; background: #222; display: flex; align-items: center; justify-content: center;">
                    <img id="editorImage" src="" style="max-width: 100%;">
                </div>
            </div>
            <div class="modal-footer bg-white border-0 justify-content-between p-3">
                <div class="btn-group shadow-sm">
                    <button type="button" class="btn btn-light" onclick="cropper.rotate(-90)" title="Putar Kiri"><i class="fas fa-undo"></i></button>
                    <button type="button" class="btn btn-light" onclick="cropper.rotate(90)" title="Putar Kanan"><i class="fas fa-redo"></i></button>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary rounded-pill px-4 shadow-sm" id="saveCrop">Gunakan Foto</button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-light-subtle { background-color: #fbfbfd; }
    .transition-all { transition: all 0.3s ease; }
    .hover-translate-y:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
    .hover-scale:hover { transform: scale(1.05); }
    .hover-bg-white:hover { background-color: white !important; cursor: pointer; border-color: var(--primary-color) !important; }
    .upload-area { border: 2px dashed #dee2e6; }
    .card-select { border: 1px solid #eee; }
    .form-control:focus, .form-select:focus { border-color: #667eea; box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.1); }
    .cursor-pointer { cursor: pointer; }
</style>

<script>
    function toggleLainnya(select, targetId) {
        const target = document.getElementById(targetId);
        if (select.value === 'Lainnya') {
            target.classList.remove('d-none');
            target.required = true;
        } else {
            target.classList.add('d-none');
            target.required = false;
        }
    }

    // Photo Handling Logic
    let cropper;
    let currentInputId, currentPreviewId, currentHiddenId;
    const editorModal = new bootstrap.Modal(document.getElementById('editorModal'));
    const editorImage = document.getElementById('editorImage');

    function initCropper(inputId, previewId, hiddenId) {
        const input = document.getElementById(inputId);
        input.addEventListener('change', function(e) {
            if (e.target.files && e.target.files[0]) {
                currentInputId = inputId;
                currentPreviewId = previewId;
                currentHiddenId = hiddenId;

                const reader = new FileReader();
                reader.onload = function(event) {
                    editorImage.src = event.target.result;
                    editorModal.show();
                };
                reader.readAsDataURL(e.target.files[0]);
            }
        });
    }

    document.getElementById('editorModal').addEventListener('shown.bs.modal', function() {
        cropper = new Cropper(editorImage, {
            viewMode: 2,
            autoCropArea: 1,
            restore: false,
            guides: true,
            center: true,
            highlight: false,
            cropBoxMovable: true,
            cropBoxResizable: true,
        });
    });

    document.getElementById('editorModal').addEventListener('hidden.bs.modal', function() {
        if(cropper) cropper.destroy();
        document.getElementById(currentInputId).value = ""; 
    });

    document.getElementById('saveCrop').addEventListener('click', function() {
        const canvas = cropper.getCroppedCanvas({ maxWidth: 1200, maxHeight: 1200 });
        const base64 = canvas.toDataURL('image/jpeg', 0.7);
        
        document.getElementById(currentHiddenId).value = base64;
        const preview = document.getElementById(currentPreviewId);
        preview.src = base64;
        preview.classList.remove('d-none');
        
        // Find the icon and text in upload area and hide them
        const area = preview.closest('.upload-area');
        area.querySelectorAll('i, p').forEach(el => el.classList.add('d-none'));
        
        editorModal.hide();
    });

    initCropper('inputKK', 'prevKK', 'base64KK');
    initCropper('inputDepan', 'prevDepan', 'base64Depan');
    initCropper('inputDalam', 'prevDalam', 'base64Dalam');

    // Validation
    document.getElementById('desilForm').onsubmit = function() {
        const kk = document.getElementById('base64KK').value;
        const depan = document.getElementById('base64Depan').value;
        const dalam = document.getElementById('base64Dalam').value;
        
        if (!kk || !depan || !dalam) {
            alert('Silakan upload dan sesuaikan ketiga foto yang diwajibkan (KK, Rumah Depan, Rumah Dalam).');
            return false;
        }
        return true;
    };
</script>

<?php include __DIR__ . '/layout_footer.php'; ?>
