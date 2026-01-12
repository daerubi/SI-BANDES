<?php
// Update Desil Process Controller

if (!isset($_SESSION['user'])) {
    die('Akses ditolak.');
}

// Logic: Date check (1-8)
$currentDay = (int) date('d');
$canSubmit = ($currentDay >= 1 && $currentDay <= 8);

// Allow bypass if coming from form with 'force' (detected via referer for better safety, or just check POST)
if (!$canSubmit && !isset($_POST['bypass_time'])) {
    header('Location: ?page=update_desil&error=time_limit');
    exit;
}

$uploadDir = __DIR__ . '/../../uploads/desil/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Helper to save and COMPRESS base64
function saveCompressedBase64($base64, $path)
{
    if (empty($base64))
        return false;

    try {
        $data = explode(',', $base64);
        $encoded = count($data) > 1 ? $data[1] : $data[0];
        $decoded = base64_decode($encoded);

        $image = @imagecreatefromstring($decoded);
        if (!$image)
            return false;

        // Save as JPEG with 60% quality (consistent with usulan_process.php)
        $result = imagejpeg($image, $path, 60);
        imagedestroy($image);
        return $result;
    } catch (Exception $e) {
        return false;
    }
}

try {
    $nama = $_POST['nama'] ?? '';
    $nik = $_POST['nik'] ?? '';
    $no_kk = $_POST['no_kk'] ?? '';
    $alamat = $_POST['alamat'] ?? '';
    $rt = $_POST['rt'] ?? '';
    $rw = $_POST['rw'] ?? '';
    $status_bangunan = $_POST['status_bangunan'] ?? '';
    $fasilitas_bab = $_POST['fasilitas_bab'] ?? '';
    $bahan_bakar = $_POST['bahan_bakar_masak'] === 'Lainnya' ? $_POST['masak_lainnya'] : $_POST['bahan_bakar_masak'];
    $sumber_air = $_POST['sumber_air'] === 'Lainnya' ? $_POST['air_lainnya'] : $_POST['sumber_air'];
    $jarak_limbah = $_POST['jarak_limbah'] ?? '';
    $sumber_penerangan = $_POST['sumber_lighting'] ?? '';
    $aset = isset($_POST['aset']) ? implode(', ', $_POST['aset']) : '';

    // Check for duplicate pending request
    $stmtCheck = $pdo->prepare('SELECT id FROM ' . DB_PREFIX . 'usulan_desil WHERE nik = ? AND status = "pending" LIMIT 1');
    $stmtCheck->execute([$nik]);
    if ($stmtCheck->fetch()) {
        header('Location: ?page=update_desil&error=duplicate');
        exit;
    }

    // Process Files
    $prefix = $nik . '_' . time();
    $fileKk = 'kk_' . $prefix . '.jpg';
    $fileDepan = 'dpn_' . $prefix . '.jpg';
    $fileDalam = 'dlm_' . $prefix . '.jpg';

    if (!saveCompressedBase64($_POST['foto_kk_base64'], $uploadDir . $fileKk) ||
            !saveCompressedBase64($_POST['foto_depan_base64'], $uploadDir . $fileDepan) ||
            !saveCompressedBase64($_POST['foto_dalam_base64'], $uploadDir . $fileDalam)) {
        header('Location: ?page=update_desil&error=missing_files');
        exit;
    }

    // Insert to DB
    $stmt = $pdo->prepare('INSERT INTO ' . DB_PREFIX . 'usulan_desil 
        (user_id, nama, nik, no_kk, alamat, rt, rw, status_bangunan, fasilitas_bab, 
        bahan_bakar_masak, sumber_air_minum, jarak_limbah, sumber_penerangan, aset, 
        foto_kk, foto_rumah_depan, foto_rumah_dalam) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');

    $stmt->execute([
        $_SESSION['user']['id'],
        $nama, $nik, $no_kk, $alamat, $rt, $rw, $status_bangunan, $fasilitas_bab,
        $bahan_bakar, $sumber_air, $jarak_limbah, $sumber_penerangan, $aset,
        'desil/' . $fileKk, 'desil/' . $fileDepan, 'desil/' . $fileDalam
    ]);

    header('Location: ?page=update_desil&success=1');
    exit;
} catch (Exception $e) {
    error_log('Error Desil: ' . $e->getMessage());
    header('Location: ?page=update_desil&error=system');
    exit;
}
