# ============================================
# CMS BANSOS DESA - SIMPLE DEPLOYMENT SCRIPT
# Version: 1.0.0
# ============================================

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  CMS BANSOS DESA - DEPLOYMENT" -ForegroundColor Green  
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

$ProjectName = "SI-BANDES"
$SourcePath = $PSScriptRoot

# Find XAMPP
$XamppPath = "C:\xampp\htdocs"

if (Test-Path $XamppPath) {
    Write-Host "[OK] XAMPP ditemukan" -ForegroundColor Green
    
    $DestPath = Join-Path $XamppPath $ProjectName
    
    Write-Host "[INFO] Menyalin files ke: $DestPath" -ForegroundColor Cyan
    
    # Copy files
    if (Test-Path $DestPath) {
        $overwrite = Read-Host "Folder sudah ada. Timpa? (y/n)"
        if ($overwrite -ne 'y') {
            Write-Host "[INFO] Deployment dibatalkan" -ForegroundColor Yellow
            Read-Host "Tekan Enter untuk keluar"
            exit
        }
    }
    
    Copy-Item -Path $SourcePath -Destination $DestPath -Recurse -Force
    
    Write-Host "[OK] Files berhasil disalin" -ForegroundColor Green
    Write-Host ""
    Write-Host "========================================" -ForegroundColor Cyan
    Write-Host "  DEPLOYMENT SELESAI!" -ForegroundColor Green
    Write-Host "========================================" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "Akses installer di:" -ForegroundColor Yellow
    Write-Host "  http://localhost/$ProjectName/install/" -ForegroundColor White
    Write-Host ""
    
    $open = Read-Host "Buka di browser? (y/n)"
    if ($open -eq 'y') {
        Start-Process "http://localhost/$ProjectName/install/"
    }
}
else {
    Write-Host "[ERROR] XAMPP tidak ditemukan di C:\xampp" -ForegroundColor Red
    Write-Host ""
    Write-Host "Silakan:" -ForegroundColor Yellow
    Write-Host "1. Install XAMPP dari https://www.apachefriends.org/" -ForegroundColor White
    Write-Host "2. Atau copy folder SI-BANDES ke htdocs web server Anda" -ForegroundColor White
}

Write-Host ""
Read-Host "Tekan Enter untuk keluar"
