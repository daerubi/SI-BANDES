# 🚀 Panduan Deployment CMS Bansos Desa

Panduan lengkap untuk deployment sistem CMS Bansos Desa ke production server.

---

## 📋 Daftar Isi

- [Persiapan](#persiapan)
- [Deployment ke Shared Hosting](#deployment-ke-shared-hosting)
- [Deployment ke VPS](#deployment-ke-vps)
- [Deployment ke Cloud](#deployment-ke-cloud)
- [SSL Configuration](#ssl-configuration)
- [Performance Optimization](#performance-optimization)
- [Monitoring](#monitoring)
- [Backup Strategy](#backup-strategy)

---

## 🔧 Persiapan

### Requirements Minimum

- **CPU**: 2 cores
- **RAM**: 2GB (4GB recommended)
- **Storage**: 20GB SSD
- **Bandwidth**: 100GB/month
- **PHP**: 7.4+
- **MySQL**: 5.7+
- **Apache/Nginx**: Latest stable

### Checklist Pre-Deployment

- [ ] Domain sudah terdaftar dan DNS configured
- [ ] SSL certificate ready (Let's Encrypt recommended)
- [ ] Database credentials prepared
- [ ] SMTP/Email service configured
- [ ] WhatsApp API credentials ready
- [ ] Cloud storage accounts created
- [ ] Backup strategy planned

---

## 🌐 Deployment ke Shared Hosting

### 1. Upload Files

**Via FTP/SFTP:**
```bash
# Connect via FileZilla or similar
Host: ftp.yourdomain.com
Username: your_username
Password: your_password
Port: 21 (FTP) or 22 (SFTP)

# Upload semua files ke public_html atau www
```

**Via cPanel File Manager:**
1. Login ke cPanel
2. File Manager > public_html
3. Upload > Select cms-bansos-desa.zip
4. Extract

### 2. Create Database

**Via cPanel:**
1. MySQL Databases
2. Create New Database: `bansos_desa`
3. Create New User
4. Add User to Database (All Privileges)
5. Note: database name, username, password

### 3. Import Database

**Via phpMyAdmin:**
1. Select database `bansos_desa`
2. Import
3. Choose file: `database/schema_mysql.sql`
4. Click Go

### 4. Configure Application

**Edit config/database.php:**
```php
<?php
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'your_database_name');
define('DB_USER', 'your_database_user');
define('DB_PASS', 'your_database_password');
```

### 5. Set Permissions

**Via cPanel File Manager:**
```
uploads/    -> 755
backups/    -> 755
logs/       -> 755
temp/       -> 755
config/     -> 644
```

### 6. Run Installer

```
https://yourdomain.com/install/
```

Follow wizard steps.

### 7. Remove Installer

**After installation complete:**
```bash
# Via File Manager, delete:
/install/
```

---

## 🖥️ Deployment ke VPS

### Option 1: Manual Installation

#### 1. Connect to VPS

```bash
ssh root@your-server-ip
```

#### 2. Update System

```bash
# Ubuntu/Debian
apt update && apt upgrade -y

# CentOS/RHEL
yum update -y
```

#### 3. Install LAMP Stack

```bash
# Ubuntu/Debian
apt install apache2 mysql-server php7.4 php7.4-mysql php7.4-gd php7.4-mbstring php7.4-xml php7.4-curl php7.4-zip -y

# CentOS/RHEL
yum install httpd mariadb-server php php-mysql php-gd php-mbstring php-xml php-curl php-zip -y
```

#### 4. Configure Apache

```bash
# Enable mod_rewrite
a2enmod rewrite

# Create virtual host
nano /etc/apache2/sites-available/bansos-desa.conf
```

**Virtual Host Configuration:**
```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    ServerAlias www.yourdomain.com
    DocumentRoot /var/www/cms-bansos-desa/public
    
    <Directory /var/www/cms-bansos-desa/public>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/bansos-desa_error.log
    CustomLog ${APACHE_LOG_DIR}/bansos-desa_access.log combined
</VirtualHost>
```

```bash
# Enable site
a2ensite bansos-desa.conf

# Restart Apache
systemctl restart apache2
```

#### 5. Setup MySQL

```bash
# Secure installation
mysql_secure_installation

# Create database
mysql -u root -p
```

```sql
CREATE DATABASE bansos_desa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'bansos_user'@'localhost' IDENTIFIED BY 'strong_password';
GRANT ALL PRIVILEGES ON bansos_desa.* TO 'bansos_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

#### 6. Clone Repository

```bash
cd /var/www
git clone https://github.com/yourusername/cms-bansos-desa.git
cd cms-bansos-desa
```

#### 7. Install Dependencies

```bash
# Composer
curl -sS https://getcomposer.org/installer | php
mv composer.phar /usr/local/bin/composer
composer install --no-dev --optimize-autoloader

# Node.js & NPM
curl -fsSL https://deb.nodesource.com/setup_18.x | bash -
apt install -y nodejs
npm install
npm run build
```

#### 8. Set Permissions

```bash
chown -R www-data:www-data /var/www/cms-bansos-desa
chmod -R 755 /var/www/cms-bansos-desa
chmod -R 775 /var/www/cms-bansos-desa/uploads
chmod -R 775 /var/www/cms-bansos-desa/backups
chmod -R 775 /var/www/cms-bansos-desa/logs
chmod -R 775 /var/www/cms-bansos-desa/temp
```

#### 9. Configure Environment

```bash
cp .env.example .env
nano .env
```

Edit database credentials and other settings.

#### 10. Import Database

```bash
mysql -u bansos_user -p bansos_desa < database/schema_mysql.sql
```

#### 11. Setup Cron Jobs

```bash
crontab -e
```

Add:
```cron
# Backup database daily at 2 AM
0 2 * * * /usr/bin/php /var/www/cms-bansos-desa/cli/backup.php

# Clean temp files daily at 3 AM
0 3 * * * find /var/www/cms-bansos-desa/temp -type f -mtime +1 -delete

# Process offline queue every 5 minutes
*/5 * * * * /usr/bin/php /var/www/cms-bansos-desa/cli/queue.php

# Sync cloud storage every hour
0 * * * * /usr/bin/php /var/www/cms-bansos-desa/cli/cloud-sync.php
```

### Option 2: Automated Deployment Script

```bash
# Download deployment script
wget https://raw.githubusercontent.com/yourusername/cms-bansos-desa/main/deploy.sh

# Make executable
chmod +x deploy.sh

# Run
./deploy.sh
```

---

## ☁️ Deployment ke Cloud

### AWS EC2

#### 1. Launch EC2 Instance

- AMI: Ubuntu Server 22.04 LTS
- Instance Type: t2.medium (2 vCPU, 4GB RAM)
- Storage: 20GB SSD
- Security Group: Allow HTTP (80), HTTPS (443), SSH (22)

#### 2. Connect & Install

```bash
ssh -i your-key.pem ubuntu@ec2-ip-address
sudo su
```

Follow VPS manual installation steps above.

#### 3. Configure RDS (Optional)

For managed database:
- Create RDS MySQL instance
- Update .env with RDS endpoint

### Google Cloud Platform

#### 1. Create Compute Engine Instance

```bash
gcloud compute instances create bansos-desa \
    --image-family=ubuntu-2204-lts \
    --image-project=ubuntu-os-cloud \
    --machine-type=e2-medium \
    --boot-disk-size=20GB
```

#### 2. SSH & Install

```bash
gcloud compute ssh bansos-desa
```

Follow VPS installation steps.

### DigitalOcean

#### 1. Create Droplet

- Distribution: Ubuntu 22.04
- Plan: Basic ($12/month - 2GB RAM)
- Datacenter: Closest to your users

#### 2. One-Click Apps (Optional)

Choose "LAMP on Ubuntu" for pre-configured stack.

#### 3. Deploy

SSH and follow VPS installation steps.

---

## 🔒 SSL Configuration

### Let's Encrypt (Free)

#### Install Certbot

```bash
# Ubuntu/Debian
apt install certbot python3-certbot-apache -y

# CentOS/RHEL
yum install certbot python3-certbot-apache -y
```

#### Obtain Certificate

```bash
certbot --apache -d yourdomain.com -d www.yourdomain.com
```

#### Auto-Renewal

```bash
# Test renewal
certbot renew --dry-run

# Cron job (already added by certbot)
0 0,12 * * * certbot renew --quiet
```

### Custom SSL Certificate

```apache
<VirtualHost *:443>
    ServerName yourdomain.com
    DocumentRoot /var/www/cms-bansos-desa/public
    
    SSLEngine on
    SSLCertificateFile /path/to/certificate.crt
    SSLCertificateKeyFile /path/to/private.key
    SSLCertificateChainFile /path/to/ca_bundle.crt
    
    # ... rest of config
</VirtualHost>
```

---

## ⚡ Performance Optimization

### 1. Enable OPcache

```bash
nano /etc/php/7.4/apache2/php.ini
```

```ini
[opcache]
opcache.enable=1
opcache.memory_consumption=128
opcache.interned_strings_buffer=8
opcache.max_accelerated_files=10000
opcache.revalidate_freq=2
opcache.fast_shutdown=1
```

### 2. Enable Gzip Compression

```apache
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css text/javascript application/javascript application/json
</IfModule>
```

### 3. Browser Caching

```apache
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpg "access plus 1 year"
    ExpiresByType image/jpeg "access plus 1 year"
    ExpiresByType image/gif "access plus 1 year"
    ExpiresByType image/png "access plus 1 year"
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
</IfModule>
```

### 4. MySQL Optimization

```bash
nano /etc/mysql/mysql.conf.d/mysqld.cnf
```

```ini
[mysqld]
innodb_buffer_pool_size = 1G
innodb_log_file_size = 256M
max_connections = 200
query_cache_size = 64M
query_cache_limit = 2M
```

### 5. Redis Caching (Optional)

```bash
# Install Redis
apt install redis-server -y

# Configure
nano /etc/redis/redis.conf
```

Update .env:
```env
REDIS_ENABLED=true
REDIS_HOST=localhost
REDIS_PORT=6379
```

---

## 📊 Monitoring

### 1. Server Monitoring

**Install Netdata:**
```bash
bash <(curl -Ss https://my-netdata.io/kickstart.sh)
```

Access: `http://your-server-ip:19999`

### 2. Application Monitoring

**Error Logs:**
```bash
tail -f /var/www/cms-bansos-desa/logs/error.log
```

**Apache Logs:**
```bash
tail -f /var/log/apache2/bansos-desa_error.log
```

**MySQL Slow Queries:**
```bash
nano /etc/mysql/mysql.conf.d/mysqld.cnf
```

```ini
slow_query_log = 1
slow_query_log_file = /var/log/mysql/slow-query.log
long_query_time = 2
```

### 3. Uptime Monitoring

Use services like:
- UptimeRobot (free)
- Pingdom
- StatusCake

---

## 💾 Backup Strategy

### 1. Automated Database Backup

**Script:** `cli/backup.php`

```bash
# Daily backup
0 2 * * * /usr/bin/php /var/www/cms-bansos-desa/cli/backup.php
```

### 2. File Backup

```bash
# Weekly full backup
0 3 * * 0 tar -czf /backups/full_$(date +\%Y\%m\%d).tar.gz /var/www/cms-bansos-desa

# Keep only last 4 weeks
find /backups -name "full_*.tar.gz" -mtime +28 -delete
```

### 3. Cloud Backup

**AWS S3:**
```bash
# Install AWS CLI
apt install awscli -y

# Configure
aws configure

# Sync backups
aws s3 sync /var/www/cms-bansos-desa/backups s3://your-bucket/backups/
```

**Google Drive:**
Use rclone for automated sync.

---

## 🔄 Update Procedure

### 1. Backup Current Version

```bash
# Database
mysqldump -u bansos_user -p bansos_desa > backup_$(date +%Y%m%d).sql

# Files
tar -czf backup_files_$(date +%Y%m%d).tar.gz /var/www/cms-bansos-desa
```

### 2. Pull Updates

```bash
cd /var/www/cms-bansos-desa
git pull origin main
```

### 3. Update Dependencies

```bash
composer update
npm update
npm run build
```

### 4. Run Migrations

```bash
php cli/migrate.php
```

### 5. Clear Cache

```bash
php cli/cache-clear.php
```

### 6. Restart Services

```bash
systemctl restart apache2
systemctl restart mysql
```

---

## 🐛 Troubleshooting

### Permission Issues

```bash
chown -R www-data:www-data /var/www/cms-bansos-desa
find /var/www/cms-bansos-desa -type d -exec chmod 755 {} \;
find /var/www/cms-bansos-desa -type f -exec chmod 644 {} \;
chmod -R 775 uploads backups logs temp
```

### 500 Internal Server Error

```bash
# Check Apache error log
tail -f /var/log/apache2/error.log

# Check PHP error log
tail -f /var/www/cms-bansos-desa/logs/error.log

# Enable display_errors temporarily
nano /etc/php/7.4/apache2/php.ini
display_errors = On
```

### Database Connection Failed

```bash
# Test connection
mysql -u bansos_user -p bansos_desa

# Check MySQL status
systemctl status mysql

# Restart MySQL
systemctl restart mysql
```

---

## 📞 Support

Jika mengalami masalah saat deployment:

- **Documentation**: [docs.desabansos.id](https://docs.desabansos.id)
- **Issues**: [GitHub Issues](https://github.com/yourusername/cms-bansos-desa/issues)
- **Email**: support@desabansos.id

---

**Last Updated:** December 2025  
**Version:** 1.0.0
