$SourcePath = $PSScriptRoot
$TempPath = Join-Path $PSScriptRoot "temp_deploy_build"
$ZipPath = Join-Path $PSScriptRoot "SI-BANDES-WebHosting.zip"

Write-Host "Cleaning up previous builds..."
if (Test-Path $TempPath) { Remove-Item $TempPath -Recurse -Force }
if (Test-Path $ZipPath) { Remove-Item $ZipPath -Force }

Write-Host "Preparing All Files for Web Hosting..."
# 1. Copy EVERYTHING to Temp
New-Item -ItemType Directory -Path $TempPath | Out-Null
Copy-Item -Path "$SourcePath\*" -Destination $TempPath -Recurse -Force

Write-Host "Cleaning Unnecessary Folders/Files..."

# 2. Define Exclusion List (Things to Remove)
$Exclusions = @(
    ".git", 
    ".agent", 
    ".vscode", 
    "node_modules", 
    "temp_deploy_build",
    "SI-BANDES*.zip",
    "*.log",
    "build_log.txt"
)

# 3. Remove Excluded Items
foreach ($Item in $Exclusions) {
    if (Test-Path "$TempPath\$Item") {
        Write-Host "Removing $Item..."
        Remove-Item "$TempPath\$Item" -Recurse -Force -ErrorAction SilentlyContinue
    }
}

# 4. Clean specific internal deployment scripts if not needed on server, but user said 'sertakan semua' so maybe keep them? 
# Usually deploy scripts (.bat, .ps1) are useless on Linux hosting, but safe to keep. 
# However, let's remove the obvious local dev tools to keep it clean as requested ("bersihkan").
$DevTools = @("deploy.bat", "deploy.ps1", "deploy_auto.ps1", "test_deploy.bat", "run_tests.bat", "create_hosting_zip.ps1")
foreach ($Tool in $DevTools) {
    if (Test-Path "$TempPath\$Tool") { Remove-Item "$TempPath\$Tool" -Force }
}

# 5. Clean Config for Fresh Install
# We remove database.php so the installer triggers automatically
if (Test-Path "$TempPath\config\database.php") {
    Write-Host "Resetting config for fresh install..."
    Remove-Item "$TempPath\config\database.php" -Force
}

# 6. Ensure Storage Folders Exist (Empty but present)
$StorageRoot = "$TempPath\storage"
if (!(Test-Path $StorageRoot)) { New-Item -ItemType Directory -Path $StorageRoot | Out-Null }

$StorageFolders = @("uploads", "logs", "backups", "temp")
foreach ($Folder in $StorageFolders) {
    $FolderPath = "$StorageRoot\$Folder"
    if (Test-Path $FolderPath) {
        # Keep the folder, but empty the contents
        Get-ChildItem -Path $FolderPath -Recurse | Remove-Item -Recurse -Force -ErrorAction SilentlyContinue
    }
    else {
        New-Item -ItemType Directory -Path $FolderPath | Out-Null
    }
    # Add Silence
    Set-Content -Path "$FolderPath\index.html" -Value "Silence is golden."
}

# Create Zip
Write-Host "Zipping..."
Compress-Archive -Path "$TempPath\*" -DestinationPath $ZipPath

# Cleanup
Remove-Item $TempPath -Recurse -Force

Write-Host "Done! Full Package Zip created at: $ZipPath"
