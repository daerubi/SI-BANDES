<?php
// laporan_usulan.php
// Printable Report for Usulan Bantuan Recapitulation

// Check authorization
checkRole(['super_admin', 'admin', 'operator']);

// Fetch Village Info
try {
    $stmt = $pdo->query('SELECT * FROM ' . DB_PREFIX . 'desa_info LIMIT 1');
    $desa = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $desa = [
        'nama_desa' => 'Desa Kronjo',
        'kecamatan' => 'Kronjo',
        'kabupaten' => 'Tangerang',
        'provinsi' => 'Banten'
    ];
}

// Filters
$month = isset($_GET['month']) ? (int) $_GET['month'] : null;
$year = isset($_GET['year']) ? (int) $_GET['year'] : null;

// Fetch All Usulan Data
try {
    $sql = 'SELECT * FROM ' . DB_PREFIX . 'usulan_bantuan';
    $where = [];
    $params = [];

    if ($month && $year) {
        $where[] = 'MONTH(tanggal_usulan) = ? AND YEAR(tanggal_usulan) = ?';
        $params[] = $month;
        $params[] = $year;
    } elseif ($year) {
        $where[] = 'YEAR(tanggal_usulan) = ?';
        $params[] = $year;
    }

    if ($where) {
        $sql .= ' WHERE ' . implode(' AND ', $where);
    }

    $sql .= ' ORDER BY tanggal_usulan DESC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $allUsulan = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $allUsulan = [];
}

// Indonesian Month Name
$monthNames = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
    7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];
$periodLabel = '';
if ($month && $year) {
    $periodLabel = 'Bulan ' . $monthNames[$month] . ' ' . $year;
} elseif ($year) {
    $periodLabel = 'Tahun ' . $year;
} else {
    $periodLabel = 'Seluruh Periode';
}

// Stats for Report
$stats = [
    'total' => count($allUsulan),
    'pending' => 0,
    'approved' => 0,
    'rejected' => 0
];
foreach ($allUsulan as $u) {
    if ($u['status'] === 'pending')
        $stats['pending']++;
    elseif ($u['status'] === 'approved')
        $stats['approved']++;
    elseif ($u['status'] === 'rejected')
        $stats['rejected']++;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekapitulasi Usulan Bantuan - SI-BANDES</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { font-family: 'Times New Roman', Times, serif; }
        .report-header { border-bottom: 3px double #000; margin-bottom: 20px; padding-bottom: 10px; }
        .village-logo { width: 80px; height: 80px; object-fit: contain; }
        .table th { background-color: #f8f9fa !important; -webkit-print-color-adjust: exact; }
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
            .container { max-width: 100%; border: none; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print bg-dark text-white p-3 mb-4 sticky-top">
        <div class="container d-flex justify-content-between align-items-center">
            <span>Mode Pratinjau Cetak</span>
            <div>
                <button onclick="window.print()" class="btn btn-primary btn-sm me-2">Cetak / Simpan PDF</button>
                <a href="?page=dashboard" class="btn btn-secondary btn-sm">Kembali</a>
            </div>
        </div>
    </div>

    <div class="container my-5">
        <!-- Kop Surat -->
        <div class="report-header text-center">
            <div class="row align-items-center">
                <div class="col-2 text-start">
                    <!-- Placeholder Logo -->
                    <div style="width: 80px; height: 80px; background: #eee; border: 1px solid #ddd; border-radius: 5px; display: flex; align-items: center; justify-content: center;">
                        <span class="small text-muted">LOGO</span>
                    </div>
                </div>
                <div class="col-8">
                    <h4 class="mb-0">PEMERINTAH KABUPATEN <?php echo strtoupper($desa['kabupaten'] ?? 'TANGERANG'); ?></h4>
                    <h5 class="mb-0">KECAMATAN <?php echo strtoupper($desa['kecamatan'] ?? 'KRONJO'); ?></h5>
                    <h3 class="fw-bold mb-0">PEMERINTAH DESA <?php echo strtoupper($desa['nama_desa'] ?? 'KRONJO'); ?></h3>
                    <p class="small mb-0">Alamat: <?php echo ($desa['alamat_kantor'] ?? 'Jl. Masjid Baiturrahah No.01 Desa Kronjo'); ?> Email: <?php echo ($desa['email'] ?? 'pemdeskronjo@gmail.com'); ?> Kode Pos: <?php echo ($desa['kode_pos'] ?? '15550'); ?></p>
                </div>
                <div class="col-2"></div>
            </div>
        </div>

        <div class="text-center mb-4">
            <h4 class="fw-bold text-decoration-underline">LAPORAN REKAPITULASI USULAN BANTUAN SOSIAL</h4>
            <p class="mb-0">Periode: <?php echo $periodLabel; ?></p>
            <p>Dicetak Pada: <?php echo date('d F Y'); ?></p>
        </div>

        <!-- Summary Info -->
        <div class="row mb-4">
            <div class="col-md-6">
                <table class="table table-sm table-bordered">
                    <tr>
                        <th width="50%">Total Usulan Masuk</th>
                        <td width="50%"><?php echo $stats['total']; ?></td>
                    </tr>
                    <tr>
                        <th>Status Disetujui</th>
                        <td class="text-success fw-bold"><?php echo $stats['approved']; ?></td>
                    </tr>
                    <tr>
                        <th>Status Pending</th>
                        <td class="text-warning fw-bold"><?php echo $stats['pending']; ?></td>
                    </tr>
                    <tr>
                        <th>Status Ditolak</th>
                        <td class="text-danger fw-bold"><?php echo $stats['rejected']; ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Data Table -->
        <table class="table table-bordered table-striped">
            <thead>
                <tr class="text-center">
                    <th width="5%">No</th>
                    <th width="20%">Nama Lengkap / NIK</th>
                    <th width="25%">Kategori Bantuan</th>
                    <th width="15%">Tanggal Usulan</th>
                    <th width="15%">Status</th>
                    <th width="20%">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($allUsulan)): ?>
                    <tr><td colspan="6" class="text-center">Tidak ada data usulan.</td></tr>
                <?php else: ?>
                    <?php $no = 1;
                    foreach ($allUsulan as $u): ?>
                    <tr>
                        <td class="text-center"><?php echo $no++; ?></td>
                        <td>
                            <strong><?php echo htmlspecialchars($u['nama_lengkap']); ?></strong><br>
                            <small class="text-muted"><?php echo htmlspecialchars($u['nik']); ?></small>
                        </td>
                        <td><?php echo ucwords(str_replace('_', ' ', $u['kategori_bantuan'])); ?></td>
                        <td class="text-center"><?php echo date('d/m/Y', strtotime($u['created_at'])); ?></td>
                        <td class="text-center">
                            <span class="badge border text-dark <?php
                        echo $u['status'] === 'approved'
                            ? 'bg-success-subtle'
                            : ($u['status'] === 'rejected' ? 'bg-danger-subtle' : 'bg-warning-subtle');
                        ?>">
                                <?php echo strtoupper($u['status']); ?>
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars($u['alasan_bantuan'] ?? '-'); ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Tanda Tangan -->
        <div class="row mt-5">
            <div class="col-7"></div>
            <div class="col-5 text-center">
                <p><?php echo $desa['nama_desa']; ?>, <?php echo date('d F Y'); ?></p>
                <p class="mb-5">Kepala Desa <?php echo $desa['nama_desa']; ?></p>
                <br><br>
                <p class="fw-bold text-decoration-underline">( __________________________ )</p>
                <p>NIP. .....................................</p>
            </div>
        </div>
    </div>

</body>
</html>
