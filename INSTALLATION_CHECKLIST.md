# ✅ Installation Checklist - CMS Bansos Desa

Checklist lengkap untuk instalasi dan setup CMS Bansos Desa.

---

## 📋 Pre-Installation Checklist

### Server Requirements
- [ ] PHP 7.4 atau lebih tinggi terinstall
- [ ] MySQL 5.7+ atau MariaDB 10.2+ terinstall
- [ ] Apache 2.4+ dengan mod_rewrite enabled
- [ ] Composer terinstall
- [ ] Node.js 14+ dan NPM terinstall
- [ ] Git terinstall (optional)

### PHP Extensions
- [ ] mysqli
- [ ] gd
- [ ] json
- [ ] mbstring
- [ ] openssl
- [ ] curl
- [ ] zip
- [ ] fileinfo

### Permissions
- [ ] Folder `uploads/` writable (755)
- [ ] Folder `backups/` writable (755)
- [ ] Folder `logs/` writable (755)
- [ ] Folder `temp/` writable (755)
- [ ] Folder `config/` writable (755)

### Domain & SSL
- [ ] Domain sudah terdaftar
- [ ] DNS sudah dikonfigurasi
- [ ] SSL certificate ready (Let's Encrypt recommended)

---

## 🚀 Installation Steps

### Step 1: Download & Extract
- [ ] Download source code
- [ ] Extract ke folder web server (htdocs/www/public_html)
- [ ] Rename folder jika perlu

### Step 2: Database Setup
- [ ] Login ke phpMyAdmin atau MySQL CLI
- [ ] Create database baru: `bansos_desa`
- [ ] Create user database dengan privileges
- [ ] Note: database name, username, password

### Step 3: Run Installer
- [ ] Buka browser: `http://your-domain.com/install/`
- [ ] Klik "Mulai Instalasi"

#### 3.1 Requirements Check
- [ ] Semua requirements passed (hijau)
- [ ] Jika ada yang merah, install/fix terlebih dahulu
- [ ] Klik "Lanjut"

#### 3.2 Database Configuration
- [ ] Masukkan database host (biasanya `localhost`)
- [ ] Masukkan port (default `3306`)
- [ ] Masukkan nama database
- [ ] Masukkan username database
- [ ] Masukkan password database
- [ ] Centang "Buat tabel database otomatis"
- [ ] Klik "Test & Lanjut"
- [ ] Pastikan koneksi berhasil

#### 3.3 Create Admin Account
- [ ] Masukkan nama lengkap
- [ ] Masukkan username (min 4 karakter)
- [ ] Masukkan nomor WhatsApp (format: 628xxx)
- [ ] Masukkan password (min 8 karakter)
- [ ] Konfirmasi password
- [ ] Masukkan email (optional)
- [ ] Klik "Lanjut"

#### 3.4 Village Information
- [ ] Masukkan nama desa
- [ ] Masukkan kode desa
- [ ] Masukkan kecamatan
- [ ] Masukkan kabupaten
- [ ] Masukkan provinsi
- [ ] Masukkan kode pos
- [ ] Masukkan alamat kantor desa
- [ ] Masukkan telepon (optional)
- [ ] Masukkan email (optional)
- [ ] Masukkan website (optional)
- [ ] Klik "Lanjut"

#### 3.5 System Settings
- [ ] Set panjang minimum password (default: 8)
- [ ] Set maksimum percobaan login (default: 5)
- [ ] Centang "Aktifkan CAPTCHA" (recommended)
- [ ] Set ukuran maksimum file upload (default: 5MB)
- [ ] Set kualitas kompresi gambar (default: 85%)
- [ ] Klik "Selesaikan Instalasi"

### Step 4: Post-Installation
- [ ] Instalasi selesai - lihat success message
- [ ] Catat informasi login admin
- [ ] **PENTING**: Hapus folder `install/`
  ```bash
  rm -rf install/
  # atau via File Manager
  ```

---

## 🔧 Configuration Checklist

### Environment Configuration
- [ ] Copy `.env.example` ke `.env`
- [ ] Edit `.env` dengan text editor
- [ ] Set `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`
- [ ] Set `APP_URL` dengan domain Anda
- [ ] Verify database credentials
- [ ] Save file

### Dependencies Installation
- [ ] Run `composer install --no-dev --optimize-autoloader`
- [ ] Run `npm install`
- [ ] Run `npm run build`
- [ ] Verify no errors

### File Permissions (Linux/Mac)
```bash
chmod -R 755 .
chmod -R 775 uploads backups logs temp
chmod 600 .env
chmod 600 config/database.php
```

### Apache Configuration
- [ ] Verify `.htaccess` exists di root
- [ ] Verify `mod_rewrite` enabled
- [ ] Verify `AllowOverride All` di virtual host
- [ ] Restart Apache

---

## 🔐 Security Checklist

### Basic Security
- [ ] Folder `install/` sudah dihapus
- [ ] File `.env` tidak accessible via browser
- [ ] File `config/database.php` tidak accessible
- [ ] Password admin strong (min 8 char, mixed case, numbers, symbols)
- [ ] Database user hanya punya akses ke database yang diperlukan

### SSL/HTTPS
- [ ] SSL certificate terinstall
- [ ] HTTPS enabled
- [ ] HTTP redirect ke HTTPS
- [ ] Update `APP_URL` di `.env` ke https://

### File Upload Security
- [ ] Upload folder di luar document root (recommended)
- [ ] File type validation enabled
- [ ] File size limits configured
- [ ] Virus scanning enabled (if available)

---

## 🌐 Cloud Storage Setup (Optional)

### Google Drive
- [ ] Buka Google Cloud Console
- [ ] Create project baru
- [ ] Enable Google Drive API
- [ ] Create OAuth 2.0 credentials
- [ ] Copy Client ID & Secret
- [ ] Login ke dashboard admin
- [ ] Menu: Pengaturan > Cloud Storage
- [ ] Add Google Drive provider
- [ ] Paste credentials
- [ ] Test connection
- [ ] Set as default (optional)
- [ ] Activate

### TeraBox
- [ ] Daftar di developer.terabox.com
- [ ] Dapatkan API key
- [ ] Login ke dashboard admin
- [ ] Menu: Pengaturan > Cloud Storage
- [ ] Add TeraBox provider
- [ ] Paste API key
- [ ] Test connection
- [ ] Activate

### Repeat for other providers:
- [ ] Mega
- [ ] Yandex Disk
- [ ] Dropbox
- [ ] OneDrive
- [ ] AWS S3
- [ ] Wasabi
- [ ] Backblaze B2

---

## 📱 WhatsApp API Setup (Optional)

### WhatsApp Business API
- [ ] Daftar di developers.facebook.com
- [ ] Create WhatsApp Business Account
- [ ] Verify business
- [ ] Get access token
- [ ] Setup webhook
- [ ] Login ke dashboard admin
- [ ] Menu: Pengaturan > Notifikasi
- [ ] Enable WhatsApp
- [ ] Paste API credentials
- [ ] Test send OTP
- [ ] Verify received

---

## 📧 Email Configuration (Optional)

### SMTP Setup (Gmail Example)
- [ ] Enable 2-factor authentication di Gmail
- [ ] Generate App Password
- [ ] Edit `.env`:
  ```env
  MAIL_ENABLED=true
  MAIL_DRIVER=smtp
  MAIL_HOST=smtp.gmail.com
  MAIL_PORT=587
  MAIL_USERNAME=your-email@gmail.com
  MAIL_PASSWORD=your-app-password
  MAIL_ENCRYPTION=tls
  ```
- [ ] Test send email dari dashboard

---

## 🔄 Backup Setup

### Automated Backup
- [ ] Verify cron jobs terinstall
- [ ] Add cron job untuk backup:
  ```bash
  crontab -e
  # Add:
  0 2 * * * /usr/bin/php /path/to/cms/cli/backup.php
  ```
- [ ] Test manual backup
- [ ] Verify backup file created
- [ ] Setup cloud backup sync (optional)

---

## 📊 Testing Checklist

### Functional Testing
- [ ] Login sebagai admin - SUCCESS
- [ ] Logout - SUCCESS
- [ ] Register user baru - SUCCESS
- [ ] Verify OTP - SUCCESS
- [ ] Login sebagai user - SUCCESS
- [ ] Create usulan bantuan - SUCCESS
- [ ] Upload KTP - SUCCESS
- [ ] Upload KK - SUCCESS
- [ ] Upload foto rumah - SUCCESS
- [ ] Submit usulan - SUCCESS
- [ ] View usulan list - SUCCESS
- [ ] Admin approve usulan - SUCCESS
- [ ] Export to Excel - SUCCESS
- [ ] Export to PDF - SUCCESS
- [ ] Search functionality - SUCCESS
- [ ] Notification received - SUCCESS

### Security Testing
- [ ] SQL injection test - BLOCKED
- [ ] XSS attack test - BLOCKED
- [ ] CSRF attack test - BLOCKED
- [ ] File upload malicious file - BLOCKED
- [ ] Brute force login - BLOCKED after 5 attempts
- [ ] Direct URL access without auth - BLOCKED

### Performance Testing
- [ ] Page load time < 3 seconds
- [ ] API response time < 1 second
- [ ] File upload speed acceptable
- [ ] Database queries optimized
- [ ] Images compressed properly

---

## 📱 Android App Setup (Optional)

### Build APK
- [ ] Install Android Studio
- [ ] Open `android/` folder
- [ ] Configure API endpoint di BuildConfig
- [ ] Sync Gradle
- [ ] Build > Generate Signed Bundle/APK
- [ ] Select APK
- [ ] Create keystore (first time)
- [ ] Build release APK
- [ ] Test APK on device
- [ ] Upload to server: `public/downloads/app-release.apk`

### Firebase Setup
- [ ] Create Firebase project
- [ ] Add Android app
- [ ] Download `google-services.json`
- [ ] Place in `android/app/`
- [ ] Enable Cloud Messaging
- [ ] Copy Server Key
- [ ] Add to `.env`:
  ```env
  FIREBASE_ENABLED=true
  FIREBASE_SERVER_KEY=your-server-key
  ```

---

## 🚀 Go Live Checklist

### Pre-Launch
- [ ] All features tested
- [ ] All bugs fixed
- [ ] Documentation complete
- [ ] User manual created
- [ ] Admin training done
- [ ] Backup system working
- [ ] Monitoring setup
- [ ] SSL certificate valid
- [ ] Performance optimized
- [ ] Security audit passed

### Launch Day
- [ ] Database backup created
- [ ] Files backup created
- [ ] Deploy to production
- [ ] Verify all features working
- [ ] Monitor error logs
- [ ] Monitor performance
- [ ] Announce to users
- [ ] Provide support

### Post-Launch
- [ ] Monitor daily for first week
- [ ] Collect user feedback
- [ ] Fix urgent bugs
- [ ] Plan improvements
- [ ] Schedule regular backups
- [ ] Schedule regular updates

---

## 📞 Support Contacts

### Technical Issues
- **Email**: support@desabansos.id
- **GitHub**: https://github.com/yourusername/cms-bansos-desa/issues
- **Documentation**: README.md, QUICK_START.md

### Emergency
- **Phone**: +62 xxx xxx xxxx
- **WhatsApp**: +62 xxx xxx xxxx
- **On-call**: Available 24/7

---

## ✅ Final Verification

Before going live, verify:

- [ ] ✅ Installation completed successfully
- [ ] ✅ Database configured and populated
- [ ] ✅ Admin account created and tested
- [ ] ✅ Village information configured
- [ ] ✅ All dependencies installed
- [ ] ✅ File permissions correct
- [ ] ✅ SSL/HTTPS working
- [ ] ✅ Backup system configured
- [ ] ✅ Security measures in place
- [ ] ✅ All features tested
- [ ] ✅ Documentation reviewed
- [ ] ✅ Support contacts ready

---

## 🎉 Congratulations!

Jika semua checklist di atas sudah ✅, maka:

**CMS Bansos Desa Anda sudah siap digunakan!** 🚀

---

**Version:** 1.0.0  
**Last Updated:** December 15, 2025  
**Status:** Production Ready
