# 🚀 Quick Start: Deploy to Free Hosting in 10 Minutes

## For ByetHost / InfinityFree / 000WebHost

### Step 1: Sign Up (2 minutes)

1. Go to: <https://byethost.com> or <https://infinityfree.net>
2. Click "Sign Up Free"
3. Choose subdomain: `yourname.byethost7.com`
4. Verify email

### Step 2: Create Database (3 minutes)

1. Login to cPanel
2. Go to **MySQL Databases**
3. Create database: `sibandes`
4. Create user: `sibandes_user` + password
5. Add user to database (ALL PRIVILEGES)
6. **SAVE** these details:

   ```
   Host: localhost
   Database: b7_xxxxx_sibandes
   User: b7_xxxxx_sibandes_user
   Password: [your password]
   ```

### Step 3: Upload Files (3 minutes)

1. Open **File Manager** in cPanel
2. Go to `htdocs` or `public_html`
3. Click **Upload**
4. Upload `SI-BANDES-v1.0-PRODUCTION.zip`
5. Right-click ZIP → **Extract**
6. Move all files to root (if needed)

### Step 4: Run Installer (2 minutes)

1. Visit: `http://yourname.byethost7.com/installer-wizard.php`
2. Click **Next** through system check
3. Enter database details (from Step 2)
4. Create admin account:
   - Username: `admin`
   - Password: [strong password]
   - Email: <your@email.com>
5. Click **Install**
6. Wait for completion

### Step 5: Secure & Test (1 minute)

1. Delete `installer-wizard.php` via File Manager
2. Login: `http://yourname.byethost7.com/`
3. Test features
4. Done! ✅

---

## 🎯 Important Notes

### Free Hosting Limitations

- ⚠️ Bandwidth: 5-10GB/month
- ⚠️ Storage: 1-5GB
- ⚠️ May have ads
- ⚠️ Not for high-traffic production

### Best For

- ✅ Testing & Demo
- ✅ Learning & Development
- ✅ Portfolio showcase
- ✅ Small village pilot projects

### For Production

- Use paid hosting (Niagahoster, Hostinger, etc.)
- Better uptime & support
- No ads
- More resources

---

## 🆘 Quick Troubleshooting

**Database connection failed?**
→ Check database name, user, password (case-sensitive!)

**500 Error?**
→ Check folder permissions: uploads/ = 777

**404 on pages?**
→ Ensure .htaccess exists in root

**Can't upload files?**
→ Set uploads/ folder to 777 permission

---

## 📞 Need Help?

- Full Guide: See `INSTALASI_HOSTING_GRATIS.md`
- GitHub Issues: <https://github.com/daerubi/si-bandes/issues>

---

**Total Time**: ~10 minutes  
**Difficulty**: Easy ⭐⭐☆☆☆
