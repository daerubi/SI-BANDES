---
description: Clean, build, zip APK, and update GitHub
---

1. Clean the project (remove node_modules and build artifacts)
   // turbo

   ```powershell
   Remove-Item -Recurse -Force -LiteralPath "d:\SI-BANDES\node_modules"
   Remove-Item -Recurse -Force -LiteralPath "d:\SI-BANDES\release" -ErrorAction SilentlyContinue
   ```

2. Install npm dependencies
   // turbo

   ```bash
   npm install
   ```

3. Ensure Capacitor CLI and Android platform are installed
   // turbo

   ```bash
   npm install @capacitor/cli @capacitor/android --save-dev
   npx cap add android || echo "Android platform already added"
   npx cap sync android
   ```

4. Build the web assets for mobile
   // turbo

   ```bash
   npm run build:mobile
   ```

5. Build the Android APK (release)
   // turbo

   ```bash
   npm run build:android
   ```

6. Create a ZIP archive of the release folder including the generated APK
   // turbo

   ```powershell
   Compress-Archive -Path "d:\SI-BANDES\release\*" -DestinationPath "d:\SI-BANDES\release\si-bandes-release.zip" -Force
   ```

7. Commit the ZIP to Git and push to GitHub
   // turbo

   ```bash
   git add release/si-bandes-release.zip
   git commit -m "Add release ZIP with si-bandes.apk"
   git push origin main
   ```
