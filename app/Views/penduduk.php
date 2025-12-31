<?php
// Handle Actions (Add, Delete, Export)
$message = '';
$error = '';

// Ensure 'kategori_penduduk' column exists
try {
    $pdo->query("SELECT kategori_penduduk FROM " . DB_PREFIX . "penduduk LIMIT 1");
} catch (Exception $e) {
    try {
        $pdo->query("ALTER TABLE " . DB_PREFIX . "penduduk ADD COLUMN kategori_penduduk VARCHAR(50) DEFAULT 'Umum' AFTER pekerjaan");
    } catch (Exception $ex) {}
}

// 1. Handle Add Penduduk
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    try {
        $stmt = $pdo->prepare("INSERT INTO " . DB_PREFIX . "penduduk (nik, no_kk, nama_lengkap, jenis_kelamin, pekerjaan, kategori_penduduk, alamat, rt, rw, desa_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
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
            1
        ]);
        $message = "Data penduduk berhasil ditambahkan!";
    } catch (PDOException $e) {
        $error = "Gagal menambah data: " . $e->getMessage();
    }
}

// 2. Handle Delete Penduduk
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    if (!isset($_GET['csrf']) || $_GET['csrf'] !== $_SESSION['csrf_token']) {
        die("Invalid CSRF Token");
    }
    
    try {
        $stmt = $pdo->prepare("DELETE FROM " . DB_PREFIX . "penduduk WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        $message = "Data penduduk berhasil dihapus!";
    } catch (PDOException $e) {
        $error = "Gagal menghapus data: " . $e->getMessage();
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
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM
    
    fputcsv($output, ['NIK', 'No KK', 'Nama Lengkap', 'Jenis Kelamin', 'Pekerjaan', 'Kategori', 'Alamat'], ';');
    
    $stmt = $pdo->query("SELECT * FROM " . DB_PREFIX . "penduduk ORDER BY created_at DESC");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
         fputcsv($output, [
             "'" . $row['nik'],
             "'" . $row['no_kk'],
             $row['nama_lengkap'],
             $row['jenis_kelamin'],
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
    $stmt = $pdo->query("SELECT * FROM " . DB_PREFIX . "penduduk ORDER BY created_at DESC");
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
    fputcsv($output, ['NIK', 'NO_KK', 'NAMA_LENGKAP', 'JENIS_KELAMIN (L/P)', 'PEKERJAAN', 'KATEGORI (Lansia/Disabilitas/Guru Ngaji/Umum)', 'ALAMAT', 'RT', 'RW']);
    fputcsv($output, ['123...', '123...', 'Nama', 'L', 'Buruh', 'Umum', 'Jl. Desa', '01', '02']);
    fclose($output);
    exit;
}

// 5. Handle Import (CSV)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'import') {
    if (isset($_FILES['file_import']) && $_FILES['file_import']['error'] == 0) {
        $file = $_FILES['file_import']['tmp_name'];
        $handle = fopen($file, "r");
        
        if ($handle !== FALSE) {
            // Function to detect delimiter
            $line = fgets($handle);
            $delimiter = (strpos($line, ';') !== false) ? ';' : ',';
            rewind($handle);
            
            // Skip Header
            fgetcsv($handle, 0, $delimiter); 
            
            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare("INSERT INTO " . DB_PREFIX . "penduduk (nik, no_kk, nama_lengkap, jenis_kelamin, pekerjaan, kategori_penduduk, alamat, rt, rw, desa_id, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1, NOW())");
                $count = 0;
                while (($data = fgetcsv($handle, 1000, $delimiter)) !== FALSE) {
                    if (count($data) >= 3) { // Min fields
                        // Check if duplicate NIK
                         $check = $pdo->prepare("SELECT id FROM " . DB_PREFIX . "penduduk WHERE nik = ?");
                         $check->execute([$data[0]]);
                         if($check->rowCount() > 0) continue; // Skip existing

                        $stmt->execute([
                            $data[0], // NIK
                            $data[1], // KK
                            $data[2], // NAMA
                            $data[3] ?? 'L',
                            $data[4] ?? '-',
                            $data[5] ?? 'Umum', // Kategori
                            $data[6] ?? '-', // Alamat
                            $data[7] ?? '000', // RT
                            $data[8] ?? '000'  // RW
                        ]);
                        $count++;
                    }
                }
                $pdo->commit();
                $message = "Berhasil mengimport $count data penduduk.";
            } catch (Exception $e) {
                $pdo->rollBack();
                $error = "Gagal import: " . $e->getMessage();
            }
            fclose($handle);
        }
    } else {
        $error = "Pilih file CSV yang valid.";
    }
}

include __DIR__ . '/layout_header.php';

// Fetch Data
try {
    $stmt = $pdo->query("SELECT * FROM " . DB_PREFIX . "penduduk ORDER BY created_at DESC");
    $penduduk = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Database Error: " . $e->getMessage();
    $penduduk = [];
}
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="section-title">Data Penduduk</h2>
        <p class="text-muted">Kelola data kependudukan desa.</p>
    </div>
    <div class="col-md-6 text-end">
        <a href="?page=penduduk&action=template" class="btn btn-outline-secondary me-2"><i class="fas fa-download me-2"></i> Template</a>
        <button class="btn btn-info me-2 text-white" data-bs-toggle="modal" data-bs-target="#importModal"><i class="fas fa-file-upload me-2"></i> Import CSV</button>
        <a href="?page=penduduk&action=export" class="btn btn-success me-2"><i class="fas fa-file-excel me-2"></i> Export XLS</a>
        <a href="?page=penduduk&action=print" target="_blank" class="btn btn-danger me-2"><i class="fas fa-print me-2"></i> Cetak</a>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fas fa-plus me-2"></i> Tambah Penduduk</button>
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
                        <th class="py-3">Kategori</th>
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
                                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['kategori_penduduk'] ?? 'Umum'); ?></span></td>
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
                        <div class="col-md-12">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select" required>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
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
