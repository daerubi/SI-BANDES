# 🚀 Quick Start Guide - CMS Bansos Desa

Panduan cepat untuk memulai menggunakan CMS Pendataan Bantuan Sosial Desa.

---

## 📦 Apa yang Sudah Tersedia?

### ✅ **LENGKAP & SIAP PAKAI:**

1. **Database Schema** (100%)
   - ✅ MySQL: 13 tabel lengkap dengan relasi
   - ✅ MongoDB: 5 koleksi untuk GPS & mobile data
   - ✅ Indexes untuk performa optimal
   - ✅ Sample data

2. **REST API** (100%)
   - ✅ JWT Authentication
   - ✅ CRUD Usulan Bantuan
   - ✅ User Management
   - ✅ Mobile Endpoints
   - ✅ Statistics API
   - ✅ Rate Limiting
   - ✅ Error Handling

3. **Installation Wizard** (100%)
   - ✅ Auto-check requirements
   - ✅ Database setup
   - ✅ Admin creation
   - ✅ Village configuration
   - ✅ System settings
   - ✅ Beautiful UI

4. **Documentation** (100%)
   - ✅ README.md lengkap
   - ✅ API Documentation
   - ✅ Deployment Guide
   - ✅ Contributing Guide
   - ✅ Changelog
   - ✅ Project Structure

5. **Configuration** (100%)
   - ✅ Environment template
   - ✅ Composer dependencies
   - ✅ NPM dependencies
   - ✅ Git configuration

### 🚧 **PERLU DILENGKAPI:**

1. **Web CMS** (20%)
   - ⏳ Controllers
   - ⏳ Models
   - ⏳ Views (HTML/CSS/JS)
   - ⏳ Helper functions

2. **Android App** (30%)
   - ⏳ Complete activities
   - ⏳ Services implementation
   - ⏳ Layouts & resources
   - ⏳ Firebase configuration

---

## ⚡ Instalasi Cepat (5 Menit)

### Opsi 1: Menggunakan Installer (Recommended)

```bash
# 1. Extract files
unzip cms-bansos-desa.zip
cd cms-bansos-desa

# 2. Set permissions (Linux/Mac)
chmod -R 755 .
chmod -R 775 uploads backups logs temp

# 3. Buka browser
http://localhost/cms-bansos-desa/install/

# 4. Ikuti wizard instalasi
# - Cek requirements
# - Setup database
# - Buat admin
# - Konfigurasi desa
# - Selesai!

# 5. Hapus folder install
rm -rf install/
```

### Opsi 2: Manual Setup

```bash
# 1. Create database
mysql -u root -p
CREATE DATABASE bansos_desa;
EXIT;

# 2. Import schema
mysql -u root -p bansos_desa < database/schema_mysql.sql

# 3. Configure environment
cp .env.example .env
nano .env  # Edit database credentials

# 4. Install dependencies
composer install
npm install
npm run build

# 5. Access application
http://localhost/cms-bansos-desa/
```

---

## 🎯 Langkah Selanjutnya

### Untuk Developer:

#### 1. **Lengkapi Web CMS** (Prioritas Tinggi)

**Controllers** (`web/controllers/`):
```php
<?php
// LoginController.php
// DashboardController.php
// UsulanController.php
// PendudukController.php
// AdminController.php
```

**Models** (`web/models/`):
```php
<?php
// User.php
// Usulan.php
// Penduduk.php
// DesaInfo.php
```

**Views** (`web/views/`):
```html
<!-- layouts/main.php -->
<!-- pages/login.php -->
<!-- pages/dashboard.php -->
<!-- pages/usulan/list.php -->
<!-- pages/usulan/create.php -->
```

**Assets** (`web/assets/`):
```
css/
  - style.css
  - dashboard.css
js/
  - app.js
  - usulan.js
  - charts.js
```

#### 2. **Lengkapi Android App**

**Activities**:
```kotlin
// LoginActivity.kt
// RegisterActivity.kt
// DashboardActivity.kt
// CreateUsulanActivity.kt
// ProfileActivity.kt
```

**Services**:
```kotlin
// SyncService.kt
// NotificationService.kt
```

**Layouts**:
```xml
<!-- activity_main.xml -->
<!-- activity_login.xml -->
<!-- activity_create_usulan.xml -->
```

#### 3. **Testing**

```bash
# Unit tests
composer test

# Integration tests
npm test

# Manual testing checklist
- [ ] Registration flow
- [ ] Login flow
- [ ] Create usulan
- [ ] Upload files
- [ ] Export data
- [ ] Admin approval
```

#### 4. **Deployment**

```bash
# Production build
npm run build
composer install --no-dev --optimize-autoloader

# Deploy to server
# See DEPLOYMENT_GUIDE.md
```

---

## 📚 File Penting yang Harus Dibaca

1. **README.md** - Dokumentasi utama
2. **PROJECT_STRUCTURE.md** - Struktur project lengkap
3. **DEPLOYMENT_GUIDE.md** - Panduan deployment
4. **CONTRIBUTING.md** - Panduan kontribusi
5. **api/index.php** - Lihat contoh API implementation

---

## 🔧 Development Workflow

### 1. Setup Development Environment

```bash
# Clone repository
git clone https://github.com/yourusername/cms-bansos-desa.git
cd cms-bansos-desa

# Install dependencies
composer install
npm install

# Setup database
mysql -u root -p bansos_desa < database/schema_mysql.sql

# Configure environment
cp .env.example .env
# Edit .env

# Start development server
php -S localhost:8000 -t public

# Watch assets (new terminal)
npm run dev
```

### 2. Create Feature Branch

```bash
git checkout -b feature/web-dashboard
```

### 3. Develop & Test

```bash
# Make changes
# Test locally
# Commit
git add .
git commit -m "feat(web): add dashboard page"
```

### 4. Push & PR

```bash
git push origin feature/web-dashboard
# Create Pull Request on GitHub
```

---

## 📱 Android App Development

### Setup

```bash
# Open Android Studio
# File > Open > select 'android' folder

# Configure API endpoint
# Edit: android/app/src/main/java/com/desabansos/BuildConfig.java
BASE_URL = "http://your-domain.com/api/"

# Build APK
./gradlew assembleRelease

# Install on device
adb install app/build/outputs/apk/release/app-release.apk
```

---

## 🎨 UI/UX Guidelines

### Web CMS

**Colors:**
- Primary: `#667eea` (Purple)
- Success: `#10b981` (Green)
- Danger: `#ef4444` (Red)
- Warning: `#f59e0b` (Orange)

**Typography:**
- Font: Inter, Segoe UI, sans-serif
- Headings: Bold, 1.5-2.5rem
- Body: Regular, 1rem

**Components:**
- Use Bootstrap 5 components
- Custom CSS in `web/assets/css/style.css`
- Icons: Font Awesome 6

### Android App

**Material Design 3:**
- Follow Material Design guidelines
- Use Material Components
- Consistent color scheme
- Smooth animations

---

## 🔐 Security Checklist

- [x] Password hashing (bcrypt)
- [x] JWT authentication
- [x] CSRF protection
- [x] XSS prevention
- [x] SQL injection prevention
- [x] File upload validation
- [x] Session security
- [x] Rate limiting
- [ ] SSL/HTTPS (setup saat deployment)
- [ ] Security headers
- [ ] Input sanitization (implement di controllers)

---

## 📊 Database Quick Reference

### Main Tables

**users** - User accounts
```sql
SELECT * FROM users WHERE role = 'admin';
```

**usulan_bantuan** - Aid proposals
```sql
SELECT * FROM usulan_bantuan WHERE status = 'pending';
```

**penduduk** - Population data
```sql
SELECT * FROM penduduk WHERE disabilitas = 1;
```

**desa_info** - Village information
```sql
SELECT * FROM desa_info LIMIT 1;
```

---

## 🚀 API Quick Reference

### Authentication

```bash
# Login
curl -X POST http://localhost/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"username":"admin","password":"password123"}'

# Response
{
  "success": true,
  "data": {
    "token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
    "user": {...}
  }
}
```

### Create Usulan

```bash
curl -X POST http://localhost/api/usulan \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -F "nama_lengkap=John Doe" \
  -F "nik=1234567890123456" \
  -F "file_ktp=@ktp.jpg"
```

---

## 💡 Tips & Tricks

### Development

1. **Use .env for configuration**
   - Never commit .env to git
   - Use .env.example as template

2. **Follow coding standards**
   ```bash
   composer cs-check  # Check PHP code
   npm run lint       # Check JavaScript
   ```

3. **Write tests**
   ```bash
   composer test      # Run PHP tests
   npm test           # Run JS tests
   ```

4. **Use version control**
   ```bash
   git commit -m "feat: add feature"
   git commit -m "fix: fix bug"
   git commit -m "docs: update docs"
   ```

### Debugging

1. **Enable debug mode**
   ```env
   APP_DEBUG=true
   SHOW_ERRORS=true
   ```

2. **Check logs**
   ```bash
   tail -f logs/error.log
   tail -f logs/api.log
   ```

3. **Database queries**
   ```env
   QUERY_LOG=true
   ```

---

## 📞 Need Help?

### Resources

- **Documentation**: README.md
- **API Docs**: docs/api.md
- **Deployment**: DEPLOYMENT_GUIDE.md
- **Contributing**: CONTRIBUTING.md

### Support

- **Issues**: [GitHub Issues](https://github.com/yourusername/cms-bansos-desa/issues)
- **Email**: support@desabansos.id
- **Discord**: [Join Community](https://discord.gg/bansos-desa)

---

## ✅ Checklist Sebelum Production

- [ ] All features implemented
- [ ] All tests passing
- [ ] Documentation complete
- [ ] Security audit done
- [ ] Performance optimized
- [ ] SSL configured
- [ ] Backup system setup
- [ ] Monitoring configured
- [ ] Error logging setup
- [ ] User manual created
- [ ] Training materials ready

---

## 🎉 Selamat Memulai!

Anda sekarang memiliki:
- ✅ Database schema lengkap
- ✅ REST API yang powerful
- ✅ Installation wizard yang mudah
- ✅ Dokumentasi komprehensif
- ✅ Foundation yang solid

**Langkah selanjutnya:**
1. Jalankan installer
2. Explore API endpoints
3. Mulai develop web CMS
4. Build Android app
5. Deploy to production

**Happy Coding! 🚀**

---

**Last Updated:** December 15, 2025  
**Version:** 1.0.0  
**Status:** Ready for Development
