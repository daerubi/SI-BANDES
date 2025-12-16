# 🧙‍♂️ CMS BANSOS DESA - WIZARD INSTALLER

## ✨ Features

### Automatic Checking:
- ✅ **PHP Version** - Detects PHP version (requires 7.4+)
- ✅ **PHP Extensions** - Checks all required extensions (mysqli, gd, json, mbstring, openssl, curl, zip, fileinfo)
- ✅ **Folder Permissions** - Verifies write permissions for uploads, backups, logs, temp, config
- ✅ **PHP Settings** - Checks memory_limit, upload_max_filesize, post_max_size
- ✅ **GD Library** - Verifies JPEG and PNG support
- ✅ **Database Connection** - Tests MySQL connection
- ✅ **Auto Create Database** - Creates database if not exists
- ✅ **Auto Import Schema** - Imports MySQL schema automatically

### Installation Steps:
1. **Welcome** - Introduction and preparation checklist
2. **Requirements** - Automatic system requirements checking
3. **Database** - Database configuration and connection test
4. **Admin** - Create super admin account
5. **Desa** - Village information setup
6. **Settings** - System settings configuration
7. **Complete** - Installation success and next steps

## 🚀 Usage

### Option 1: Via Web Server
```
http://localhost/SI-BANDES/installer-wizard.php
```

### Option 2: Direct File
```
file:///d:/SI-BANDES/installer-wizard.php
```
(Note: Database functions require web server)

## 📋 Requirements Checked

### PHP Version
- Minimum: PHP 7.4.0
- Recommended: PHP 8.0+

### Required Extensions
- ✅ mysqli - MySQL database support
- ✅ gd - Image processing
- ✅ json - JSON support
- ✅ mbstring - Multibyte string
- ✅ openssl - Encryption
- ✅ curl - HTTP requests
- ✅ zip - Archive support
- ✅ fileinfo - File information

### Optional Extensions
- ⭕ exif - EXIF data support
- ⭕ mongodb - MongoDB driver

### Folder Permissions
- uploads/ - Must be writable (755)
- backups/ - Must be writable (755)
- logs/ - Must be writable (755)
- temp/ - Must be writable (755)
- config/ - Must be writable (755)

### PHP Settings
- memory_limit: 128M+ (recommended)
- upload_max_filesize: 10M+ (recommended)
- post_max_size: 10M+ (recommended)

## 🎨 Design Features

- **Glassmorphism UI** - Modern glass effect design
- **Smooth Animations** - AOS library animations
- **Responsive Layout** - Works on all devices
- **Progress Indicator** - Visual progress bar
- **Step Navigation** - 7-step wizard interface
- **Real-time Validation** - Form validation
- **Error Handling** - Clear error messages

## 🔧 Technical Details

### File Structure
```
installer-wizard.php          # Main installer file
steps/
  ├── welcome.php            # Step 1: Welcome
  ├── requirements.php       # Step 2: Requirements check
  ├── database.php           # Step 3: Database config
  ├── admin.php              # Step 4: Admin creation
  ├── desa.php               # Step 5: Village info
  ├── settings.php           # Step 6: System settings
  └── complete.php           # Step 7: Completion
```

### Functions
- `checkRequirements()` - Check all system requirements
- `testDatabaseConnection()` - Test MySQL connection
- `createDatabase()` - Create database if not exists
- `importSchema()` - Import SQL schema
- `createConfigFile()` - Generate config/database.php
- `finalizeInstallation()` - Complete installation

## 📝 Installation Process

### Step 1: Welcome
- Introduction
- Preparation checklist
- Important information

### Step 2: Requirements Check
- Automatic detection of:
  - PHP version
  - PHP extensions
  - Folder permissions
  - PHP settings
  - GD library capabilities
- Color-coded results:
  - 🟢 Green = OK
  - 🔴 Red = Failed (required)
  - 🟡 Yellow = Warning (optional)

### Step 3: Database Configuration
- Database host (default: localhost)
- Database port (default: 3306)
- Database name
- Database user
- Database password
- Table prefix (optional)
- Auto-create database option
- Auto-import schema option

### Step 4: Admin Account
- Full name
- Username (min 4 chars)
- WhatsApp number
- Email (optional)
- Password (min 8 chars)
- Password confirmation

### Step 5: Village Information
- Village code
- Village name
- Sub-district
- District/City
- Province
- Postal code
- Office address
- Phone
- Email
- Website

### Step 6: System Settings
**Security:**
- Minimum password length
- Maximum login attempts
- CAPTCHA enable/disable

**File Upload:**
- Maximum file size (MB)
- Image compression quality

**Notifications:**
- WhatsApp notifications
- Email notifications

### Step 7: Complete
- Success message
- Login credentials
- Security warning (delete installer)
- Links to dashboard and APK
- Next steps checklist

## 🔒 Security Features

1. **Session Management** - Secure session handling
2. **Password Hashing** - bcrypt password hashing
3. **SQL Injection Prevention** - PDO prepared statements
4. **XSS Prevention** - HTML entity encoding
5. **CSRF Protection** - Form token validation
6. **Input Validation** - Server-side validation
7. **Error Logging** - Errors logged to file

## ⚠️ Important Notes

1. **Delete Installer** - After installation, delete the installer folder for security
2. **Database Backup** - Backup database before installation
3. **File Permissions** - Ensure proper folder permissions
4. **PHP Version** - Use PHP 7.4 or higher
5. **Web Server** - Requires Apache/Nginx with mod_rewrite

## 🐛 Troubleshooting

### Requirements Not Met
- Install missing PHP extensions
- Increase PHP memory_limit
- Fix folder permissions (chmod 755)

### Database Connection Failed
- Check database credentials
- Ensure MySQL is running
- Verify database exists
- Check firewall settings

### Schema Import Failed
- Check database/schema_mysql.sql exists
- Verify database user has CREATE TABLE permission
- Check for syntax errors in SQL

### Permission Denied
- Run: `chmod -R 755 uploads backups logs temp config`
- Or use File Manager to set permissions

## 📞 Support

- **Documentation**: README.md
- **Quick Start**: QUICK_START.md
- **Deployment**: DEPLOYMENT_GUIDE.md
- **Email**: support@desabansos.id

---

**Version:** 1.0.0  
**Last Updated:** December 15, 2025  
**Status:** Production Ready
