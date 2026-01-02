<?php
// app/Views/dokumentasi_registrasi_cetak.php
// Printable Documentation for Registration Module

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dokumentasi Modul Registrasi - SI-BANDES</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Times New Roman', Times, serif; }
        .report-header { border-bottom: 3px double #000; margin-bottom: 20px; padding-bottom: 10px; }
        .step-num { 
            width: 30px; height: 30px; 
            background: #000; color: #fff; 
            border-radius: 50%; 
            display: inline-flex; align-items: center; justify-content: center;
            font-weight: bold; margin-right: 10px;
        }
        .img-placeholder {
            border: 1px dashed #ccc;
            background: #f9f9f9;
            height: 150px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            margin: 15px 0;
        }
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
            .container { max-width: 100%; border: none; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print bg-dark text-white p-3 mb-4 sticky-top">
        <div class="container d-flex justify-content-between align-items-center">
            <span>Pratinjau Dokumentasi Registrasi</span>
            <div>
                <button onclick="window.print()" class="btn btn-primary btn-sm me-2">Cetak / Simpan PDF</button>
                <a href="?page=dokumentasi" class="btn btn-secondary btn-sm">Kembali</a>
            </div>
        </div>
    </div>

    <div class="container my-5">
        <div class="report-header text-center">
            <h3 class="fw-bold mb-0">SI-BANDES PLUS</h3>
            <p class="mb-0">Sistem Informasi Bantuan Sosial Desa - Manajemen Pendataan Terintegrasi</p>
            <h4 class="fw-bold mt-2">PANDUAN PENGGUNA: MODUL REGISTRASI</h4>
        </div>

        <div class="mb-5">
            <h5 class="fw-bold border-bottom pb-2 mb-3">1. Deskripsi Modul</h5>
            <p>Modul registrasi adalah pintu utama bagi masyarakat desa untuk mendapatkan akses ke dalam sistem SI-BANDES. Modul ini dirancang dengan tingkat keamanan tinggi menggunakan verifikasi One-Time Password (OTP) melalui WhatsApp untuk memastikan validitas data pengguna.</p>
        </div>

        <div class="mb-5">
            <h5 class="fw-bold border-bottom pb-2 mb-3">2. Persyaratan Pendaftaran</h5>
            <ul>
                <li>Memiliki Nomor WhatsApp aktif.</li>
                <li>Menyiapkan Username unik.</li>
                <li>Password minimal 8 karakter.</li>
                <li>Menyiapkan NIK (Nomor Induk Kependudukan) untuk profil lanjutan.</li>
            </ul>
        </div>

        <div class="mb-5">
            <h5 class="fw-bold border-bottom pb-2 mb-3">3. Alur Registrasi Sistem</h5>
            
            <div class="mb-4">
                <div class="d-flex align-items-start mb-2">
                    <div class="step-num">1</div>
                    <h6 class="fw-bold mt-1">Mengakses Halaman Registrasi</h6>
                </div>
                <p class="px-5">Klik tombol <strong>"Daftar"</strong> pada halaman utama atau pilih <strong>"Daftar Disini"</strong> pada halaman login. Pengguna akan diarahkan ke formulir pendaftaran.</p>
                <div class="img-placeholder mx-5">[ Tampilan Layar: Formulir Pendaftaran ]</div>
            </div>

            <div class="mb-4">
                <div class="d-flex align-items-start mb-2">
                    <div class="step-num">2</div>
                    <h6 class="fw-bold mt-1">Pengisian Data Diri</h6>
                </div>
                <p class="px-5">Masukkan Nama Lengkap, Nomor WhatsApp (pastikan diawali 08/62), Username, dan Password. Klik tombol <strong>"Daftar Sekarang"</strong>.</p>
            </div>

            <div class="mb-4">
                <div class="d-flex align-items-start mb-2">
                    <div class="step-num">3</div>
                    <h6 class="fw-bold mt-1">Verifikasi OTP</h6>
                </div>
                <p class="px-5">Sistem akan mengirimkan 6 digit kode OTP ke nomor WhatsApp yang didaftarkan. Masukkan kode tersebut pada kotak verifikasi yang tersedia di layar.</p>
                <div class="img-placeholder mx-5">[ Tampilan Layar: Input Kode OTP ]</div>
            </div>

            <div class="mb-4">
                <div class="d-flex align-items-start mb-2">
                    <div class="step-num">4</div>
                    <h6 class="fw-bold mt-1">Konfirmasi Selesai</h6>
                </div>
                <p class="px-5">Jika OTP sesuai, akun akan otomatis aktif. Pengguna dapat langsung login menggunakan username dan password yang telah dibuat.</p>
            </div>
        </div>

        <div class="mb-5">
            <h5 class="fw-bold border-bottom pb-2 mb-3">4. Penyelesaian Masalah (Troubleshooting)</h5>
            <table class="table table-bordered">
                <thead class="bg-light">
                    <tr>
                        <th width="30%">Masalah</th>
                        <th width="70%">Solusi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>OTP Tidak Masuk</td>
                        <td>Pastikan nomor WhatsApp aktif dan terhubung internet. Tunggu 60 detik sebelum menekan tombol kirim ulang.</td>
                    </tr>
                    <tr>
                        <td>Username Sudah Ada</td>
                        <td>Pilih username lain, tambahkan angka atau karakter unik untuk membedakan.</td>
                    </tr>
                    <tr>
                        <td>Halaman Error</td>
                        <td>Muat ulang halaman browser atau bersihkan cache browser Anda.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mt-5 text-center text-muted small border-top pt-3">
            <p>&copy; <?php echo date('Y'); ?> Tim Pengembang SI-BANDES. Dokumen ini dihasilkan secara otomatis oleh sistem.</p>
        </div>
    </div>

</body>
</html>
