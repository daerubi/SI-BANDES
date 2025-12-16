# 📦 Manual ZIP Creation Guide

Since the automatic ZIP creation isn't working, here's how to create it manually:

## Method 1: Using Windows Explorer (Easiest)

1. **Open File Explorer**
   - Press `Windows + E`

2. **Navigate to**
   - `d:\SI-BANDES`

3. **Select All Important Folders and Files**
   - Hold `Ctrl` and click on these folders:
     - `api`
     - `backups`
     - `cli`
     - `config`
     - `database`
     - `docs`
     - `documentation`
     - `install`
     - `logs`
     - `tools`
     - `uploads`
     - `vendor`
     - `web`

   - Also select these files:
     - All `.md` files (README.md, INSTALASI_HOSTING_GRATIS.md, etc.)
     - `index.php`
     - `index.html`
     - `installer-wizard.php`
     - `composer.json`
     - `package.json`
     - `.env.example`
     - `.gitignore`

4. **Create ZIP**
   - Right-click on the selected items
   - Choose **"Send to"** → **"Compressed (zipped) folder"**
   - Name it: `SI-BANDES-PRODUCTION`

5. **Done!**
   - The ZIP file will be created in `d:\SI-BANDES\`
   - Move it to your Desktop if needed

---

## Method 2: Using 7-Zip (If Installed)

1. Open File Explorer → `d:\SI-BANDES`
2. Right-click in the folder
3. Choose **"7-Zip"** → **"Add to archive..."**
4. Settings:
   - Archive name: `SI-BANDES-PRODUCTION.zip`
   - Archive format: `zip`
   - Compression level: `Normal`
5. Click **OK**

---

## Method 3: Using Command Line

Open PowerShell in `d:\SI-BANDES` and run:

```powershell
Compress-Archive -Path * -DestinationPath SI-BANDES-PRODUCTION.zip -Force
```

---

## What to EXCLUDE (Don't include these)

- ❌ `.git` folder (if visible)
- ❌ `.env` file (sensitive)
- ❌ `config\database.php` (sensitive)
- ❌ `composer.phar` (too large)
- ❌ Any existing `.zip` files
- ❌ `node_modules` (if exists)

---

## What to INCLUDE (Must have)

- ✅ All folders: api, web, vendor, install, etc.
- ✅ All .md documentation files
- ✅ index.php and installer-wizard.php
- ✅ .env.example (template)
- ✅ composer.json

---

## Verify Your ZIP

After creating, check:

- File size should be around 10-30 MB
- Extract to test - should have all folders
- Should contain installer-wizard.php

---

## Alternative: Download from GitHub

If creating ZIP is difficult, you can also:

1. Go to: <https://github.com/daerubi/si-bandes>
2. Click the green **"Code"** button
3. Click **"Download ZIP"**
4. GitHub will create a ZIP for you!

---

**Need Help?**

- Try Method 1 (Windows Explorer) - it's the easiest!
- Or download directly from GitHub
