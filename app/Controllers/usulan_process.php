<?php
// Usulan Process Controller
// Handles File Uploads (Compression & Renaming) and DB Insertion

if (!isset($_SESSION['user'])) {
    die('Akses ditolak. Silakan login.');
}

if (file_exists(__DIR__ . '/../../vendor/autoload.php')) {
    require_once __DIR__ . '/../../vendor/autoload.php';
}

$uploadDir = __DIR__ . '/../../storage/uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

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

try {
    $nik = $_POST['nik'];
    // Sanitize name for filename: Remove non-alphanumeric, replace spaces with underscores, lowercase
    $cleanName = preg_replace('/[^a-z0-9]/', '', strtolower($_POST['nama_lengkap']));

    // File Naming Format: nik_nama_jenis.ext
    // Requested: (nik_nama, nik_ktp, nik_ft_dpn, nik_ft_dalam)
    // We will combine nik_nama + suffix for uniqueness and clarity
    // Example: 1234567890_budi_ktp.jpg

    $prefix = $nik . '_' . $cleanName;

    $fileKtpName = $prefix . '_ktp.jpg';
    $fileKkName = $prefix . '_kk.pdf';  // Convert to PDF
    $fileDpnName = $prefix . '_ft_dpn.jpg';
    $fileDlmName = $prefix . '_ft_dalam.jpg';

    // Process Uploads
    // 1. KTP (Compress)
    if (isset($_FILES['file_ktp']) && $_FILES['file_ktp']['error'] == 0)
        compressImage($_FILES['file_ktp']['tmp_name'], $uploadDir . $fileKtpName, 60);

    // 2. KK (Convert to PDF)
    if (isset($_FILES['file_kk']) && $_FILES['file_kk']['error'] == 0) {
        // First compress to temp, then convert
        $tempKk = $uploadDir . 'temp_' . $prefix . '.jpg';
        compressImage($_FILES['file_kk']['tmp_name'], $tempKk, 60);
        convertImageToPdf($tempKk, $uploadDir . $fileKkName);
        @unlink($tempKk);  // Remove temp file
    }

    // 3. Foto Rumah Depan (Compress)
    if (isset($_FILES['foto_depan']) && $_FILES['foto_depan']['error'] == 0)
        compressImage($_FILES['foto_depan']['tmp_name'], $uploadDir . $fileDpnName, 60);

    // 4. Foto Rumah Dalam (Compress)
    if (isset($_FILES['foto_dalam']) && $_FILES['foto_dalam']['error'] == 0)
        compressImage($_FILES['foto_dalam']['tmp_name'], $uploadDir . $fileDlmName, 60);

    // Generate Code
    $kodeUsulan = 'BANSOS-' . date('ymd') . '-' . rand(100, 999);

    // Insert to DB
    $stmt = $pdo->prepare('INSERT INTO ' . DB_PREFIX . "usulan_bantuan 
        (kode_usulan, user_id, nama_lengkap, nik, no_kk, jenis_kelamin, 
        alamat_lengkap, kategori_bantuan, deskripsi_kebutuhan, 
        file_ktp, file_kk, foto_rumah_depan, foto_rumah_dalam, 
        latitude, longitude, status, prioritas, desa_id, tanggal_usulan)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', 'sedang', 1, NOW())");

    $stmt->execute([
        $kodeUsulan,
        $_SESSION['user']['id'],
        $_POST['nama_lengkap'],
        $_POST['nik'],
        $_POST['no_kk'],
        $_POST['jenis_kelamin'],
        $_POST['alamat'],
        $_POST['kategori'],
        $_POST['deskripsi'],
        $fileKtpName,
        $fileKkName,
        $fileDpnName,
        $fileDlmName ?? null,
        $_POST['latitude'] ?? null,
        $_POST['longitude'] ?? null
    ]);

    header('Location: ?page=usulan&success=1');
    exit;
} catch (Exception $e) {
    die('Gagal memproses usulan: ' . $e->getMessage());
}
?>
