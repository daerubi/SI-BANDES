# DEPLOYMENT GUIDE (GitHub & Production)

## 1. Local Development (ZIP)

You have created a ZIP file: `si-bandes-v1.0-release.zip`.

- This file contains the full source code (excluding `.git` history and local configuration secrets).
- You can send this ZIP to other developers or upload it to a server.
- **Extract it** and run `http://localhost/SI-BANDES` to start.
- **IMPORTANT**: Rename `config/database.example.php` to `config/database.php` and configure your database settings.

## 2. Pushing to GitHub

We have initialized a local Git repository for you. To upload this code to GitHub, follow these steps:

### Step A: Create a Repository on GitHub

1. Go to [GitHub.com](https://github.com) and log in.
2. Click the **+** icon (top right) -> **New repository**.
3. Name it (e.g., `si-bandes`).
4. **Do NOT** check "Initialize with README", ".gitignore", or "License" (we already have them).
5. Click **Create repository**.

### Step B: Push Your Code

Run the following commands in your terminal (PowerShell or CMD) inside the `d:\SI-BANDES` folder:

```bash
# 1. Link your local code to the new GitHub repository
# Remote URL for user 'daerubi'
git remote add origin https://github.com/daerubi/si-bandes.git

# 2. Rename the branch to 'main' (standard practice)
git branch -M main

# 3. Push the code
git push -u origin main
```

If it asks for a password, use your GitHub **Personal Access Token** (not your login password).

## 3. Server Deployment (Production)

1. Upload the files (or `git clone`) to your web server (e.g., `public_html`).
2. Create a MySQL database on your hosting.
3. Import the database structure (if you have an SQL dump file).
4. Copy `config/database.example.php` to `config/database.php`.
5. Edit `config/database.php` with your **live database credentials**.
