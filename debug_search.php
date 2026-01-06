<?php
require_once __DIR__ . '/config/database.php';
try {
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS);

    echo "--- DB INFO ---\n";
    echo 'Prefix: [' . DB_PREFIX . "]\n\n";

    // Get valid desa_id
    $desa_id = $pdo->query('SELECT id FROM desa_info LIMIT 1')->fetchColumn();
    echo 'Using Desa ID: ' . $desa_id . "\n";

    if (!$desa_id) {
        echo "Creating default desa_info...\n";
        $pdo->exec("INSERT INTO desa_info (id, nama_desa, kecamatan, kabupaten, provinsi) VALUES (1, 'Desa Sukamaju', 'Kec. Maju', 'Kab. Makmur', 'Prov. Jaya')");
        $desa_id = 1;
    }

    // Get valid user_id
    $user_id = $pdo->query('SELECT id FROM users LIMIT 1')->fetchColumn();
    if (!$user_id) {
        echo "Creating default user...\n";
        // Assuming minimal columns for user creation
        $pdo->exec("INSERT INTO users (username, password, nama_lengkap, role) VALUES ('admin', 'admin', 'Administrator', 'admin')");
        $user_id = $pdo->lastInsertId();
    }
    echo 'Using User ID: ' . $user_id . "\n";

    // 1. Ensure Penduduk Exists
    $checkPenduduk = $pdo->prepare('SELECT COUNT(*) FROM penduduk WHERE nik = ?');
    $checkPenduduk->execute(['1234567890123456']);
    if ($checkPenduduk->fetchColumn() == 0) {
        echo "Inserting Penduduk MUSYANI...\n";
        $pdo
            ->prepare('INSERT INTO penduduk (nik, no_kk, nama_lengkap, jenis_kelamin, tempat_lahir, tanggal_lahir, alamat, desa_id) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)')
            ->execute(['1234567890123456', '1234567890123456', 'MUSYANI', 'P', 'Tangerang', '1980-05-15', 'Jl. Raya Desa No. 1', $desa_id]);
    } else {
        echo "Penduduk MUSYANI already exists.\n";
    }

    // 2. Ensure Usulan Exists
    $checkUsulan = $pdo->prepare('SELECT COUNT(*) FROM usulan_bantuan WHERE nik = ?');
    $checkUsulan->execute(['1234567890123456']);
    if ($checkUsulan->fetchColumn() == 0) {
        echo "Inserting Usulan MUSYANI...\n";
        $pdo
            ->prepare('INSERT INTO usulan_bantuan (kode_usulan, nik, nama_lengkap, kategori_bantuan, status, tanggal_usulan, user_id, desa_id) 
                  VALUES (?, ?, ?, ?, ?, NOW(), ?, ?)')
            ->execute(['USL-TEST-01', '1234567890123456', 'MUSYANI', 'pkh', 'disetujui', $user_id, $desa_id]);
    } else {
        echo "Usulan MUSYANI already exists.\n";
    }

    echo "--- DATA VERIFICATION --- \n";
    $stmt = $pdo->query("SELECT * FROM usulan_bantuan WHERE nama_lengkap = 'MUSYANI'");
    print_r($stmt->fetch(PDO::FETCH_ASSOC));

    echo "--- TABLES ---\n";
    $stmt = $pdo->query('SHOW TABLES');
    while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
        echo $row[0] . "\n";
    }

    echo "\n--- PENDUDUK (ALL) ---\n";
    $stmt = $pdo->query('SELECT * FROM ' . DB_PREFIX . 'penduduk');
    if ($stmt) {
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo 'Count: ' . count($rows) . "\n";
        foreach ($rows as $r)
            echo $r['nama_lengkap'] . "\n";
    }

    echo "--- USULAN BANTUAN --- \n";
    $stmt = $pdo->query('SELECT * FROM usulan_bantuan');
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        print_r($row);
    }
} catch (Exception $e) {
    echo $e->getMessage();
}
