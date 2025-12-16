# SI-BANDES - Sistem Informasi Bantuan Sosial Desa

[![PHP Version](https://img.shields.io/badge/PHP-7.4%2B-blue)](https://php.net)
[![License](https://img.shields.io/badge/License-MIT-green)](LICENSE)
[![Database](https://img.shields.io/badge/Database-MySQL%2FMariaDB-orange)](https://mariadb.org)

## 📋 Deskripsi

SI-BANDES (Sistem Informasi Bantuan Sosial Desa) adalah aplikasi web berbasis PHP untuk mengelola data bantuan sosial di tingkat desa. Sistem ini memungkinkan masyarakat mengajukan usulan bantuan dan admin mengelola data penerima manfaat.

## ✨ Fitur Utama

### 👥 Untuk Masyarakat

- ✅ Registrasi dengan verifikasi OTP WhatsApp
- ✅ Login dengan CAPTCHA
- ✅ Pengajuan usulan bantuan sosial
- ✅ Upload dokumen pendukung (KTP, KK, Foto Rumah)
- ✅ Cek status bantuan secara publik

### 🔐 Untuk Admin/Operator

- ✅ Dashboard statistik real-time
- ✅ Manajemen data penduduk (CRUD, Import/Export CSV)
- ✅ Verifikasi usulan bantuan (Approve/Reject)
- ✅ Kirim pesan WhatsApp ke user
- ✅ Export laporan (CSV, Print/PDF)
- ✅ Pengaturan modul dan waktu pendataan
- ✅ Custom format formulir usulan (JSON)
- ✅ Backup & Restore database

### 🛡️ Keamanan

- ✅ CSRF Protection
- ✅ Security Headers (XSS, Clickjacking)
- ✅ Password hashing (bcrypt)
- ✅ Role-based access control (Super Admin, Admin, Operator, User)
- ✅ Session management

## 🚀 Instalasi

### Persyaratan Sistem

- PHP 7.4 atau lebih tinggi
- MySQL 5.7+ atau MariaDB 10.3+
- Apache/Nginx dengan mod_rewrite
- Ekstensi PHP: PDO, mbstring, curl, zip, fileinfo

### Langkah Instalasi

1. **Clone Repository**

   ```bash
   git clone https://github.com/daerubi/si-bandes.git
   cd si-bandes
   ```

2. **Install Dependencies**

   ```bash
   composer install
   ```

3. **Konfigurasi Database**

   ```bash
   cp config/database.example.php config/database.php
   ```

   Edit `config/database.php` dengan kredensial database Anda.

4. **Jalankan Installer**
   Buka browser dan akses:

   ```
   http://localhost/si-bandes/installer-wizard.php
   ```

   Ikuti wizard instalasi untuk setup database dan admin.

5. **Selesai!**
   Login ke dashboard:

   ```
   http://localhost/si-bandes/
   ```

## 📖 Dokumentasi

- [Panduan Instalasi Lengkap](INSTALLATION_CHECKLIST.md)
- [Panduan Deployment](DEPLOYMENT_GUIDE.md)
- [Struktur Proyek](PROJECT_STRUCTURE.md)
- [Quick Start Guide](QUICK_START.md)
- [Changelog](CHANGELOG.md)

## 🔧 Konfigurasi

### WhatsApp Integration

Edit `web/helpers/whatsapp_helper.php` dan masukkan API token Anda:

```php
private static $apiToken = 'YOUR_API_TOKEN_HERE';
```

### Custom Fields

Tambahkan field custom pada formulir usulan melalui:

```
Dashboard > Settings > Modul & Waktu > Custom Format Usulan
```

## 📦 Deployment

### Manual Upload

1. Upload semua file ke server (public_html)
2. Import database atau jalankan installer
3. Set permissions: 755 untuk folder, 644 untuk file
4. Konfigurasi database.php

### Via Git

```bash
git clone https://github.com/daerubi/si-bandes.git
composer install --no-dev
```

## 🤝 Kontribusi

Kontribusi sangat diterima! Silakan baca [CONTRIBUTING.md](CONTRIBUTING.md) untuk panduan.

## 📄 Lisensi

Proyek ini dilisensikan di bawah [MIT License](LICENSE).

## 👨‍💻 Developer

Dikembangkan dengan ❤️ untuk memudahkan pengelolaan bantuan sosial di desa.

## 📞 Support

Jika ada pertanyaan atau masalah, silakan buat [Issue](https://github.com/daerubi/si-bandes/issues) di GitHub.

---

**SI-BANDES** - Transparansi dan Efisiensi Bantuan Sosial Desa
