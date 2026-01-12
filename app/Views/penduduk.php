<?php
// Handle Actions (Add, Delete, Export)
$message = '';
$error = '';

// Ensure 'kategori_penduduk' column exists
// Ensure required columns exist
$requiredColumns = [
    'kategori_penduduk' => "VARCHAR(50) DEFAULT 'Umum' AFTER pekerjaan",
    'lansia' => 'TINYINT(1) DEFAULT 0',
    'disabilitas' => 'TINYINT(1) DEFAULT 0',
    'tanggal_lahir' => 'DATE',
    'no_kk' => 'VARCHAR(16)'
];

foreach ($requiredColumns as $col => $def) {
    try {
        $pdo->query("SELECT $col FROM " . DB_PREFIX . 'penduduk LIMIT 1');
    } catch (Exception $e) {
        try {
            $pdo->query('ALTER TABLE ' . DB_PREFIX . "penduduk ADD COLUMN $col $def");
        } catch (Exception $ex) {
        }
    }
}

// 1. Handle Add/Edit Penduduk
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && in_array($_POST['action'], ['add', 'edit'])) {
    try {
        if ($_POST['action'] === 'add') {
            $stmt = $pdo->prepare('INSERT INTO ' . DB_PREFIX . 'penduduk (nik, no_kk, nama_lengkap, jenis_kelamin, pekerjaan, kategori_penduduk, alamat, rt, rw, tempat_lahir, tanggal_lahir, status_perkawinan, lansia, disabilitas, desa_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $params = [
                $_POST['nik'],
                $_POST['no_kk'],
                $_POST['nama_lengkap'],
                $_POST['jenis_kelamin'],
                $_POST['pekerjaan'],
                $_POST['kategori_penduduk'],
                $_POST['alamat'],
                $_POST['rt'],
                $_POST['rw'],
                $_POST['tempat_lahir'],
                $_POST['tanggal_lahir'] ?: null,
                $_POST['status_perkawinan'],
                (isset($_POST['lansia']) ? 1 : 0),
                (isset($_POST['disabilitas']) ? 1 : 0),
                1
            ];
            $stmt->execute($params);
            $message = 'Data penduduk berhasil ditambahkan!';
        } elseif ($_POST['action'] === 'edit') {
            $stmt = $pdo->prepare('UPDATE ' . DB_PREFIX . 'penduduk SET nik=?, no_kk=?, nama_lengkap=?, jenis_kelamin=?, pekerjaan=?, kategori_penduduk=?, alamat=?, rt=?, rw=?, tempat_lahir=?, tanggal_lahir=?, status_perkawinan=?, lansia=?, disabilitas=? WHERE id=?');
            $params = [
                $_POST['nik'],
                $_POST['no_kk'],
                $_POST['nama_lengkap'],
                $_POST['jenis_kelamin'],
                $_POST['pekerjaan'],
                $_POST['kategori_penduduk'],
                $_POST['alamat'],
                $_POST['rt'],
                $_POST['rw'],
                $_POST['tempat_lahir'],
                $_POST['tanggal_lahir'] ?: null,
                $_POST['status_perkawinan'],
                (isset($_POST['lansia']) ? 1 : 0),
                (isset($_POST['disabilitas']) ? 1 : 0),
                $_POST['id']  // ID for Update
            ];
            $stmt->execute($params);
            $message = 'Data penduduk berhasil diperbarui!';
        }
    } catch (PDOException $e) {
        $error = 'Gagal menyimpan data: ' . $e->getMessage();
    }
}

// 2. Handle Delete & Bulk Delete
if (isset($_REQUEST['action'])) {
    if (isset($_REQUEST['action']) && $_REQUEST['action'] === 'delete' && isset($_GET['id'])) {
        if (!isset($_GET['csrf']) || $_GET['csrf'] !== $_SESSION['csrf_token']) {
            die('Invalid CSRF Token');
        }
        try {
            $stmt = $pdo->prepare('DELETE FROM ' . DB_PREFIX . 'penduduk WHERE id = ?');
            $stmt->execute([$_GET['id']]);
            $message = 'Data penduduk berhasil dihapus!';
        } catch (PDOException $e) {
            $error = 'Gagal menghapus data: ' . $e->getMessage();
        }
    } elseif ($_REQUEST['action'] === 'bulk_delete' && isset($_POST['ids']) && is_array($_POST['ids'])) {
        // Bulk Delete Logic
        try {
            $ids = $_POST['ids'];
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $sql = 'DELETE FROM ' . DB_PREFIX . 'penduduk WHERE id IN (' . $placeholders . ')';
            $stmt = $pdo->prepare($sql);
            $stmt->execute($ids);
            $message = count($ids) . ' data penduduk berhasil dihapus!';
        } catch (PDOException $e) {
            $error = 'Gagal menghapus data massal: ' . $e->getMessage();
        }
    } elseif ($_REQUEST['action'] === 'bulk_update_xls' && isset($_POST['xls_data'])) {
        // Bulk Update from Spreadsheet Editor
        $rows = json_decode($_POST['xls_data'], true);
        if ($rows) {
            $pdo->beginTransaction();
            $updated = 0;
            $inserted = 0;
            try {
                // Prepare Statements
                $updateStmt = $pdo->prepare('UPDATE ' . DB_PREFIX . 'penduduk SET nik=?, no_kk=?, nama_lengkap=?, jenis_kelamin=?, tempat_lahir=?, tanggal_lahir=?, status_perkawinan=?, pekerjaan=?, kategori_penduduk=?, alamat=?, rt=?, rw=? WHERE id=?');
                $insertStmt = $pdo->prepare('INSERT INTO ' . DB_PREFIX . 'penduduk (nik, no_kk, nama_lengkap, jenis_kelamin, tempat_lahir, tanggal_lahir, status_perkawinan, pekerjaan, kategori_penduduk, alamat, rt, rw, desa_id, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, NOW())');

                foreach ($rows as $row) {
                    // MAPPING: 0:id, 1:nik, 2:kk, 3:nama, 4:jk, 5:tmp_lhr, 6:tgl_lhr, 7:status, 8:job, 9:cat, 10:addr, 11:rt, 12:rw
                    // Clean Empty strings to NULL or default
                    $id = !empty($row[0]) ? $row[0] : null;
                    $nik = $row[1];
                    // Skip if NIK empty
                    if (empty($nik))
                        continue;

                    $params = [
                        $row[1], $row[2], $row[3], $row[4], $row[5],
                        !empty($row[6]) ? $row[6] : null,
                        $row[7], $row[8], $row[9], $row[10], $row[11], $row[12]
                    ];

                    if ($id) {
                        // UPDATE
                        $params[] = $id;
                        $updateStmt->execute($params);
                        $updated++;
                    } else {
                        // INSERT
                        $insertStmt->execute($params);
                        $inserted++;
                    }
                }
                $pdo->commit();
                $message = "Selesai! $updated data diperbarui, $inserted data ditambahkan.";
            } catch (Exception $e) {
                $pdo->rollBack();
                $error = 'Gagal menyimpan perubahan spreadsheet: ' . $e->getMessage();
            }
        }
    }
}

// 3. Handle Export XLS (CSV with BOM)
// 3. Handle Export XLS (HTML Table for Excel Compatibility)
// 3. Handle Export CSV (Real CSV for better compatibility)
if (isset($_GET['action']) && $_GET['action'] === 'export') {
    ob_end_clean();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="data_penduduk_' . date('Y-m-d') . '.csv"');
    header('Pragma: no-cache');
    header('Expires: 0');

    $output = fopen('php://output', 'w');
    // Add BOM for Excel UTF-8 recognition
    fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

    // Header
    fputcsv($output, ['NIK', 'NO_KK', 'NAMA_LENGKAP', 'JENIS_KELAMIN', 'TEMPAT_LAHIR', 'TANGGAL_LAHIR', 'STATUS_KAWIN', 'PEKERJAAN', 'KATEGORI', 'ALAMAT', 'RT', 'RW'], ';');

    // Fetch Data
    $list = $pdo->query('SELECT * FROM ' . DB_PREFIX . 'penduduk ORDER BY rw ASC, rt ASC')->fetchAll(PDO::FETCH_ASSOC);

    foreach ($list as $row) {
        fputcsv($output, [
            "'" . $row['nik'],  // Quote to prevent scientific notation in Excel
            "'" . $row['no_kk'],
            $row['nama_lengkap'],
            $row['jenis_kelamin'],
            $row['tempat_lahir'],
            $row['tanggal_lahir'],
            $row['status_perkawinan'],
            $row['pekerjaan'],
            $row['kategori_penduduk'],
            $row['alamat'],
            $row['rt'],
            $row['rw']
        ], ';');
    }
    fclose($output);
    exit;
}
// 4. Handle Template Download (If separate logic needed, otherwise Export handles it)

// 3.b Handle Print / PDF View
if (isset($_GET['action']) && $_GET['action'] === 'print') {
    $stmt = $pdo->query('SELECT * FROM ' . DB_PREFIX . 'penduduk ORDER BY created_at DESC');
    $penduduk = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Cetak Data Penduduk</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body { font-size: 12px; }
            @media print { .no-print { display: none; } }
            table { width: 100%; border-collapse: collapse; }
            th, td { border: 1px solid #ddd; padding: 8px; }
            th { background-color: #f2f2f2; text-align: left; }
        </style>
    </head>
    <body onload="window.print()">
        <div class="container-fluid mt-3">
             <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="fw-bold">Laporan Data Penduduk</h3>
                <button class="btn btn-secondary no-print" onclick="window.history.back()">Kembali</button>
            </div>
            <p>Tanggal Cetak: <?php echo date('d-m-Y H:i'); ?></p>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>NIK</th>
                        <th>No KK</th>
                        <th>Nama Lengkap</th>
                        <th>Jenis Kelamin</th>
                        <th>Pekerjaan</th>
                        <th>Kategori</th>
                        <th>Alamat</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($penduduk as $row): ?>
                        <tr>
                            <td><?php echo $row['nik']; ?></td>
                            <td><?php echo $row['no_kk']; ?></td>
                            <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                            <td><?php echo $row['jenis_kelamin'] == 'L' ? 'L' : 'P'; ?></td>
                            <td><?php echo htmlspecialchars($row['pekerjaan']); ?></td>
                            <td><?php echo $row['kategori_penduduk'] ?? '-'; ?></td>
                            <td><?php echo htmlspecialchars($row['alamat']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// 4. Handle Download Template (XLS)
if (isset($_GET['action']) && $_GET['action'] === 'template') {
    ob_end_clean();
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="template_import_penduduk.xls"');

    echo '<html>
    <head><meta charset="utf-8"></head>
    <body>
        <table border="1">
            <thead style="background-color: #ffff00; font-weight: bold;">
                <tr>
                    <th>NIK</th>
                    <th>NO_KK</th>
                    <th>NAMA_LENGKAP</th>
                    <th>JENIS_KELAMIN (L/P)</th>
                    <th>TEMPAT_LAHIR</th>
                    <th>TANGGAL_LAHIR (YYYY-MM-DD)</th>
                    <th>STATUS_KAWIN</th>
                    <th>PEKERJAAN</th>
                    <th>KATEGORI</th>
                    <th>ALAMAT</th>
                    <th>RT</th>
                    <th>RW</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style=\'mso-number-format:"\@";\'>3201...</td>
                    <td style=\'mso-number-format:"\@";\'>3205...</td>
                    <td>Contoh Nama</td>
                    <td>L</td>
                    <td>Bandung</td>
                    <td>1990-01-01</td>
                    <td>belum_kawin</td>
                    <td>Wiraswasta</td>
                    <td>Umum</td>
                    <td>Jl. Merdeka No 1</td>
                    <td>001</td>
                    <td>002</td>
                </tr>
            </tbody>
        </table>
        <br>
        <p style="color: red; font-size: 10pt;">* CATATAN: Pastikan NIK dan No KK ditulis lengkap tanpa spasi/titik. Format Tanggal harus YYYY-MM-DD.</p>
    </body>
    </html>';
    exit;
}

// 5. Handle Import (XLS/HTML)
// 5. Handle Import (Smart Detection: HTML -> CSV -> Binary Warning)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'import') {
    if (isset($_FILES['file_import']) && $_FILES['file_import']['error'] == 0) {
        $fileContent = file_get_contents($_FILES['file_import']['tmp_name']);

        // DETECT FORMAT
        $isHtml = (strpos($fileContent, '<table') !== false && strpos($fileContent, '<tr>') !== false);
        $isBinary = (substr($fileContent, 0, 8) === pack('H*', 'D0CF11E0A1B11AE1'));  // OLE Signature

        $importLogs = [];
        $count = 0;
        $rowNum = 1;  // Header is row 1

        if ($isBinary) {
            // BINARY XLS DETECTED - Cannot Parse
            $error = 'File ini berformat Excel Binary (.xls) yang tidak dapat dibaca langsung. <br>
                      <b>Solusi:</b> Buka file ini di Excel, pilih <b>File > Save As</b>, dan simpan dalam format <b>CSV (Comma Delimited)</b>.';
        } elseif ($isHtml) {
            // HTML PARSING (Legacy System Template)
            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare('INSERT INTO ' . DB_PREFIX . 'penduduk (nik, no_kk, nama_lengkap, jenis_kelamin, tempat_lahir, tanggal_lahir, status_perkawinan, pekerjaan, kategori_penduduk, alamat, rt, rw, desa_id, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, NOW())');

                preg_match_all('/<tr.*?>(.*?)<\/tr>/is', $fileContent, $rows);
                // Skip header (i=0)
                for ($i = 1; $i < count($rows[1]); $i++) {
                    $rowNum++;
                    preg_match_all('/<td.*?>(.*?)<\/td>/is', $rows[1][$i], $cols);
                    $data = array_map(function ($val) {
                        return trim(strip_tags(html_entity_decode($val)));
                    }, $cols[1]);

                    // HTML Parsing Logic Reused
                    try {
                        if (count($data) >= 2) {
                            $nik = preg_replace('/[^0-9]/', '', $data[0]);
                            if (empty($nik))
                                continue;

                            // Check Duplicate
                            $check = $pdo->prepare('SELECT id FROM ' . DB_PREFIX . 'penduduk WHERE nik = ?');
                            $check->execute([$nik]);
                            if ($check->rowCount() > 0) {
                                $importLogs[] = ['row' => $rowNum, 'nik' => $nik, 'status' => 'Skipped', 'msg' => 'Duplikat NIK (Sudah Ada)', 'color' => 'warning'];
                                continue;
                            }

                            $stmt->execute([
                                $nik, $data[1] ?? '', $data[2] ?? '', $data[3] ?? 'L',
                                $data[4] ?? '', !empty($data[5]) ? $data[5] : null,
                                $data[6] ?? 'belum_kawin', $data[7] ?? '-', $data[8] ?? 'Umum',
                                $data[9] ?? '-', $data[10] ?? '000', $data[11] ?? '000'
                            ]);
                            $importLogs[] = ['row' => $rowNum, 'nik' => $nik, 'status' => 'Success', 'msg' => 'Berhasil Disimpan', 'color' => 'success'];
                            $count++;
                        }
                    } catch (Exception $e) {  /* Ignore row error if parse fail */
                    }
                }
                $pdo->commit();
            } catch (Exception $e) {
                $pdo->rollBack();
                $error = 'Gagal proses HTML: ' . $e->getMessage();
            }
        } else {
            // CSV PARSING (Default/Fallback)
            $handle = fopen($_FILES['file_import']['tmp_name'], 'r');
            if ($handle) {
                // Better Delimiter Detection
                $firstLine = fgets($handle);
                $delimiter = ',';
                if (substr_count($firstLine, ';') > substr_count($firstLine, ','))
                    $delimiter = ';';
                if (substr_count($firstLine, "\t") > substr_count($firstLine, ';'))
                    $delimiter = "\t";  // Check Tab
                rewind($handle);

                $pdo->beginTransaction();
                try {
                    $stmt = $pdo->prepare('INSERT INTO ' . DB_PREFIX . 'penduduk (nik, no_kk, nama_lengkap, jenis_kelamin, tempat_lahir, tanggal_lahir, status_perkawinan, pekerjaan, kategori_penduduk, alamat, rt, rw, desa_id, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, NOW())');

                    while (($data = fgetcsv($handle, 4000, $delimiter)) !== FALSE) {
                        $rowNum++;
                        // Filter empty
                        if ($data === [null] || empty(array_filter($data)))
                            continue;

                        // Handle Space-Separated NIK Dumps (Edge Case)
                        if (count($data) == 1 && strpos($data[0], ' ') !== false && is_numeric(substr($data[0], 0, 4))) {
                            // This is likely the Space-Delimited Dump from Binary XLS read as Text
                            $importLogs[] = ['row' => $rowNum, 'nik' => '-', 'status' => 'Failed', 'msg' => 'Format file tidak jelas (Spasi terdeteksi). Gunakan CSV yang valid.', 'color' => 'danger'];
                            continue;
                        }

                        if (count($data) >= 2) {
                            try {
                                $cleanData = array_map(function ($val) {
                                    return trim(str_replace(["\0", "\r", "\n", "\t"], '', $val));
                                }, $data);
                                $nik = preg_replace('/[^0-9]/', '', $cleanData[0]);
                                if (empty($nik)) {
                                    $importLogs[] = ['row' => $rowNum, 'nik' => '-', 'status' => 'Skipped', 'msg' => 'NIK Kosong', 'color' => 'warning'];
                                    continue;
                                }

                                $check = $pdo->prepare('SELECT id FROM ' . DB_PREFIX . 'penduduk WHERE nik = ?');
                                $check->execute([$nik]);
                                if ($check->rowCount() > 0) {
                                    $importLogs[] = ['row' => $rowNum, 'nik' => $nik, 'status' => 'Skipped', 'msg' => 'Duplikat NIK (Sudah Ada)', 'color' => 'warning'];
                                    continue;
                                }

                                $stmt->execute([
                                    $nik, $cleanData[1] ?? '', $cleanData[2] ?? '', $cleanData[3] ?? 'L',
                                    $cleanData[4] ?? '', !empty($cleanData[5]) ? $cleanData[5] : null,
                                    $cleanData[6] ?? 'belum_kawin', $cleanData[7] ?? '-', $cleanData[8] ?? 'Umum',
                                    $cleanData[9] ?? '-', $cleanData[10] ?? '000', $cleanData[11] ?? '000'
                                ]);
                                $importLogs[] = ['row' => $rowNum, 'nik' => $nik, 'status' => 'Success', 'msg' => 'Berhasil Disimpan', 'color' => 'success'];
                                $count++;
                            } catch (Exception $e) {
                                $importLogs[] = ['row' => $rowNum, 'nik' => $nik ?? '-', 'status' => 'Error', 'msg' => $e->getMessage(), 'color' => 'danger'];
                            }
                        } else {
                            $colCount = count($data);
                            $preview = substr(implode(',', $data), 0, 20);
                            $importLogs[] = ['row' => $rowNum, 'nik' => '-', 'status' => 'Failed', 'msg' => "Kolom Kurang ($colCount). Detail: $preview...", 'color' => 'danger'];
                        }
                    }
                    $pdo->commit();
                } catch (Exception $e) {
                    $pdo->rollBack();
                    $error = 'Gagal Import: ' . $e->getMessage();
                }
                fclose($handle);
            }
        }

        // Finalize
        if ($count > 0 || !empty($importLogs)) {
            $_SESSION['import_logs'] = $importLogs;
            $message = "Import Selesai. $count Data Berhasil. Lainnya dilewati/gagal (Lihat Laporan).";
            $error = '';
        } elseif (empty($error)) {
            $error = 'Tidak ada data yang diproses.';
        }
    } else {
        $error = 'Gagal upload file.';
    }
}

include __DIR__ . '/layout_header.php';

// Fetch Data with Filter
$view = $_GET['view'] ?? 'dasar';
$title = 'Data Penduduk Dasar';

if ($view === 'bantuan') {
    $title = 'Data Penduduk yang Mendapat Bantuan';
    $sql = 'SELECT DISTINCT p.* FROM ' . DB_PREFIX . 'penduduk p 
            JOIN ' . DB_PREFIX . "usulan_bantuan u ON p.nik = u.nik 
            WHERE u.status IN ('disetujui', 'selesai') 
            ORDER BY p.nama_lengkap ASC";
} elseif ($view === 'usulan') {
    $title = 'Data Penduduk Usulan';
    $sql = 'SELECT DISTINCT p.* FROM ' . DB_PREFIX . 'penduduk p 
            JOIN ' . DB_PREFIX . 'usulan_bantuan u ON p.nik = u.nik 
            ORDER BY p.nama_lengkap ASC';
} else {
    // Penduduk Dasar (Default)
    $sql = 'SELECT * FROM ' . DB_PREFIX . 'penduduk ORDER BY created_at DESC';
}

try {
    $stmt = $pdo->query($sql);
    $penduduk = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Statistics Calculation based on View
    if ($view === 'bantuan') {
        $countSql = 'SELECT COUNT(DISTINCT p.id) FROM ' . DB_PREFIX . 'penduduk p JOIN ' . DB_PREFIX . "usulan_bantuan u ON p.nik = u.nik WHERE u.status IN ('disetujui', 'selesai')";
        $lakiSql = $countSql . " AND p.jenis_kelamin = 'L'";
        $perempuanSql = $countSql . " AND p.jenis_kelamin = 'P'";
        $kkSql = 'SELECT COUNT(DISTINCT no_kk) FROM (' . str_replace('COUNT(DISTINCT p.id)', 'p.no_kk', $countSql) . ') as sub';
    } elseif ($view === 'usulan') {
        $countSql = 'SELECT COUNT(DISTINCT p.id) FROM ' . DB_PREFIX . 'penduduk p JOIN ' . DB_PREFIX . 'usulan_bantuan u ON p.nik = u.nik';
        $lakiSql = $countSql . " AND p.jenis_kelamin = 'L'";
        $perempuanSql = $countSql . " AND p.jenis_kelamin = 'P'";
        $kkSql = 'SELECT COUNT(DISTINCT no_kk) FROM (' . str_replace('COUNT(DISTINCT p.id)', 'p.no_kk', $countSql) . ') as sub';
    } else {
        $countSql = 'SELECT COUNT(*) FROM ' . DB_PREFIX . 'penduduk';
        $lakiSql = 'SELECT COUNT(*) FROM ' . DB_PREFIX . "penduduk WHERE jenis_kelamin = 'L'";
        $perempuanSql = 'SELECT COUNT(*) FROM ' . DB_PREFIX . "penduduk WHERE jenis_kelamin = 'P'";
        $kkSql = 'SELECT COUNT(DISTINCT no_kk) FROM ' . DB_PREFIX . 'penduduk';
    }

    $stats = [
        'total' => $pdo->query($countSql)->fetchColumn() ?: 0,
        'laki' => $pdo->query($lakiSql)->fetchColumn() ?: 0,
        'perempuan' => $pdo->query($perempuanSql)->fetchColumn() ?: 0,
        'kk' => $pdo->query($kkSql)->fetchColumn() ?: 0,
        'lansia' => $pdo->query('SELECT COUNT(*) FROM ' . DB_PREFIX . "penduduk WHERE lansia = 1 OR kategori_penduduk = 'Lansia'")->fetchColumn(),
        'disabilitas' => $pdo->query('SELECT COUNT(*) FROM ' . DB_PREFIX . "penduduk WHERE disabilitas = 1 OR kategori_penduduk = 'Disabilitas'")->fetchColumn()
    ];
} catch (PDOException $e) {
    $error = 'Database Error: ' . $e->getMessage();
    $penduduk = [];
}
?>

<!-- Jspreadsheet CDN -->
<script src="https://bossanova.uk/jspreadsheet/v4/jexcel.js"></script>
<link rel="stylesheet" href="https://bossanova.uk/jspreadsheet/v4/jexcel.css" type="text/css" />
<script src="https://jsuites.net/v4/jsuites.js"></script>
<link rel="stylesheet" href="https://jsuites.net/v4/jsuites.css" type="text/css" />

<div class="row mb-4 animate__animated animate__fadeIn">
    <div class="col-md-7">
        <h2 class="section-title fw-bold text-dark mb-1"><?php echo $title; ?></h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="?page=dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">Data Penduduk</li>
                <?php if ($view !== 'baku'): ?>
                    <li class="breadcrumb-item active"><?php echo ucfirst($view); ?></li>
                <?php endif; ?>
            </ol>
        </nav>
    </div>
    <div class="col-md-5 text-end">
        <div class="btn-group shadow-sm rounded-pill overflow-hidden">
             <!-- Spreadsheet Button -->
            <button onclick="toggleSpreadsheet()" class="btn btn-warning border-end text-dark fw-bold"><i class="fas fa-table me-1"></i> Editor XLS</button>
            
            <a href="?page=penduduk&action=template" class="btn btn-white border-end"><i class="fas fa-download text-muted"></i></a>
            <button class="btn btn-white border-end" data-bs-toggle="modal" data-bs-target="#importModal"><i class="fas fa-file-upload text-info"></i> Import</button>
            <a href="?page=penduduk&action=export" class="btn btn-white border-end"><i class="fas fa-file-excel text-success"></i> Export</a>
            <a href="?page=penduduk&action=print" target="_blank" class="btn btn-white border-end"><i class="fas fa-print text-danger"></i> Cetak</a>
            <button class="btn btn-primary px-4" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fas fa-plus me-2"></i> Tambah</button>
        </div>
    </div>
</div>

<!-- SPREADSHEET CONTAINER -->
<div id="spreadsheet-wrapper" class="card border-0 shadow-lg rounded-4 mb-4 d-none">
    <div class="card-header bg-warning bg-opacity-10 border-bottom py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-edit me-2"></i> Mode Edit Massal (Spreadsheet)</h6>
        <div>
            <button onclick="saveSpreadsheet()" class="btn btn-primary btn-sm rounded-pill px-4"><i class="fas fa-save me-1"></i> Simpan Perubahan</button>
            <button onclick="toggleSpreadsheet()" class="btn btn-outline-secondary btn-sm rounded-pill px-3">Tutup</button>
        </div>
    </div>
    <div class="card-body p-0">
        <div id="spreadsheet" class="w-100"></div>
    </div>
</div>

<script>
let spreadsheetObj = null;
let pendudukData = <?php
// Prepare Data for Jspreadsheet
$xlsData = array_map(function ($r) {
    return [
        $r['id'], $r['nik'], $r['no_kk'], $r['nama_lengkap'], $r['jenis_kelamin'],
        $r['tempat_lahir'], $r['tanggal_lahir'], $r['status_perkawinan'],
        $r['pekerjaan'], $r['kategori_penduduk'], $r['alamat'], $r['rt'], $r['rw']
    ];
}, $penduduk);
echo json_encode($xlsData);
?>;

function toggleSpreadsheet() {
    const wrapper = document.getElementById('spreadsheet-wrapper');
    wrapper.classList.toggle('d-none');
    
    if (!wrapper.classList.contains('d-none') && !spreadsheetObj) {
        // Init Jspreadsheet
        spreadsheetObj = jspreadsheet(document.getElementById('spreadsheet'), {
            data: pendudukData,
            columns: [
                { type: 'hidden', title: 'ID', width: 0 },
                { type: 'text', title: 'NIK', width: 120 },
                { type: 'text', title: 'No KK', width: 120 },
                { type: 'text', title: 'Nama Lengkap', width: 200 },
                { type: 'dropdown', title: 'L/P', source: ['L', 'P'], width: 50 },
                { type: 'text', title: 'Tempat Lahir', width: 100 },
                { type: 'calendar', title: 'Tgl Lahir', width: 100 },
                { type: 'dropdown', title: 'Status', source: ['belum_kawin', 'kawin', 'cerai_hidup', 'cerai_mati'], width: 100 },
                { type: 'text', title: 'Pekerjaan', width: 100 },
                { type: 'dropdown', title: 'Kategori', source: ['Umum', 'Lansia', 'Disabilitas', 'Rentan'], width: 100 },
                { type: 'text', title: 'Alamat', width: 200 },
                { type: 'text', title: 'RT', width: 50 },
                { type: 'text', title: 'RW', width: 50 }
            ],
            search: true,
            pagination: 20,
            tableOverflow: true,
            tableHeight: '500px'
        });
    }
}

function saveSpreadsheet() {
    if (!spreadsheetObj) return;
    const data = spreadsheetObj.getData();
    
    if (!confirm('Simpan perubahan pada ' + data.length + ' data?')) return;
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '?page=penduduk&action=bulk_update_xls';
    
    // Add Data
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'xls_data';
    input.value = JSON.stringify(data);
    form.appendChild(input);
    
    document.body.appendChild(form);
    form.submit();
}
</script>

<!-- Stats Cards -->
<div class="row g-3 mb-4 animate__animated animate__fadeInUp">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 bg-primary text-white p-3">
            <div class="d-flex align-items-center">
                <div class="stats-icon bg-white bg-opacity-25 rounded-circle p-3 me-3">
                    <i class="fas fa-users fa-lg"></i>
                </div>
                <div>
                    <div class="small opacity-75">Total <?php echo ($view === 'dasar' ? 'Seluruh' : ($view === 'usulan' ? 'Pengusul' : 'Penerima')); ?></div>
                    <div class="fs-4 fw-bold"><?php echo number_format($stats['total']); ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 bg-success text-white p-3">
            <div class="d-flex align-items-center">
                <div class="stats-icon bg-white bg-opacity-25 rounded-circle p-3 me-3">
                    <i class="fas fa-male fa-lg"></i>
                </div>
                <div>
                    <div class="small opacity-75">Laki-laki</div>
                    <div class="fs-4 fw-bold"><?php echo number_format($stats['laki']); ?> <small class="fw-normal fs-6 opacity-75">(<?php echo $stats['total'] > 0 ? round(($stats['laki'] / $stats['total']) * 100, 1) : 0; ?>%)</small></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 bg-info text-white p-3">
            <div class="d-flex align-items-center">
                <div class="stats-icon bg-white bg-opacity-25 rounded-circle p-3 me-3">
                    <i class="fas fa-female fa-lg"></i>
                </div>
                <div>
                    <div class="small opacity-75">Perempuan</div>
                    <div class="fs-4 fw-bold"><?php echo number_format($stats['perempuan']); ?> <small class="fw-normal fs-6 opacity-75">(<?php echo $stats['total'] > 0 ? round(($stats['perempuan'] / $stats['total']) * 100, 1) : 0; ?>%)</small></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 bg-dark text-white p-3">
            <div class="d-flex align-items-center">
                <div class="stats-icon bg-white bg-opacity-25 rounded-circle p-3 me-3">
                    <i class="fas fa-address-card fa-lg"></i>
                </div>
                <div>
                    <div class="small opacity-75">Kepala Keluarga</div>
                    <div class="fs-4 fw-bold"><?php echo number_format($stats['kk']); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Legend & Distribution Section -->
<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="mb-0 fw-bold"><i class="fas fa-info-circle me-2 text-primary"></i> Legend Kategori</h6>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush small">
                    <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                        <span><i class="fas fa-circle text-primary me-2"></i> Lansia (>= 60 Thn)</span>
                        <span class="badge bg-primary rounded-pill"><?php echo $stats['lansia']; ?></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                        <span><i class="fas fa-circle text-warning me-2"></i> Disabilitas</span>
                        <span class="badge bg-warning text-dark rounded-pill"><?php echo $stats['disabilitas']; ?></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                        <span><i class="fas fa-circle text-success me-2"></i> Penerima Bantuan</span>
                        <span class="badge bg-success rounded-pill"><?php echo $pdo->query('SELECT COUNT(DISTINCT nik) FROM ' . DB_PREFIX . "usulan_bantuan WHERE status IN ('disetujui', 'selesai')")->fetchColumn(); ?></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                        <span><i class="fas fa-circle text-info me-2"></i> Pengusul Aktif</span>
                        <span class="badge bg-info rounded-pill"><?php echo $pdo->query('SELECT COUNT(DISTINCT nik) FROM ' . DB_PREFIX . 'usulan_bantuan')->fetchColumn(); ?></span>
                    </div>
                    <hr class="my-2">
                    <div class="fw-bold mb-2">Komposisi Umur</div>
                    <?php
                    $ageGroups = [
                        'Balita (0-5)' => 'TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 0 AND 5',
                        'Anak (6-12)' => 'TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 6 AND 12',
                        'Remaja (13-17)' => 'TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 13 AND 17',
                        'Dewasa (18-59)' => 'TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 18 AND 59',
                        'Lansia (60+)' => 'TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) >= 60'
                    ];
                    foreach ($ageGroups as $label => $cond):
                        $count = $pdo->query('SELECT COUNT(*) FROM ' . DB_PREFIX . "penduduk WHERE $cond")->fetchColumn();
                        $pct = $stats['total'] > 0 ? round(($count / $stats['total']) * 100, 1) : 0;
                        ?>
                    <div class="mb-2">
                        <div class="d-flex justify-content-between small mb-1">
                            <span><?php echo $label; ?></span>
                            <span><?php echo $count; ?> (<?php echo $pct; ?>%)</span>
                        </div>
                        <div class="progress" style="height: 4px;">
                            <div class="progress-bar bg-secondary" role="progressbar" style="width: <?php echo $pct; ?>%"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Population Category Summary Card -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="mb-0 fw-bold"><i class="fas fa-table me-2 text-success"></i> Ringkasan Kategori</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-borderless mb-0 align-middle" style="font-size: 0.85rem;">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-3 py-2">Kategori</th>
                                <th class="text-center">Total</th>
                                <th class="text-center">L</th>
                                <th class="text-center">P</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $catQueries = [
                                'Dasar' => '1=1',
                                'Usulan' => 'nik IN (SELECT nik FROM ' . DB_PREFIX . 'usulan_bantuan)',
                                'Penerima' => 'nik IN (SELECT nik FROM ' . DB_PREFIX . "usulan_bantuan WHERE status IN ('disetujui', 'selesai'))"
                            ];
                            foreach ($catQueries as $label => $cond):
                                $qTotal = $pdo->query('SELECT COUNT(*) FROM ' . DB_PREFIX . "penduduk WHERE $cond")->fetchColumn();
                                $qL = $pdo->query('SELECT COUNT(*) FROM ' . DB_PREFIX . "penduduk WHERE $cond AND jenis_kelamin = 'L'")->fetchColumn();
                                $qP = $pdo->query('SELECT COUNT(*) FROM ' . DB_PREFIX . "penduduk WHERE $cond AND jenis_kelamin = 'P'")->fetchColumn();
                                ?>
                            <tr class="border-bottom">
                                <td class="ps-3 py-2 fw-bold"><?php echo $label; ?></td>
                                <td class="text-center"><span class="badge bg-light text-dark border"><?php echo number_format($qTotal); ?></span></td>
                                <td class="text-center text-primary"><?php echo number_format($qL); ?></td>
                                <td class="text-center text-danger"><?php echo number_format($qP); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="p-3">
                    <div class="alert alert-light border-0 small mb-0 py-2">
                        <i class="fas fa-info-circle me-1"></i> Data di atas dihitung secara real-time berdasarkan status usulan.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="mb-0 fw-bold"><i class="fas fa-chart-bar me-2 text-danger"></i> Sebaran Penduduk per RW</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0 align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-3 py-2">RW</th>
                                <th>Total Warga</th>
                                <th>Laki-laki</th>
                                <th>Perempuan</th>
                                <th class="pe-3">Persentase</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sebaran = $pdo->query("SELECT rw, COUNT(*) as total, 
                                                    SUM(CASE WHEN jenis_kelamin='L' THEN 1 ELSE 0 END) as L,
                                                    SUM(CASE WHEN jenis_kelamin='P' THEN 1 ELSE 0 END) as P
                                                    FROM " . DB_PREFIX . 'penduduk GROUP BY rw ORDER BY rw ASC')->fetchAll(PDO::FETCH_ASSOC);
                            foreach ($sebaran as $row):
                                $pct = round(($row['total'] / $stats['total']) * 100, 1);
                                ?>
                            <tr>
                                <td class="ps-3 fw-bold">RW <?php echo $row['rw']; ?></td>
                                <td><?php echo $row['total']; ?></td>
                                <td><small class="text-primary"><?php echo $row['L']; ?></small></td>
                                <td><small class="text-danger"><?php echo $row['P']; ?></small></td>
                                <td class="pe-3">
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar" role="progressbar" style="width: <?php echo $pct; ?>%"></div>
                                    </div>
                                    <small class="text-muted"><?php echo $pct; ?>%</small>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- IMPORT RESULT LOG DISPLAY -->
<?php if (isset($_SESSION['import_logs'])): ?>
    <div class="card border-0 shadow-sm rounded-4 mb-4 animate__animated animate__fadeIn">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold"><i class="fas fa-list-check me-2 text-info"></i> Laporan Import Data</h6>
            <form method="POST" action="">
                <button type="submit" name="clear_logs" class="btn btn-sm btn-outline-secondary rounded-pill">Tutup Laporan</button>
            </form>
            <?php
            if (isset($_POST['clear_logs'])) {
                unset($_SESSION['import_logs']);
                echo "<script>window.location.href='?page=penduduk';</script>";
            }
            ?>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                <table class="table table-sm table-striped mb-0">
                    <thead class="bg-light sticky-top">
                        <tr>
                            <th class="ps-3">Baris #</th>
                            <th>Status</th>
                            <th>NIK</th>
                            <th>Pesan Sistem</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['import_logs'] as $log): ?>
                        <tr>
                            <td class="ps-3"><?php echo $log['row']; ?></td>
                            <td><span class="badge bg-<?php echo $log['color']; ?>"><?php echo $log['status']; ?></span></td>
                            <td class="font-monospace small"><?php echo $log['nik']; ?></td>
                            <td class="small text-<?php echo $log['color']; ?>"><?php echo $log['msg']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Modal Import -->
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Import Data Penduduk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="action" value="import">
                    <div class="alert alert-info small">
                        Gunakan file format <b>.XLS</b>. Download template terlebih dahulu untuk memastikan format benar.
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pilih File XLS</label>
                        <input type="file" name="file_import" class="form-control" accept=".xls" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Import Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if ($message): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i> <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<!-- BULK FORM WRAPPER -->
<form method="POST" action="?page=penduduk" id="bulkForm">
    <input type="hidden" name="action" value="bulk_delete">
    <input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf_token']; ?>">

    <!-- Bulk Toolbar (Hidden by default) -->
    <div id="bulkToolbar" class="card position-fixed bottom-0 start-50 translate-middle-x mb-4 shadow rounded-pill border-0 animate__animated animate__fadeInUp d-none" style="z-index: 1050; width: 90%; max-width: 400px;">
        <div class="card-body py-2 px-4 d-flex justify-content-between align-items-center">
            <div class="fw-bold text-dark"><span id="selectedCount">0</span> dipilih</div>
            <div>
                <button type="submit" class="btn btn-danger rounded-pill btn-sm fw-bold" onclick="return confirm('Yakin hapus data penduduk terpilih? Aksi ini tidak dapat dibatalkan.')">
                    <i class="fas fa-trash me-1"></i> Hapus Terpilih
                </button>
            </div>
        </div>
    </div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3" style="width: 50px;">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="selectAll">
                            </div>
                        </th>
                        <th class="py-3">NIK</th>
                        <th class="py-3">Nama Lengkap</th>
                        <th class="py-3">Jenis Kelamin</th>
                        <th class="py-3">Tempat/Tgl Lahir</th>
                        <th class="py-3">Status</th>
                        <th class="py-3">Pekerjaan</th>
                        <th class="pe-4 py-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($penduduk)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">Belum ada data penduduk.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($penduduk as $row): ?>
                            <tr>
                                <td class="ps-4">
                                     <div class="form-check">
                                        <input class="form-check-input row-checkbox" type="checkbox" name="ids[]" value="<?php echo $row['id']; ?>">
                                    </div>
                                </td>
                                <td class="fw-bold"><?php echo htmlspecialchars($row['nik']); ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar bg-light text-primary rounded-circle me-3 d-flex align-items-center justify-content-center"
                                            style="width: 40px; height: 40px;">
                                            <?php echo strtoupper(substr($row['nama_lengkap'], 0, 1)); ?>
                                        </div>
                                        <span><?php echo htmlspecialchars($row['nama_lengkap']); ?></span>
                                    </div>
                                </td>
                                <td><?php echo $row['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?></td>
                                <td><?php
        if (!empty($row['tanggal_lahir'])) {
            $birthDate = new DateTime($row['tanggal_lahir']);
            $today = new DateTime('today');
            $age = $birthDate->diff($today)->y;
            echo htmlspecialchars($row['tempat_lahir'] ?? '-') . ', ' . date('d/m/Y', strtotime($row['tanggal_lahir'])) . ' <b>(' . $age . ' Thn)</b>';
        } else {
            echo '-';
        }
        ?>
                                </td>
                                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['status_perkawinan'] ?? 'belum_kawin'); ?></span></td>
                                <td><?php echo htmlspecialchars($row['pekerjaan']); ?></td>
                                <td class="pe-4 text-end">
                                    <button type="button" class="btn btn-sm btn-light text-primary me-1" 
                                            onclick='editPenduduk(<?php echo json_encode($row); ?>)'>
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="?page=penduduk&action=delete&id=<?php echo $row['id']; ?>&csrf=<?php echo $_SESSION['csrf_token']; ?>"
                                        class="btn btn-sm btn-light text-danger"
                                        onclick="return confirm('Yakin ingin menghapus data ini?')"><i
                                            class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="p-3 text-center border-top">
            <small class="text-muted">Total Data: <?php echo count($penduduk); ?></small>
        </div>
    </div>
</div>
</form>

<script>
    // Bulk Selection Logic
    document.addEventListener('DOMContentLoaded', function() {
        const selectAll = document.getElementById('selectAll');
        const rowCheckboxes = document.querySelectorAll('.row-checkbox');
        const bulkToolbar = document.getElementById('bulkToolbar');
        const selectedCount = document.getElementById('selectedCount');

        function updateToolbar() {
            const checked = document.querySelectorAll('.row-checkbox:checked');
            selectedCount.innerText = checked.length;
            if (checked.length > 0) {
                bulkToolbar.classList.remove('d-none');
            } else {
                bulkToolbar.classList.add('d-none');
            }
        }

        if (selectAll) {
            selectAll.addEventListener('change', function() {
                rowCheckboxes.forEach(cb => {
                    cb.checked = this.checked;
                });
                updateToolbar();
            });
        }

        rowCheckboxes.forEach(cb => {
            cb.addEventListener('change', updateToolbar);
        });

        // Auto Calculate Age Logic
        const tglLahirInput = document.querySelector('input[name="tanggal_lahir"]');
        if (tglLahirInput) {
            tglLahirInput.addEventListener('change', function() {
                if (!this.value) return;
                
                const birth = new Date(this.value);
                const now = new Date();
                let age = now.getFullYear() - birth.getFullYear();
                const m = now.getMonth() - birth.getMonth();
                if (m < 0 || (m === 0 && now.getDate() < birth.getDate())) {
                    age--;
                }

                // Auto Set Lansia (>= 60)
                const checkLansia = document.getElementById('checkLansia');
                const selectKategori = document.querySelector('select[name="kategori_penduduk"]');

                if (age >= 60) {
                    if (checkLansia) checkLansia.checked = true;
                    if (selectKategori && selectKategori.value === 'Umum') {
                        selectKategori.value = 'Lansia';
                    }
                } else {
                    if (checkLansia) checkLansia.checked = false;
                    if (selectKategori && selectKategori.value === 'Lansia') {
                        selectKategori.value = 'Umum';
                    }
                }
            });
        }
    });

    // Edit Penduduk Logic (Populate Modal)
    function editPenduduk(data) {
        const modal = new bootstrap.Modal(document.getElementById('addModal'));
        const form = document.querySelector('#addModal form');
        
        // Change action/title
        document.querySelector('#addModal .modal-title').innerText = 'Edit Data Penduduk';
        form.querySelector('input[name="action"]').value = 'edit';
        
        // Add ID field if not exists
        let idField = form.querySelector('input[name="id"]');
        if (!idField) {
            idField = document.createElement('input');
            idField.type = 'hidden';
            idField.name = 'id';
            form.appendChild(idField); // Append to form directly
        }
        idField.value = data.id;

        // Populate Fields
        form.querySelector('input[name="nik"]').value = data.nik;
        form.querySelector('input[name="no_kk"]').value = data.no_kk;
        form.querySelector('input[name="nama_lengkap"]').value = data.nama_lengkap;
        form.querySelector('input[name="tempat_lahir"]').value = data.tempat_lahir;
        form.querySelector('input[name="tanggal_lahir"]').value = data.tanggal_lahir;
        form.querySelector('select[name="jenis_kelamin"]').value = data.jenis_kelamin;
        form.querySelector('select[name="status_perkawinan"]').value = data.status_perkawinan || 'belum_kawin';
        form.querySelector('select[name="kategori_penduduk"]').value = data.kategori_penduduk || 'Umum';
        form.querySelector('input[name="pekerjaan"]').value = data.pekerjaan;
        form.querySelector('textarea[name="alamat"]').value = data.alamat;
        form.querySelector('input[name="rt"]').value = data.rt;
        form.querySelector('input[name="rw"]').value = data.rw;
        
        // Checkboxes
        form.querySelector('input[name="lansia"]').checked = (data.lansia == 1);
        form.querySelector('input[name="disabilitas"]').checked = (data.disabilitas == 1);

        modal.show();
        
        // Reset on close
        document.getElementById('addModal').addEventListener('hidden.bs.modal', function () {
            form.reset();
            form.querySelector('input[name="action"]').value = 'add';
            document.querySelector('#addModal .modal-title').innerText = 'Tambah Data Penduduk';
        });
    }
</script>

<!-- Modal Tambah/Edit Data -->
<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Data Penduduk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">NIK</label>
                            <input type="text" name="nik" class="form-control" required maxlength="16">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No KK</label>
                            <input type="text" name="no_kk" class="form-control" required maxlength="16">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select" required>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status Perkawinan</label>
                            <select name="status_perkawinan" class="form-select" required>
                                <option value="belum_kawin">Belum Kawin</option>
                                <option value="kawin">Kawin</option>
                                <option value="cerai_hidup">Cerai Hidup</option>
                                <option value="cerai_mati">Cerai Mati</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kategori Khusus</label>
                            <select name="kategori_penduduk" class="form-select">
                                <option value="Umum">Umum</option>
                                <option value="Lansia">Lansia</option>
                                <option value="Disabilitas">Disabilitas</option>
                                <option value="Rentan">Rentan (Kurang Mampu)</option>
                                <option value="Stunting">Stunting (Balita)</option>
                                <option value="Guru Ngaji">Guru Ngaji</option>
                                <option value="Yatim Piatu">Yatim Piatu</option>
                                <option value="Janda/Duda">Janda/Duda</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" name="lansia" id="checkLansia">
                                <label class="form-check-label" for="checkLansia">Kategori Lansia (>= 60 Thn)</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" name="disabilitas" id="checkDisabilitas">
                                <label class="form-check-label" for="checkDisabilitas">Kategori Disabilitas</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Pekerjaan</label>
                            <input type="text" name="pekerjaan" class="form-control">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="2" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">RT</label>
                            <input type="text" name="rt" class="form-control" maxlength="3">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">RW</label>
                            <input type="text" name="rw" class="form-control" maxlength="3">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/layout_footer.php'; ?>
