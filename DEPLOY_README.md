# 🚀 SI-BANDES v1.0 - DEPLOYMENT PACKAGE

## 📦 Package Contents

This release package contains the complete SI-BANDES application ready for deployment.

### What's Included

- ✅ Full source code
- ✅ Database installer wizard
- ✅ Complete documentation
- ✅ Example configuration files
- ✅ All dependencies (vendor folder)

### What's NOT Included (for security)

- ❌ Actual database credentials (use .env.example as template)
- ❌ User uploads (empty folder provided)
- ❌ Database backups (empty folder provided)
- ❌ Log files (empty folder provided)

---

## 🔧 Quick Deployment Guide

### Option 1: Shared Hosting (cPanel/Plesk)

1. **Upload Files**
   - Extract `SI-BANDES-v1.0-RELEASE.zip`
   - Upload all files to `public_html` or `www` folder via FTP/File Manager

2. **Create Database**
   - Create MySQL database via cPanel
   - Note: database name, username, password

3. **Run Installer**
   - Visit: `http://yourdomain.com/installer-wizard.php`
   - Follow the wizard steps
   - Enter database credentials
   - Create admin account

4. **Secure Installation**
   - Delete or rename `installer-wizard.php` after installation
   - Set folder permissions:
     - Folders: 755
     - Files: 644
     - `uploads/`, `backups/`, `logs/`: 777

### Option 2: VPS/Dedicated Server

1. **Upload & Extract**

   ```bash
   cd /var/www/html
   unzip SI-BANDES-v1.0-RELEASE.zip
   ```

2. **Set Permissions**

   ```bash
   chown -R www-data:www-data /var/www/html/si-bandes
   chmod -R 755 /var/www/html/si-bandes
   chmod -R 777 /var/www/html/si-bandes/uploads
   chmod -R 777 /var/www/html/si-bandes/backups
   chmod -R 777 /var/www/html/si-bandes/logs
   ```

3. **Configure Database**

   ```bash
   cp config/database.example.php config/database.php
   nano config/database.php
   ```

4. **Run Installer**
   Visit: `http://your-server-ip/installer-wizard.php`

### Option 3: Local Development (XAMPP/WAMP)

1. **Extract to htdocs**
   - Extract to: `C:\xampp\htdocs\si-bandes\`

2. **Start Services**
   - Start Apache & MySQL from XAMPP Control Panel

3. **Run Installer**
   - Visit: `http://localhost/si-bandes/installer-wizard.php`

---

## 🔐 Post-Installation Security

After successful installation:

1. ✅ Delete `installer-wizard.php`
2. ✅ Change default admin password
3. ✅ Enable HTTPS (SSL Certificate)
4. ✅ Set up regular backups
5. ✅ Configure WhatsApp API token in Settings

---

## 📋 System Requirements

### Minimum

- PHP 7.4+
- MySQL 5.7+ or MariaDB 10.3+
- 50 MB disk space
- Apache/Nginx with mod_rewrite

### Recommended

- PHP 8.0+
- MySQL 8.0+ or MariaDB 10.6+
- 100 MB disk space
- SSL Certificate (HTTPS)

### Required PHP Extensions

- PDO
- mbstring
- curl
- zip
- fileinfo
- gd (for CAPTCHA)

---

## 📚 Documentation

- `README.md` - Overview and features
- `INSTALLATION_CHECKLIST.md` - Detailed installation steps
- `DEPLOYMENT_GUIDE.md` - Server deployment guide
- `QUICK_START.md` - Quick start tutorial
- `PROJECT_STRUCTURE.md` - Code structure reference
- `CHANGELOG.md` - Version history

---

## 🆘 Troubleshooting

### Common Issues

**1. "Database Connection Failed"**

- Check database credentials in `config/database.php`
- Ensure MySQL service is running
- Verify database user has proper permissions

**2. "Permission Denied" errors**

- Set folder permissions: 755 for folders, 644 for files
- Set 777 for: uploads/, backups/, logs/

**3. "404 Not Found" on pages**

- Enable mod_rewrite in Apache
- Check .htaccess file exists

**4. CAPTCHA not showing**

- Ensure GD extension is enabled
- Check PHP error logs

---

## 📞 Support

- GitHub Issues: <https://github.com/daerubi/si-bandes/issues>
- Documentation: See included MD files

---

## 📄 License

MIT License - See LICENSE file

---

**Version**: 1.0  
**Release Date**: December 16, 2025  
**Package**: Production Release  

🎉 Thank you for using SI-BANDES!
