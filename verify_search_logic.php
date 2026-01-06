<?php
require_once __DIR__ . '/config/database.php';

try {
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS);

    echo "Testing Search for 'MUSYANI'...\n";
    $nama = 'MUSYANI';

    // Mimic the exact query from cek_bansos.php
    // Note: The original query uses d.id = 1. We must ensure desa_info id=1 exists.
    $sql = 'SELECT u.*, d.nama_desa, d.kecamatan, d.kabupaten, d.provinsi 
            FROM ' . DB_PREFIX . 'usulan_bantuan u
            JOIN ' . DB_PREFIX . "desa_info d ON d.id = 1
            WHERE u.nama_lengkap LIKE ? AND u.status IN ('disetujui', 'selesai')
            ORDER BY u.tanggal_usulan DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['%' . $nama . '%']);
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($result) > 0) {
        echo 'FOUND ' . count($result) . " record(s)!\n";
        foreach ($result as $row) {
            echo "------------------------------------------------\n";
            echo 'Nama: ' . $row['nama_lengkap'] . "\n";
            echo 'Bantuan: ' . $row['kategori_bantuan'] . "\n";
            echo 'Status: ' . $row['status'] . "\n";
            echo 'Wilayah: ' . $row['nama_desa'] . ', ' . $row['kecamatan'] . "\n";
            echo "------------------------------------------------\n";
        }
    } else {
        echo "NO RESULTS FOUND via Logic Check.\n";
        // Debug: Check if user exists but status or join failed
        $check = $pdo->query("SELECT * FROM usulan_bantuan WHERE nama_lengkap LIKE '%$nama%'")->fetchAll();
        echo 'Raw Table Check: ' . count($check) . " record(s) found in usulan_bantuan.\n";

        $checkDesa = $pdo->query('SELECT * FROM desa_info WHERE id = 1')->fetch();
        echo 'Desa Info (ID=1): ' . ($checkDesa ? 'Exists (' . $checkDesa['nama_desa'] . ')' : 'MISSING') . "\n";
    }
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage();
}
