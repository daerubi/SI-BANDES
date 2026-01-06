<?php
// Usulan Process Controller
// Handles File Uploads (Compression & Renaming) and DB Insertion

if (!isset($_SESSION['user'])) {
    die('Akses ditolak. Silakan login.');
}

if (file_exists(__DIR__ . '/../../vendor/autoload.php')) {
    require_once __DIR__ . '/../../vendor/autoload.php';
}

$uploadDir = __DIR__ . '/../../uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}
@chmod($uploadDir, 0755);

// Compress Image Helper
function compressImage($source, $destination, $quality)
{
    $info = getimagesize($source);
    if ($info['mime'] == 'image/jpeg')
        $image = imagecreatefromjpeg($source);
    elseif ($info['mime'] == 'image/gif')
        $image = imagecreatefromgif($source);
    elseif ($info['mime'] == 'image/png')
        $image = imagecreatefrompng($source);
    else
        return false;

    imagejpeg($image, $destination, $quality);  // Save as JPEG
    @imagedestroy($image);
    return true;
}

// Convert Image to PDF using TCPDF
function convertImageToPdf($source, $destination)
{
    if (!class_exists('\TCPDF')) {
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
        $msg = '';
        $pdf->Image($source, 15, 15, 180, 0, '', '', '', false, 300, '', false, false, 0);

        $pdf->Output($destination, 'F');
        return true;
    } catch (Exception $e) {
        // Fallback: Just copy file if PDF fails
        return copy($source, $destination);
    }
}

// Helper to save base64 to file
function saveBase64Image($base64Data, $destination)
{
    if (empty($base64Data))
        return false;
    $data = explode(',', $base64Data);
    if (count($data) < 2)
        return false;
    $decoded = base64_decode($data[1]);
    file_put_contents($destination, $decoded);
    return true;
}

try {
    $nik = $_POST['nik'];
    $namaLengkap = $_POST['nama_lengkap'];
    $noKk = $_POST['no_kk'];
    $cleanName = preg_replace('/[^a-z0-9]/', '', strtolower($namaLengkap));
    $prefix = $nik . '_' . $cleanName;

    // 1. Check if NIK exists in Basic Resident Data (penduduk table)
    $stmtCheckPenduduk = $pdo->prepare('SELECT id FROM ' . DB_PREFIX . 'penduduk WHERE nik = ? LIMIT 1');
    $stmtCheckPenduduk->execute([$nik]);
    if (!$stmtCheckPenduduk->fetch()) {
        header('Location: ?page=usulan&error=not_found');
        exit;
    }

    // 2. Enforce Mandatory Uploads (KTP, KK, Rumah Depan)
    $hasKtp = !empty($_POST['file_ktp_base64']);
    $hasKk = (isset($_FILES['file_kk']) && $_FILES['file_kk']['error'] == 0);
    $hasRumah = !empty($_POST['foto_depan_base64']);

    if (!$hasKtp || !$hasKk || !$hasRumah) {
        header('Location: ?page=usulan&error=missing_files');
        exit;
    }

    // 3. Duplicate Check: Block if there is an existing proposal for (NIK, KK, Name) that is NOT 'ditolak' or 'selesai' (active or approved)
    // Actually, user requested strict unique proposal based on nama, nik, kk.
    // We will block if ANY proposal is currently being processed or approved.
    $checkStmt = $pdo->prepare('SELECT id FROM ' . DB_PREFIX . "usulan_bantuan WHERE nik = ? AND no_kk = ? AND nama_lengkap = ? AND status IN ('pending', 'disetujui') LIMIT 1");
    $checkStmt->execute([$nik, $noKk, $namaLengkap]);
    if ($checkStmt->fetch()) {
        header('Location: ?page=usulan&error=duplicate');
        exit;
    }

    // (Remaining file processing logic...)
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
        if (!is_dir($uploadDir . $sub))
            mkdir($uploadDir . $sub, 0755, true);
    }

    // 1. KTP
    saveBase64Image($_POST['file_ktp_base64'], $uploadDir . $fileKtpName);

    // 2. KK
    $ext = strtolower(pathinfo($_FILES['file_kk']['name'], PATHINFO_EXTENSION));
    if ($ext === 'pdf') {
        copy($_FILES['file_kk']['tmp_name'], $uploadDir . $fileKkName);
    } else {
        $tempKk = $uploadDir . $dirKk . 'temp_' . $prefix . '.jpg';
        compressImage($_FILES['file_kk']['tmp_name'], $tempKk, 60);
        convertImageToPdf($tempKk, $uploadDir . $fileKkName);
        @unlink($tempKk);
    }

    // 3. Foto Rumah Depan
    saveBase64Image($_POST['foto_depan_base64'], $uploadDir . $fileDpnName);

    // 4. Foto Rumah Dalam (Opsional)
    if (!empty($_POST['foto_dalam_base64'])) {
        saveBase64Image($_POST['foto_dalam_base64'], $uploadDir . $fileDlmName);
    } else {
        $fileDlmName = null;
    }

    // Generate Code
    $kodeUsulan = 'BANSOS-' . date('ymd') . '-' . rand(100, 999);

    // Insert to DB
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

    header('Location: ?page=usulan&success=1');
    exit;
} catch (Exception $e) {
    die('Gagal memproses usulan: ' . $e->getMessage());
}
?>
