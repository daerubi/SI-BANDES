# SiBansos Desa Plus - Android APK Build Guide

## 📱 Fitur-Fitur Baru yang Diimplementasikan

### 1. ✅ API Key Authentication

- **Lokasi**: `api/auth.php`
- **Database**: `database_api_keys.sql`
- Setiap device mendapat API key unik
- API key disimpan secara aman di Android SharedPreferences
- Validasi otomatis untuk setiap request

### 2. ✅ OCR pada Upload KTP

- **Library**: Tesseract.js (sudah ada di layout_header.php)
- **Fungsi**: `OCRHelper.extractNIKFromKTP()`
- Otomatis extract NIK 16 digit dari foto KTP
- Fallback manual input jika OCR gagal

### 3. ✅ GPS Tagging pada Foto Upload

- **Plugin**: LocationEnforcer (MainActivity.java)
- **Fungsi**: `LocationManager.enforceLocationForUpload()`
- Wajib aktifkan GPS sebelum upload foto
- Koordinat GPS otomatis tertanam di metadata foto
- Akurasi lokasi dicatat

### 4. ✅ Location Must Active

- **Plugin**: LocationEnforcer
- Cek otomatis GPS enabled
- Blokir upload jika GPS mati
- Notifikasi user untuk aktifkan GPS

### 5. ✅ Credential Storage (Username & Password)

- **Plugin**: CredentialStoragePlugin (MainActivity.java)
- **Storage**: Android SharedPreferences (aman, tidak bisa diakses app lain)
- Auto-login saat buka aplikasi
- Auto-fill form login
- Fungsi clear untuk logout

### 6. ✅ APK Signing (Tanda Tangan Digital)

- **Keystore**: `sibandes-release.keystore`
- **Alias**: sibandes
- **Password**: sibandes2026
- **Validity**: 10000 hari (~27 tahun)
- APK sudah di-sign, siap install

## 🔧 Cara Build APK

### Persiapan

1. Pastikan Android Studio terinstall
2. Pastikan Java JDK terinstall
3. Pastikan Node.js terinstall

### Build Command

```bash
# Jalankan script build
build-apk-enhanced.bat
```

Script akan otomatis:

1. Clean previous builds
2. Sync Capacitor
3. Copy web assets
4. Build signed release APK
5. Verify signature
6. Copy ke folder downloads

### Output

- **File**: `downloads/sibandes-plus-v1.0.apk`
- **Size**: ~15-20 MB
- **Signed**: ✅ Yes
- **Ready**: ✅ Install

## 📦 Instalasi APK

### Di Android Device

1. **Enable Unknown Sources**:
   - Settings → Security → Unknown Sources → ON
   - Atau Settings → Apps → Special Access → Install Unknown Apps

2. **Transfer APK**:
   - Via USB
   - Via WhatsApp/Email
   - Via Google Drive

3. **Install**:
   - Tap file APK
   - Klik "Install"
   - Jika ada warning Google Play Protect, klik "Install Anyway"

### Google Play Protect Warning

APK ini **self-signed** (bukan dari Google Play Store), jadi akan muncul warning:

- ⚠️ "App not verified by Google Play Protect"
- **Solusi**: Klik "Install Anyway" atau "More Details" → "Install Anyway"
- **Aman**: APK sudah di-sign dengan keystore resmi

## 🔐 Security Features

### 1. APK Signing

- Menggunakan keystore resmi
- SHA-256 certificate
- Tidak bisa di-modify tanpa keystore

### 2. API Authentication

- Setiap request butuh API key
- API key unique per device
- Auto-expire jika tidak digunakan

### 3. Secure Storage

- Credentials di SharedPreferences (encrypted by Android)
- Tidak bisa diakses app lain
- Clear saat uninstall

## 📊 Database Setup

Jalankan SQL berikut di phpMyAdmin:

```sql
-- 1. API Keys Table
SOURCE database_api_keys.sql;

-- 2. Usulan Desil Table (jika belum)
SOURCE database_usulan_desil.sql;
```

## 🧪 Testing

### Test API Authentication

```bash
# Login test
curl -X POST http://ajarisi.rf.gd/api/auth.php?endpoint=login \
  -H "Content-Type: application/json" \
  -d '{"username":"test","password":"test123","device_id":"test-device"}'
```

### Test Credential Storage

1. Login di app
2. Close app
3. Buka lagi → otomatis login

### Test GPS Enforcement

1. Matikan GPS
2. Coba upload foto
3. Harus muncul peringatan

### Test OCR

1. Upload foto KTP
2. NIK otomatis terdeteksi
3. Cek console log untuk hasil OCR

## 🚀 Deployment ke Production

### Update Server URL

Edit `capacitor.config.json`:

```json
{
  "server": {
    "url": "https://your-production-domain.com/"
  }
}
```

### Rebuild APK

```bash
build-apk-enhanced.bat
```

## 📝 Catatan Penting

### Permissions yang Dibutuhkan

- ✅ INTERNET
- ✅ ACCESS_FINE_LOCATION
- ✅ ACCESS_COARSE_LOCATION
- ✅ CAMERA
- ✅ READ_EXTERNAL_STORAGE
- ✅ WRITE_EXTERNAL_STORAGE

### Minimum Requirements

- Android 5.0 (API 21) atau lebih tinggi
- GPS/Location services
- Camera
- Internet connection

### Known Issues

1. **Google Play Protect Warning**: Normal untuk self-signed APK
2. **Location Permission**: User harus manual approve
3. **OCR Accuracy**: Tergantung kualitas foto KTP

## 🔄 Update APK

Untuk update versi baru:

1. Edit `android/app/build.gradle`:

   ```gradle
   versionCode 2  // increment
   versionName "1.1"  // update
   ```

2. Rebuild APK
3. Uninstall versi lama
4. Install versi baru

## 📞 Support

Jika ada masalah:

1. Check Android Studio Logcat
2. Check browser console (F12)
3. Check server error logs
4. Contact developer

---

**Build Date**: 2026-01-12
**Version**: 1.0
**Package**: com.sibandes.plus
**Signed**: ✅ Yes
