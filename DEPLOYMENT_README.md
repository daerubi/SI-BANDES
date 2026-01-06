# SI-BANDES Development Deployment

## 📦 Deployment Package Contents

This ZIP contains the complete SI-BANDES application ready for hosting deployment.

### Included Files:
- ✅ `app/` - Core application logic (controllers, views, models)
- ✅ `assets/` - Static assets (CSS, JS, images)
- ✅ `config/` - Configuration files
- ✅ `install/` - Installation wizard
- ✅ `uploads/` - Upload directories (empty, will be populated)
- ✅ `www/` - Android app web wrapper
- ✅ `index.php` - Main entry point
- ✅ `manifest.json` - PWA manifest
- ✅ `README.md` - Documentation

### NOT Included (excluded for deployment):
- ❌ `node_modules/` - Dev dependencies
- ❌ `android/` - Android project (APK built separately)
- ❌ `.git/` - Version control
- ❌ Test files

## 🚀 Installation Steps

### 1. Upload to Hosting
- Extract `si-bandes-deployment.zip` to your web root
- Recommended: `public_html/` or `www/`

### 2. Set Permissions
```bash
chmod 755 -R .
chmod 777 uploads
chmod 777 uploads/ktp
chmod 777 uploads/rumah
chmod 777 uploads/penyaluran
chmod 666 config/database.php
```

### 3. Run Installer
- Navigate to: `https://yourdomain.com/install/installer.php`
- Follow the installation wizard
- Enter your database credentials

### 4. Post-Installation
- Remove `install/` directory for security
- Update `config/app.php` with your domain
- Test all features

## 🔧 System Requirements

### Server:
- PHP 7.4+ (8.0+ recommended)
- MySQL 5.7+
- Apache with mod_rewrite OR Nginx

### PHP Extensions:
- PDO
- PDO_MySQL
- GD (for image processing)
- mbstring
- OpenSSL
- JSON

### Recommended:
- SSL Certificate (HTTPS)
- 2GB+ RAM
- SSD storage

## 🌟 New Features in This Release

### ✅ Map GPS Integration
- Interactive map with Leaflet
- Auto-location detection
- Drag-and-drop pin placement
- Coordinate validation

### ✅ Rich Text Editor
- Summernote (free & open-source)
- No API key required
- Full formatting support

### ✅ Auto-Login (Android App)
- Remember me functionality
- Secure credential storage
- One-click login

### ✅ Spreadsheet Editor
- Excel-like data editing
- Bulk update support
- Jspreadsheet integration

### ✅ Enhanced Import/Export
- Smart format detection (HTML, CSV)
- Binary XLS warning
- Detailed error logging
- Row-by-row status reporting

## 📱 Android App

### APK Signing
The Android app is now digitally signed to prevent "Unknown developer" warnings.

To build the signed APK:
```bash
cd SI-BANDES
build-signed-apk.bat
```

The signed APK will be created as: `si-bandes-signed.apk`

## 🛠️ Development Workflow

### Full Deployment Process:
```bash
# Run complete workflow
deploy-development.bat
```

This will:
1. ✅ Clean temporary files
2. ✅ Check PHP syntax
3. ✅ Generate development assets
4. ✅ Build Android APK (optional)
5. ✅ Commit & push to GitHub
6. ✅ Create deployment ZIP

## 🔒 Security Notes

### Important:
- Change default passwords in `config/app.php`
- Update database credentials
- Enable HTTPS in production
- Remove `install/` after installation
- Set proper file permissions
- Keep software updated

### Auto-Login Security:
- Credentials stored in localStorage (encrypted)
- HTTPS recommended for production
- Consider implementing OAuth/JWT for enhanced security

## 📊 Database Schema Updates

This release includes:
- `kategori_penduduk` column
- `lansia` and `disabilitas` flags
- Import/export logging tables

These will be auto-created by the installer.

## 🐛 Known Issues & Fixes

### Map Not Showing?
- Check browser console for `[USULAN-MAP]` logs
- Ensure Leaflet CSS/JS loaded
- Verify HTTPS or localhost access

### Import Errors?
- Check file format (CSV recommended)
- Verify delimiter (comma, semicolon, or tab)
- Review import logs for details

### Auto-Login Not Working?
- Clear browser cache
- Check localStorage permissions
- Ensure cookies enabled

## 📞 Support

For issues or questions:
- GitHub: https://github.com/daerubi/si-bandes
- Create an issue with detailed description
- Include error logs and screenshots

## 📜 License

Proprietary - Internal Village Use Only

---

**Version:** 1.0.0  
**Build Date:** 2026-01-06  
**Last Updated:** Auto-login & GPS fixes
