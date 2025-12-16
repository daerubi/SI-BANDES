# 🌐 Panduan Instalasi SI-BANDES di Web Hosting Gratis

## 📋 Panduan untuk ByetHost / InfinityFree / 000WebHost

Tutorial lengkap instalasi SI-BANDES di hosting gratis seperti ByetHost, InfinityFree, atau hosting gratis lainnya.

---

## 🎯 Persiapan

### Yang Anda Butuhkan

1. ✅ Akun hosting gratis (ByetHost, InfinityFree, 000WebHost, dll)
2. ✅ File `SI-BANDES-v1.0-PRODUCTION.zip`
3. ✅ Akses ke cPanel/Control Panel
4. ✅ Koneksi internet stabil

### Hosting Gratis yang Direkomendasikan

- **InfinityFree**: <https://infinityfree.net> (Unlimited bandwidth, MySQL)
- **ByetHost**: <https://byethost.com> (cPanel, MySQL)
- **000WebHost**: <https://www.000webhost.com> (PHP 7.4, MySQL)

---

## 📝 Langkah 1: Daftar Hosting Gratis

### Untuk ByetHost

1. Buka: <https://byethost.com>
2. Klik **"Sign Up"** atau **"Get Started Free"**
3. Isi form pendaftaran:
   - Email
   - Password
   - Domain (pilih subdomain gratis, contoh: `sibandes.byethost7.com`)
4. Verifikasi email
5. Login ke cPanel

### Untuk InfinityFree

1. Buka: <https://infinityfree.net>
2. Klik **"Sign Up Now"**
3. Pilih subdomain gratis (contoh: `sibandes.infinityfreeapp.com`)
4. Verifikasi email
5. Login ke Control Panel

---

## 📂 Langkah 2: Upload File

### Metode A: Via File Manager (Recommended)

1. **Login ke cPanel**
   - URL biasanya: `http://cpanel.byethost.com/panel/`
   - Atau dari dashboard hosting

2. **Buka File Manager**
   - Cari menu **"File Manager"** atau **"Files"**
   - Klik untuk membuka

3. **Navigasi ke Folder Public**
   - Masuk ke folder `htdocs` atau `public_html`
   - Ini adalah folder root website Anda

4. **Upload ZIP File**
   - Klik tombol **"Upload"** (biasanya di toolbar atas)
   - Pilih file `SI-BANDES-v1.0-PRODUCTION.zip`
   - Tunggu hingga upload selesai (progress bar 100%)

5. **Extract File**
   - Kembali ke File Manager
   - Klik kanan pada file ZIP
   - Pilih **"Extract"** atau **"Unzip"**
   - File akan diekstrak ke folder `htdocs/public_html`

6. **Pindahkan File (Opsional)**
   - Jika file terekstrak ke subfolder, pindahkan semua file ke root
   - Pastikan file `index.php` ada di `htdocs/` atau `public_html/`

### Metode B: Via FTP (Alternatif)

1. **Download FTP Client**
   - FileZilla: <https://filezilla-project.org>

2. **Dapatkan Kredensial FTP**
   - Dari cPanel, cari **"FTP Accounts"** atau **"FTP Details"**
   - Catat: Host, Username, Password, Port

3. **Connect via FileZilla**
   - Host: `ftp.yourdomain.com` atau IP server
   - Username: (dari cPanel)
   - Password: (dari cPanel)
   - Port: 21

4. **Upload File**
   - Extract ZIP di komputer Anda terlebih dahulu
   - Upload semua file ke folder `htdocs/` atau `public_html/`

---

## 🗄️ Langkah 3: Buat Database MySQL

### Di cPanel (ByetHost/InfinityFree)

1. **Buka MySQL Databases**
   - Dari cPanel, cari menu **"MySQL Databases"**
   - Atau buka: `http://cpanel.byethost.com/panel/indexpl.php?option=mysql`

2. **Buat Database Baru**
   - Scroll ke bagian **"Create New Database"**
   - Nama database: `sibandes` (atau nama lain)
   - Klik **"Create Database"**
   - **CATAT NAMA DATABASE** (biasanya ada prefix, contoh: `b7_12345678_sibandes`)

3. **Buat User Database**
   - Scroll ke **"MySQL Users"** atau **"Add New User"**
   - Username: `sibandes_user`
   - Password: Buat password kuat (minimal 8 karakter)
   - Klik **"Create User"**
   - **CATAT USERNAME & PASSWORD**

4. **Tambahkan User ke Database**
   - Scroll ke **"Add User to Database"**
   - Pilih user yang baru dibuat
   - Pilih database yang baru dibuat
   - Klik **"Add"**
   - Pada halaman privileges, centang **"ALL PRIVILEGES"**
   - Klik **"Make Changes"**

5. **Catat Informasi Database**

   ```
   Database Host: localhost (atau sql123.byethost.com)
   Database Name: b7_12345678_sibandes
   Database User: b7_12345678_sibandes_user
   Database Password: [password yang Anda buat]
   ```

---

## 🚀 Langkah 4: Jalankan Installer

1. **Buka Browser**
   - Akses: `http://yourdomain.byethost7.com/installer-wizard.php`
   - Ganti `yourdomain` dengan subdomain Anda

2. **Ikuti Wizard Instalasi**

   **Step 1: Welcome**
   - Baca informasi
   - Klik **"Next"** atau **"Mulai Instalasi"**

   **Step 2: System Check**
   - Sistem akan mengecek PHP version, extensions, dll
   - Pastikan semua ✅ (hijau)
   - Jika ada ❌ (merah), hubungi support hosting
   - Klik **"Next"**

   **Step 3: Database Configuration**
   - **Database Host**: `localhost` (atau dari info hosting)
   - **Database Name**: `b7_12345678_sibandes` (yang Anda catat)
   - **Database User**: `b7_12345678_sibandes_user`
   - **Database Password**: [password database]
   - **Table Prefix**: Biarkan kosong atau isi `si_`
   - Klik **"Test Connection"** (jika ada)
   - Klik **"Next"**

   **Step 4: Admin Account**
   - **Username**: `admin` (atau username pilihan Anda)
   - **Password**: Buat password kuat
   - **Nama Lengkap**: Nama Anda
   - **Email**: Email Anda
   - **Nomor WhatsApp**: 08xxxxxxxxxx
   - Klik **"Install"**

   **Step 5: Installation Progress**
   - Tunggu proses instalasi (membuat tabel database)
   - Jangan tutup browser!

   **Step 6: Success**
   - Instalasi selesai! ✅
   - Klik **"Login to Dashboard"**

3. **Login Pertama Kali**
   - URL: `http://yourdomain.byethost7.com/`
   - Username: (yang Anda buat di step 4)
   - Password: (yang Anda buat di step 4)
   - Isi CAPTCHA
   - Klik **"Login"**

---

## 🔒 Langkah 5: Keamanan Pasca-Instalasi

### PENTING! Lakukan ini setelah instalasi

1. **Hapus File Installer**
   - Via File Manager, hapus file:
     - `installer-wizard.php`
     - `installer-premium.html`
     - Folder `install/` (opsional)
   - Ini mencegah orang lain menginstall ulang

2. **Ubah Password Default**
   - Login ke dashboard
   - Masuk ke **Settings > Users**
   - Edit user admin
   - Ganti password

3. **Konfigurasi WhatsApp (Opsional)**
   - Edit file `web/helpers/whatsapp_helper.php`
   - Masukkan API token Anda
   - Atau lewati jika belum punya

---

## ⚠️ Troubleshooting

### Problem 1: "Database Connection Failed"

**Solusi:**

- Cek kembali nama database, user, password
- Pastikan user sudah ditambahkan ke database
- Coba ganti `localhost` dengan `127.0.0.1` atau hostname dari hosting
- Hubungi support hosting untuk konfirmasi hostname

### Problem 2: "500 Internal Server Error"

**Solusi:**

- Cek file `.htaccess` - pastikan ada dan tidak corrupt
- Cek permissions folder:
  - Folder: 755
  - File: 644
  - `uploads/`, `backups/`, `logs/`: 777
- Aktifkan error reporting di `index.php` (sementara):

  ```php
  error_reporting(E_ALL);
  ini_set('display_errors', 1);
  ```

### Problem 3: "404 Not Found" pada halaman

**Solusi:**

- Pastikan mod_rewrite aktif (biasanya sudah aktif di hosting gratis)
- Cek file `.htaccess` ada di root folder
- Hubungi support hosting untuk enable mod_rewrite

### Problem 4: Upload file tidak berfungsi

**Solusi:**

- Cek folder `uploads/` ada dan writable (permission 777)
- Cek `php.ini` atau `.htaccess` untuk `upload_max_filesize`
- Hosting gratis biasanya limit 2-10MB per file

### Problem 5: "Too Many Queries" atau "Resource Limit"

**Solusi:**

- Hosting gratis punya limit resource
- Kurangi jumlah data yang ditampilkan per halaman
- Gunakan pagination
- Upgrade ke hosting berbayar jika traffic tinggi

---

## 📊 Batasan Hosting Gratis

### Perlu Diketahui

- ⚠️ **Bandwidth**: Terbatas (biasanya 5-10GB/bulan)
- ⚠️ **Storage**: Terbatas (1-5GB)
- ⚠️ **Database Size**: Terbatas (100-500MB)
- ⚠️ **CPU/RAM**: Terbatas (bisa lambat saat traffic tinggi)
- ⚠️ **Ads**: Beberapa hosting gratis inject iklan
- ⚠️ **Uptime**: Tidak dijamin 100%
- ⚠️ **Support**: Terbatas atau tidak ada

### Rekomendasi

- ✅ Gunakan untuk **testing** atau **demo**
- ✅ Untuk **production**, gunakan hosting berbayar
- ✅ Backup database secara berkala
- ✅ Monitor resource usage

---

## 🎯 Setelah Instalasi

### Hal yang Perlu Dilakukan

1. **Setup Desa Info**
   - Login ke dashboard
   - Masuk ke **Settings > Profil Desa**
   - Isi informasi desa

2. **Import Data Penduduk**
   - Masuk ke **Data Penduduk**
   - Download template CSV
   - Isi data
   - Import

3. **Test Semua Fitur**
   - Registrasi user baru
   - Ajukan usulan bantuan
   - Test export/import
   - Test cek bansos publik

4. **Backup Database**
   - Masuk ke **Settings > Database & Backup**
   - Buat backup pertama
   - Download dan simpan

---

## 🔗 Link Penting

- **Demo Online**: `http://yourdomain.byethost7.com`
- **Admin Login**: `http://yourdomain.byethost7.com/?page=login`
- **Cek Bansos Publik**: `http://yourdomain.byethost7.com/?page=cek_bansos`
- **cPanel**: `http://cpanel.byethost.com/panel/`

---

## 📞 Butuh Bantuan?

### Support

- **GitHub Issues**: <https://github.com/daerubi/si-bandes/issues>
- **Documentation**: Lihat file MD di repository
- **Hosting Support**: Hubungi support hosting Anda

---

## ✅ Checklist Instalasi

Gunakan checklist ini untuk memastikan instalasi berhasil:

- [ ] Akun hosting gratis sudah dibuat
- [ ] File ZIP sudah diupload dan diekstrak
- [ ] Database MySQL sudah dibuat
- [ ] User database sudah dibuat dan ditambahkan
- [ ] Installer wizard sudah dijalankan
- [ ] Login admin berhasil
- [ ] File installer sudah dihapus
- [ ] Password admin sudah diganti
- [ ] Profil desa sudah diisi
- [ ] Backup database pertama sudah dibuat
- [ ] Semua fitur sudah ditest

---

**Selamat!** SI-BANDES Anda sekarang sudah online dan bisa diakses dari mana saja! 🎉

---

**Panduan**: Instalasi Hosting Gratis  
**Platform**: ByetHost, InfinityFree, 000WebHost  
**Versi**: SI-BANDES v1.0  
**Update**: December 16, 2025
