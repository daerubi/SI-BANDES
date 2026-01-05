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

// 1. Handle Add Penduduk
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    try {
        $stmt = $pdo->prepare('INSERT INTO ' . DB_PREFIX . 'penduduk (nik, no_kk, nama_lengkap, jenis_kelamin, pekerjaan, kategori_penduduk, alamat, rt, rw, tempat_lahir, tanggal_lahir, status_perkawinan, lansia, disabilitas, desa_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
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
        ]);
        $message = 'Data penduduk berhasil ditambahkan!';
    } catch (PDOException $e) {
        $error = 'Gagal menambah data: ' . $e->getMessage();
    }
}

// 2. Handle Delete Penduduk
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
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
}

// 3. Handle Export XLS (CSV with BOM)
if (isset($_GET['action']) && $_GET['action'] === 'export') {
    ob_end_clean();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="data_penduduk_' . date('Y-m-d') . '.csv"');
    header('Pragma: no-cache');
    header('Expires: 0');

    $output = fopen('php://output', 'w');
    fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));  // BOM

    fputcsv($output, ['NIK', 'No KK', 'Nama Lengkap', 'Jenis Kelamin', 'Tempat Lahir', 'Tanggal Lahir', 'Status Kawin', 'Pekerjaan', 'Kategori', 'Alamat'], ';');

    $stmt = $pdo->query('SELECT * FROM ' . DB_PREFIX . 'penduduk ORDER BY created_at DESC');
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        fputcsv($output, [
            "'" . $row['nik'],
            "'" . $row['no_kk'],
            $row['nama_lengkap'],
            $row['jenis_kelamin'],
            $row['tempat_lahir'],
            $row['tanggal_lahir'],
            $row['status_perkawinan'],
            $row['pekerjaan'],
            $row['kategori_penduduk'] ?? 'Umum',
            $row['alamat']
        ], ';');
    }
    fclose($output);
    exit;
}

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

// 4. Handle Download Template (CSV)
if (isset($_GET['action']) && $_GET['action'] === 'template') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="template_import_penduduk.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['NIK', 'NO_KK', 'NAMA_LENGKAP', 'JENIS_KELAMIN (L/P)', 'TEMPAT_LAHIR', 'TANGGAL_LAHIR (YYYY-MM-DD)', 'STATUS_KAWIN', 'PEKERJAAN', 'KATEGORI', 'ALAMAT', 'RT', 'RW']);
    fputcsv($output, ['123...', '123...', 'Nama', 'L', 'Jakarta', '1990-01-01', 'belum_kawin', 'Buruh', 'Umum', 'Jl. Desa', '01', '02']);
    fclose($output);
    exit;
}

// 5. Handle Import (CSV)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'import') {
    if (isset($_FILES['file_import']) && $_FILES['file_import']['error'] == 0) {
        $file = $_FILES['file_import']['tmp_name'];
        $handle = fopen($file, 'r');

        if ($handle !== FALSE) {
            // Function to detect delimiter
            $line = fgets($handle);
            $delimiter = (strpos($line, ';') !== false) ? ';' : ',';
            rewind($handle);

            // Skip Header
            fgetcsv($handle, 0, $delimiter);

            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare('INSERT INTO ' . DB_PREFIX . 'penduduk (nik, no_kk, nama_lengkap, jenis_kelamin, tempat_lahir, tanggal_lahir, status_perkawinan, pekerjaan, kategori_penduduk, alamat, rt, rw, desa_id, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, NOW())');
                $count = 0;
                while (($data = fgetcsv($handle, 1000, $delimiter)) !== FALSE) {
                    if (count($data) >= 3) {  // Min fields
                        // Check if duplicate NIK
                        $check = $pdo->prepare('SELECT id FROM ' . DB_PREFIX . 'penduduk WHERE nik = ?');
                        $check->execute([$data[0]]);
                        if ($check->rowCount() > 0)
                            continue;  // Skip existing

                        $stmt->execute([
                            $data[0],  // NIK
                            $data[1],  // KK
                            $data[2],  // NAMA
                            $data[3] ?? 'L',
                            $data[4] ?? '',  // Tempat Lahir
                            $data[5] ?: null,  // Tanggal Lahir
                            $data[6] ?? 'belum_kawin',  // Status Kawin
                            $data[7] ?? '-',  // Pekerjaan
                            $data[8] ?? 'Umum',  // Kategori
                            $data[9] ?? '-',  // Alamat
                            $data[10] ?? '000',  // RT
                            $data[11] ?? '000'  // RW
                        ]);
                        $count++;
                    }
                }
                $pdo->commit();
                $message = "Berhasil mengimport $count data penduduk.";
            } catch (Exception $e) {
                $pdo->rollBack();
                $error = 'Gagal import: ' . $e->getMessage();
            }
            fclose($handle);
        }
    } else {
        $error = 'Pilih file CSV yang valid.';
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

    // Statistics Calculation
    $stats = [
        'total' => $pdo->query('SELECT COUNT(*) FROM ' . DB_PREFIX . 'penduduk')->fetchColumn(),
        'laki' => $pdo->query('SELECT COUNT(*) FROM ' . DB_PREFIX . "penduduk WHERE jenis_kelamin = 'L'")->fetchColumn(),
        'perempuan' => $pdo->query('SELECT COUNT(*) FROM ' . DB_PREFIX . "penduduk WHERE jenis_kelamin = 'P'")->fetchColumn(),
        'kk' => $pdo->query('SELECT COUNT(DISTINCT no_kk) FROM ' . DB_PREFIX . 'penduduk')->fetchColumn(),
        'lansia' => $pdo->query('SELECT COUNT(*) FROM ' . DB_PREFIX . "penduduk WHERE lansia = 1 OR kategori_penduduk = 'Lansia'")->fetchColumn(),
        'disabilitas' => $pdo->query('SELECT COUNT(*) FROM ' . DB_PREFIX . "penduduk WHERE disabilitas = 1 OR kategori_penduduk = 'Disabilitas'")->fetchColumn()
    ];
} catch (PDOException $e) {
    $error = 'Database Error: ' . $e->getMessage();
    $penduduk = [];
}
?>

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
            <a href="?page=penduduk&action=template" class="btn btn-white border-end"><i class="fas fa-download text-muted"></i></a>
            <button class="btn btn-white border-end" data-bs-toggle="modal" data-bs-target="#importModal"><i class="fas fa-file-upload text-info"></i> Import</button>
            <a href="?page=penduduk&action=export" class="btn btn-white border-end"><i class="fas fa-file-excel text-success"></i> Export</a>
            <a href="?page=penduduk&action=print" target="_blank" class="btn btn-white border-end"><i class="fas fa-print text-danger"></i> Cetak</a>
            <button class="btn btn-primary px-4" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fas fa-plus me-2"></i> Tambah</button>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-3 mb-4 animate__animated animate__fadeInUp">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 bg-primary text-white p-3">
            <div class="d-flex align-items-center">
                <div class="stats-icon bg-white bg-opacity-25 rounded-circle p-3 me-3">
                    <i class="fas fa-users fa-lg"></i>
                </div>
                <div>
                    <div class="small opacity-75">Total Penduduk</div>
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
                    <div class="fs-4 fw-bold"><?php echo number_format($stats['laki']); ?> <small class="fw-normal fs-6 opacity-75">(<?php echo round(($stats['laki'] / $stats['total']) * 100, 1); ?>%)</small></div>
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
                    <div class="fs-4 fw-bold"><?php echo number_format($stats['perempuan']); ?> <small class="fw-normal fs-6 opacity-75">(<?php echo round(($stats['perempuan'] / $stats['total']) * 100, 1); ?>%)</small></div>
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
    <div class="col-lg-8">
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
                        Gunakan file format <b>.CSV</b>. Download template terlebih dahulu untuk memastikan format benar.
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pilih File CSV</label>
                        <input type="file" name="file_import" class="form-control" accept=".csv" required>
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

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3">NIK</th>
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
                            <td colspan="6" class="text-center py-5 text-muted">Belum ada data penduduk.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($penduduk as $row): ?>
                            <tr>
                                <td class="ps-4 fw-bold"><?php echo htmlspecialchars($row['nik']); ?></td>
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
                                <td><?php echo htmlspecialchars($row['tempat_lahir'] ?? '-') . ', ' . ($row['tanggal_lahir'] ? date('d/m/Y', strtotime($row['tanggal_lahir'])) : '-'); ?></td>
                                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['status_perkawinan'] ?? 'belum_kawin'); ?></span></td>
                                <td><?php echo htmlspecialchars($row['pekerjaan']); ?></td>
                                <td class="pe-4 text-end">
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

<!-- Modal Tambah Data -->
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
