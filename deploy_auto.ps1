$SourcePath = $PSScriptRoot
$DestPath = "C:\xampp\htdocs\SI-BANDES"
$XamppPath = "C:\xampp\htdocs"

Write-Host "Starting Auto-Deployment to $DestPath..."

if (Test-Path $XamppPath) {
    if (Test-Path $DestPath) {
        Write-Host "Destination exists. Overwriting..."
    } else {
        Write-Host "Creating destination folder..."
        New-Item -ItemType Directory -Force -Path $DestPath | Out-Null
    }
    
    # Copy items excluding .git, node_modules, etc to avoid huge copy time/size if not needed
    # But for simplicity and robustness (since user might need everything), we copy key folders.
    # Actually, simpler to copy everything and exclude .git and node_modules if possible, but Copy-Item exclude is per-item name not path.
    # We will copy the whole directory but we should try to exclude node_modules if possible to save time, 
    # BUT the php app might rely on node_modules if I was wrong about CDNs. 
    # Actually, the views use CDNs. node_modules is likely dev deps.
    # Let's copy everything but try to exclude .git at least.

    Write-Host "Copying files..."
    Copy-Item -Path "$SourcePath\*" -Destination $DestPath -Recurse -Force -Exclude ".git",".vscode","node_modules"
    
    Write-Host "Deployment Complete."
} else {
    Write-Host "Error: XAMPP htdocs not found at $XamppPath"
    exit 1
}
