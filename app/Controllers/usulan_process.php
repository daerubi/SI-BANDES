<?php
// Usulan Process Controller
// Handles File Uploads (Compression & Renaming) and DB Insertion

// Increase PHP limits for large base64 uploads
@ini_set('post_max_size', '50M');
@ini_set('upload_max_filesize', '50M');
@ini_set('memory_limit', '256M');
@ini_set('max_execution_time', '300');

if (!isset($_SESSION['user'])) {
    die('Akses ditolak. Silakan login.');
}

// Error logging function
function logUploadError($message)
{
    $logFile = __DIR__ . '/../../uploads/upload_errors.log';
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[$timestamp] $message\n", FILE_APPEND);
    error_log("[USULAN-UPLOAD] $message");
}

if (file_exists(__DIR__ . '/../../vendor/autoload.php')) {
    require_once __DIR__ . '/../../vendor/autoload.php';
}

$uploadDir = __DIR__ . '/../../uploads/';
if (!is_dir($uploadDir)) {
    if (!mkdir($uploadDir, 0777, true)) {
        logUploadError("Failed to create upload directory: $uploadDir");
        die('Error: Cannot create upload directory. Contact administrator.');
    }
}
@chmod($uploadDir, 0777);

// Check if directory is writable
if (!is_writable($uploadDir)) {
    logUploadError("Upload directory not writable: $uploadDir");
    die('Error: Upload directory is not writable. Contact administrator.');
}

// Compress Image Helper
function compressImage($source, $destination, $quality)
{
    if (!file_exists($source)) {
        logUploadError("Source image not found: $source");
        return false;
    }

    try {
        $info = @getimagesize($source);
        if (!$info) {
            logUploadError("Cannot get image size: $source");
            return false;
        }

        if ($info['mime'] == 'image/jpeg')
            $image = imagecreatefromjpeg($source);
        elseif ($info['mime'] == 'image/gif')
            $image = imagecreatefromgif($source);
        elseif ($info['mime'] == 'image/png')
            $image = imagecreatefrompng($source);
        else {
            logUploadError('Unsupported image type: ' . $info['mime']);
            return false;
        }

        if (!$image) {
            logUploadError("Failed to create image from source: $source");
            return false;
        }

        $result = imagejpeg($image, $destination, $quality);
        @imagedestroy($image);

        if (!$result) {
            logUploadError("Failed to save compressed image: $destination");
            return false;
        }

        return true;
    } catch (Exception $e) {
        logUploadError('Image compression error: ' . $e->getMessage());
        return false;
    }
}

// Convert Image to PDF using TCPDF
function convertImageToPdf($source, $destination)
{
    if (!class_exists('\TCPDF')) {
        logUploadError('TCPDF not available, copying file instead');
        return copy($source, $destination);
    }
    try {
        $pdf = new \TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->AddPage();

        // Get image dimensions
        $imgSize = getimagesize($source);
        $imgWidth = $imgSize[0];
        $imgHeight = $imgSize[1];

        // Calculate scale to fit page (A4: 210x297mm)
        $pdf->Image($source, 15, 15, 180, 0, '', '', '', false, 300, '', false, false, 0);

        $pdf->Output($destination, 'F');
        return true;
    } catch (Exception $e) {
        logUploadError('PDF conversion error: ' . $e->getMessage());
        // Fallback: Just copy file if PDF fails
        return copy($source, $destination);
    }
}

// Helper to save base64 to file
function saveBase64Image($base64Data, $destination)
{
    if (empty($base64Data)) {
        logUploadError("Empty base64 data for: $destination");
        return false;
    }

    try {
        $data = explode(',', $base64Data);
        // Handle cases where prefix might be missing
        $encoded = count($data) > 1 ? $data[1] : $data[0];

        $decoded = base64_decode($encoded);
        if ($decoded === false) {
            logUploadError("Base64 decode failed for: $destination");
            return false;
        }

        // Create Image Resource from String
        $image = @imagecreatefromstring($decoded);
        if (!$image) {
            logUploadError("Failed to create image object from decoded data for: $destination");
            return false;
        }

        // Compress and Save (Quality: 60)
        // Ensure directory exists
        $dir = dirname($destination);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $result = imagejpeg($image, $destination, 60);
        @imagedestroy($image);

        if (!$result) {
            logUploadError("Failed to save compressed image: $destination");
            return false;
        }

        @chmod($destination, 0644);
        return true;
    } catch (Exception $e) {
        logUploadError("Base64 save/compress error for $destination: " . $e->getMessage());
        return false;
    }
}

try {
    // Check if POST data was received
    if (empty($_POST)) {
        logUploadError('No POST data received. POST size may exceed post_max_size.');
        die('Error: No data received. File may be too large. Maximum size: ' . ini_get('post_max_size'));
    }

    logUploadError('Processing new usulan submission');

    $nik = $_POST['nik'] ?? '';
    $namaLengkap = $_POST['nama_lengkap'] ?? '';
    $noKk = $_POST['no_kk'] ?? '';

    if (empty($nik) || empty($namaLengkap) || empty($noKk)) {
        logUploadError("Missing required fields: NIK=$nik, Name=$namaLengkap, KK=$noKk");
        header('Location: ?page=usulan&error=missing_data');
        exit;
    }

    $cleanName = preg_replace('/[^a-z0-9]/', '', strtolower($namaLengkap));
    $prefix = $nik . '_' . $cleanName;

    // 1. Check if NIK exists in Basic Resident Data (penduduk table)
    $stmtCheckPenduduk = $pdo->prepare('SELECT id FROM ' . DB_PREFIX . 'penduduk WHERE nik = ? LIMIT 1');
    $stmtCheckPenduduk->execute([$nik]);
    if (!$stmtCheckPenduduk->fetch()) {
        logUploadError("NIK not found in penduduk table: $nik");
        header('Location: ?page=usulan&error=not_found');
        exit;
    }

    // 2. Enforce Mandatory Uploads (KTP, KK, Rumah Depan)
    $hasKtp = !empty($_POST['file_ktp_base64']);
    $hasKk = (isset($_FILES['file_kk']) && $_FILES['file_kk']['error'] == 0);
    $hasRumah = !empty($_POST['foto_depan_base64']);

    logUploadError('Upload check - KTP: ' . ($hasKtp ? 'Yes' : 'No') . ', KK: ' . ($hasKk ? 'Yes' : 'No') . ', Rumah: ' . ($hasRumah ? 'Yes' : 'No'));

    if (!$hasKtp || !$hasKk || !$hasRumah) {
        logUploadError('Missing required files');
        header('Location: ?page=usulan&error=missing_files');
        exit;
    }

    // 3. Duplicate Check
    $checkStmt = $pdo->prepare('SELECT id FROM ' . DB_PREFIX . "usulan_bantuan WHERE nik = ? AND no_kk = ? AND nama_lengkap = ? AND status IN ('pending', 'disetujui') LIMIT 1");
    $checkStmt->execute([$nik, $noKk, $namaLengkap]);
    if ($checkStmt->fetch()) {
        logUploadError("Duplicate proposal detected for NIK: $nik");
        header('Location: ?page=usulan&error=duplicate');
        exit;
    }

    // Subdirectories
    $dirKtp = 'ktp/';
    $dirKk = 'kk/';
    $dirRumah = 'foto_rumah/';

    $fileKtpName = $dirKtp . $prefix . '_ktp.jpg';
    $fileKkName = $dirKk . $prefix . '_kk.pdf';
    $fileDpnName = $dirRumah . $prefix . '_ft_dpn.jpg';
    $fileDlmName = $dirRumah . $prefix . '_ft_dalam.jpg';

    // Ensure Dirs exist
    foreach ([$dirKtp, $dirKk, $dirRumah] as $sub) {
        $fullPath = $uploadDir . $sub;
        if (!is_dir($fullPath)) {
            if (!mkdir($fullPath, 0777, true)) {
                logUploadError("Failed to create subdirectory: $fullPath");
                die("Error: Cannot create directory: $sub");
            }
        }
        @chmod($fullPath, 0777);
    }

    // 1. KTP
    logUploadError('Saving KTP...');
    if (!saveBase64Image($_POST['file_ktp_base64'], $uploadDir . $fileKtpName)) {
        die('Error: Failed to save KTP image. Check upload_errors.log for details.');
    }

    // 2. KK
    logUploadError('Saving KK...');
    $ext = strtolower(pathinfo($_FILES['file_kk']['name'], PATHINFO_EXTENSION));
    if ($ext === 'pdf') {
        if (!copy($_FILES['file_kk']['tmp_name'], $uploadDir . $fileKkName)) {
            logUploadError('Failed to copy KK PDF');
            die('Error: Failed to save KK file.');
        }
    } else {
        $tempKk = $uploadDir . $dirKk . 'temp_' . $prefix . '.jpg';
        if (!compressImage($_FILES['file_kk']['tmp_name'], $tempKk, 60)) {
            logUploadError('Failed to compress KK image');
            die('Error: Failed to process KK image.');
        }
        if (!convertImageToPdf($tempKk, $uploadDir . $fileKkName)) {
            logUploadError('Failed to convert KK to PDF');
            die('Error: Failed to convert KK to PDF.');
        }
        @unlink($tempKk);
    }

    // 3. Foto Rumah Depan
    logUploadError('Saving Foto Rumah Depan...');
    if (!saveBase64Image($_POST['foto_depan_base64'], $uploadDir . $fileDpnName)) {
        die('Error: Failed to save house front photo. Check upload_errors.log for details.');
    }

    // 4. Foto Rumah Dalam (Opsional)
    if (!empty($_POST['foto_dalam_base64'])) {
        logUploadError('Saving Foto Rumah Dalam...');
        if (!saveBase64Image($_POST['foto_dalam_base64'], $uploadDir . $fileDlmName)) {
            logUploadError('Warning: Failed to save interior photo, continuing anyway');
            $fileDlmName = null;
        }
    } else {
        $fileDlmName = null;
    }

    // Generate Code
    $kodeUsulan = 'BANSOS-' . date('ymd') . '-' . rand(100, 999);

    // Insert to DB
    logUploadError('Inserting to database...');
    $stmt = $pdo->prepare('INSERT INTO ' . DB_PREFIX . "usulan_bantuan 
        (kode_usulan, user_id, nama_lengkap, tempat_lahir, tanggal_lahir, nik, no_kk, jenis_kelamin, 
        status_perkawinan, alamat_lengkap, kategori_bantuan, deskripsi_kebutuhan, 
        file_ktp, file_kk, foto_rumah_depan, foto_rumah_dalam, 
        latitude, longitude, status, prioritas, desa_id, tanggal_usulan)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', 'sedang', 1, NOW())");

    $stmt->execute([
        $kodeUsulan,
        $_SESSION['user']['id'],
        $namaLengkap,
        $_POST['tempat_lahir'],
        $_POST['tanggal_lahir'],
        $nik,
        $noKk,
        $_POST['jenis_kelamin'],
        $_POST['status_perkawinan'],
        $_POST['alamat'],
        $_POST['kategori'],
        $_POST['deskripsi'],
        $fileKtpName,
        $fileKkName,
        $fileDpnName,
        $fileDlmName,
        $_POST['latitude'] ?? null,
        $_POST['longitude'] ?? null
    ]);

    logUploadError("Usulan successfully saved with code: $kodeUsulan");
    header('Location: ?page=usulan&success=1');
    exit;
} catch (Exception $e) {
    logUploadError('Fatal error: ' . $e->getMessage() . ' | ' . $e->getTraceAsString());
    die('Gagal memproses usulan: ' . $e->getMessage() . '<br><br>Detail error telah dicatat. Hubungi administrator.');
}
?>
