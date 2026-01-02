<?php include __DIR__ . '/layout_header.php'; ?>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="d-flex align-items-center">
            <i class="fas fa-book-open fa-3x text-primary me-3"></i>
            <div>
                <h2 class="fw-bold mb-0">Pusat Dokumentasi & Bantuan</h2>
                <p class="text-muted">Panduan penggunaan sistem SI-BANDES untuk masyarakat.</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <div class="list-group list-group-flush" id="doc-tabs" role="tablist">
                    <a class="list-group-item list-group-item-action active border-0 rounded-3 mb-2 p-3" id="tab-registrasi-list" data-bs-toggle="list" href="#tab-registrasi" role="tab">
                        <i class="fas fa-user-plus me-2 text-primary"></i> Panduan Registrasi
                    </a>
                    <a class="list-group-item list-group-item-action border-0 rounded-3 mb-2 p-3" id="tab-usulan-list" data-bs-toggle="list" href="#tab-usulan" role="tab">
                        <i class="fas fa-file-invoice me-2 text-success"></i> Alur Usulan Bantuan
                    </a>
                    <a class="list-group-item list-group-item-action border-0 rounded-3 mb-2 p-3" id="tab-syarat-list" data-bs-toggle="list" href="#tab-syarat" role="tab">
                        <i class="fas fa-clipboard-check me-2 text-warning"></i> Syarat & Ketentuan
                    </a>
                    <a class="list-group-item list-group-item-action border-0 rounded-3 p-3" id="tab-faq-list" data-bs-toggle="list" href="#tab-faq" role="tab">
                        <i class="fas fa-question-circle me-2 text-info"></i> Tanya Jawab (FAQ)
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 p-lg-5">
                <div class="tab-content">
                    <!-- Registrasi -->
                    <div class="tab-pane fade show active" id="tab-registrasi" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="fw-bold mb-0">Cara Mendaftar Akun</h4>
                            <a href="?page=dokumentasi_registrasi_cetak" target="_blank" class="btn btn-outline-danger btn-sm rounded-pill">
                                <i class="fas fa-file-pdf me-2"></i>Unduh Versi PDF
                            </a>
                        </div>
                        <div class="timeline-simple">
                            <div class="d-flex mb-4">
                                <div class="step-num bg-primary text-white rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; flex-shrink: 0;">1</div>
                                <div>
                                    <h6 class="fw-bold">Klik Menu Daftar</h6>
                                    <p class="text-muted small">Akses halaman login dan pilih tautan "Daftar Disini" atau klik tombol "Daftar" di beranda.</p>
                                </div>
                            </div>
                            <div class="d-flex mb-4">
                                <div class="step-num bg-primary text-white rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; flex-shrink: 0;">2</div>
                                <div>
                                    <h6 class="fw-bold">Lengkapi Data Diri</h6>
                                    <p class="text-muted small">Isikan Nama Lengkap, Nomor WhatsApp yang aktif, Username, dan Password (minimal 8 karakter).</p>
                                </div>
                            </div>
                            <div class="d-flex mb-4">
                                <div class="step-num bg-primary text-white rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; flex-shrink: 0;">3</div>
                                <div>
                                    <h6 class="fw-bold">Verifikasi OTP</h6>
                                    <p class="text-muted small">Sistem akan mengirimkan kode 6 digit ke WhatsApp Anda. Masukkan kode tersebut pada halaman verifikasi.</p>
                                </div>
                            </div>
                            <div class="d-flex">
                                <div class="step-num bg-primary text-white rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; flex-shrink: 0;">4</div>
                                <div>
                                    <h6 class="fw-bold">Selesai</h6>
                                    <p class="text-muted small">Akun Anda aktif dan Anda dapat langsung login untuk mengajukan usulan bantuan.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Usulan -->
                    <div class="tab-pane fade" id="tab-usulan" role="tabpanel">
                        <h4 class="fw-bold mb-4">Alur Pengajuan Usulan</h4>
                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 bg-light h-100">
                                    <i class="fas fa-edit text-success mb-2"></i>
                                    <h6 class="fw-bold">1. Isi Formulir</h6>
                                    <p class="small text-muted mb-0">Pilih kategori bantuan, lengkapi data NIK/KK, dan jelaskan kondisi Anda.</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 bg-light h-100">
                                    <i class="fas fa-camera text-success mb-2"></i>
                                    <h6 class="fw-bold">2. Upload Dokumen</h6>
                                    <p class="small text-muted mb-0">Unggah foto KTP, KK, dan foto rumah sebagai bukti pendukung.</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 bg-light h-100">
                                    <i class="fas fa-search-location text-success mb-2"></i>
                                    <h6 class="fw-bold">3. Verifikasi Lapangan</h6>
                                    <p class="small text-muted mb-0">Petugas desa akan melakukan validasi data dan meninjau lokasi rumah Anda.</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 bg-light h-100">
                                    <i class="fas fa-check-double text-success mb-2"></i>
                                    <h6 class="fw-bold">4. Keputusan</h6>
                                    <p class="small text-muted mb-0">Status usulan (Diterima/Ditolak) akan diinformasikan melalui sistem atau WhatsApp.</p>
                                </div>
                            </div>
                        </div>
                        <div class="alert alert-info d-flex align-items-center">
                            <i class="fas fa-info-circle me-3 fa-2x"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Penting!</h6>
                                <p class="small mb-0">Pastikan titik GPS yang Anda pilih pada peta akurat sesuai lokasi rumah tinggal Anda.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Syarat -->
                    <div class="tab-pane fade" id="tab-syarat" role="tabpanel">
                        <h4 class="fw-bold mb-4">Syarat & Ketentuan Umum</h4>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item px-0 py-3 d-flex">
                                <i class="fas fa-check-circle text-primary me-3 mt-1"></i>
                                <span>Warga asli desa yang dibuktikan dengan KTP dan KK setempat.</span>
                            </li>
                            <li class="list-group-item px-0 py-3 d-flex">
                                <i class="fas fa-check-circle text-primary me-3 mt-1"></i>
                                <span>Data yang diinputkan harus benar dan dapat dipertanggungjawabkan.</span>
                            </li>
                            <li class="list-group-item px-0 py-3 d-flex">
                                <i class="fas fa-check-circle text-primary me-3 mt-1"></i>
                                <span>Satu NIK/KK hanya dapat mengajukan usulan bantuan sejenis yang belum selesai diproses.</span>
                            </li>
                            <li class="list-group-item px-0 py-3 d-flex">
                                <i class="fas fa-check-circle text-primary me-3 mt-1"></i>
                                <span>Penyalahgunaan data atau input data palsu dapat dikenakan sanksi administrasi.</span>
                            </li>
                        </ul>
                    </div>

                    <!-- FAQ -->
                    <div class="tab-pane fade" id="tab-faq" role="tabpanel">
                        <h4 class="fw-bold mb-4">Tanya Jawab (FAQ)</h4>
                        <div class="accordion accordion-flush" id="faqAccordion">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                        Berapa lama proses verifikasi usulan?
                                    </button>
                                </h2>
                                <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-muted small">
                                        Biasanya memakan waktu 3-7 hari kerja tergantung dari kelengkapan berkas dan jadwal kunjungan lapangan petugas.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                        Bagaimana jika saya lupa password?
                                    </button>
                                </h2>
                                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-muted small">
                                        Silakan hubungi admin desa melalui menu "Kontak & Saran" atau datang langsung ke kantor desa dengan membawa KTP asli.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                        Apakah saya bisa mengubah data usulan yang sudah dikirim?
                                    </button>
                                </h2>
                                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-muted small">
                                        Usulan yang sudah dikirim tidak dapat diubah. Jika ada kesalahan fatal, silakan ajukan pembatalan melalui kontak admin.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .list-group-item-action.active {
        background-color: var(--primary-color) !important;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .timeline-simple {
        border-left: 2px solid #eef0f2;
        padding-left: 20px;
        margin-left: 10px;
    }
    .timeline-simple > div {
        position: relative;
    }
    .timeline-simple > div::before {
        content: '';
        position: absolute;
        left: -27px;
        top: 15px;
        width: 12px;
        height: 12px;
        background: white;
        border: 2px solid var(--primary-color);
        border-radius: 50%;
    }
</style>

<?php include __DIR__ . '/layout_footer.php'; ?>
